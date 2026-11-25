<?php

App::uses('Env', 'Lib');
App::uses('Router', 'Routing');

/**
 * "Se connecter avec Google": OpenID Connect authorization-code flow, server side (no JavaScript SDK, no CDN).
 *
 *   1. google_login     -> redirect to Google with a random state (CSRF) and nonce kept in the session
 *   2. google_callback  -> check state, exchange the code at Google's token endpoint (client secret, TLS
 *                          verified), read the ID token claims and check iss, aud, exp, nonce, email_verified
 *
 * The ID token comes straight from Google's token endpoint over a verified TLS connection authenticated
 * with the client secret, so its signature does not need a separate check (OpenID Connect Core 3.1.3.7).
 *
 * Settings (.env): GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, GOOGLE_REDIRECT_URI (optional),
 * GOOGLE_ALLOWED_DOMAINS (optional, comma-separated), GOOGLE_CA_BUNDLE (optional CA file for curl).
 */
class GoogleSignIn
{
	const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
	const TOKEN_URL = 'https://oauth2.googleapis.com/token';

	public static function enabled()
	{
		return self::clientId() !== '' && self::clientSecret() !== '' && function_exists('curl_init');
	}

	public static function clientId()
	{
		return trim((string)Env::get('GOOGLE_CLIENT_ID', ''));
	}

	protected static function clientSecret()
	{
		return trim((string)Env::get('GOOGLE_CLIENT_SECRET', ''));
	}

	public static function redirectUri()
	{
		$uri = trim((string)Env::get('GOOGLE_REDIRECT_URI', ''));
		if ($uri !== '') {
			return $uri;
		}
		return Router::url(array('controller' => 'users', 'action' => 'google_callback'), true);
	}

	/** Lower-case domains, e.g. array('akdital.ma'); empty = any domain. */
	public static function allowedDomains()
	{
		$raw = strtolower((string)Env::get('GOOGLE_ALLOWED_DOMAINS', ''));
		return array_values(array_filter(array_map('trim', explode(',', $raw))));
	}

	public static function randomToken()
	{
		return bin2hex(random_bytes(24));
	}

	public static function authorizationUrl($state, $nonce)
	{
		$params = array(
			'client_id' => self::clientId(),
			'redirect_uri' => self::redirectUri(),
			'response_type' => 'code',
			'scope' => 'openid email profile',
			'state' => $state,
			'nonce' => $nonce,
			'prompt' => 'select_account',
			'access_type' => 'online',
		);
		$domains = self::allowedDomains();
		if (count($domains) === 1) {
			$params['hd'] = $domains[0]; // only a hint for Google's account chooser; still checked below
		}
		return self::AUTH_URL . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
	}

	/**
	 * Exchanges the code and returns the verified claims.
	 * @return array claims (email, name, given_name, family_name, sub, ...)
	 * @throws RuntimeException with a short reason for the audit log
	 */
	public static function claimsFromCode($code, $nonce)
	{
		$response = self::post(self::TOKEN_URL, array(
			'code' => $code,
			'client_id' => self::clientId(),
			'client_secret' => self::clientSecret(),
			'redirect_uri' => self::redirectUri(),
			'grant_type' => 'authorization_code',
		));
		if (empty($response['id_token'])) {
			$err = isset($response['error']) ? (string)$response['error'] : 'no_id_token';
			throw new RuntimeException('token_exchange_failed:' . $err);
		}
		$claims = self::decodeIdToken($response['id_token']);

		$iss = isset($claims['iss']) ? $claims['iss'] : '';
		if ($iss !== 'https://accounts.google.com' && $iss !== 'accounts.google.com') {
			throw new RuntimeException('bad_issuer');
		}
		$aud = isset($claims['aud']) ? (array)$claims['aud'] : array();
		if (!in_array(self::clientId(), $aud, true)) {
			throw new RuntimeException('bad_audience');
		}
		if (count($aud) > 1 && (!isset($claims['azp']) || $claims['azp'] !== self::clientId())) {
			throw new RuntimeException('bad_azp');
		}
		$now = time();
		if (empty($claims['exp']) || (int)$claims['exp'] < $now - 60) {
			throw new RuntimeException('expired');
		}
		if (!empty($claims['iat']) && (int)$claims['iat'] > $now + 300) {
			throw new RuntimeException('issued_in_future');
		}
		if (!isset($claims['nonce']) || !is_string($nonce) || !hash_equals($nonce, (string)$claims['nonce'])) {
			throw new RuntimeException('bad_nonce');
		}
		$verified = isset($claims['email_verified']) && ($claims['email_verified'] === true || $claims['email_verified'] === 'true');
		if (empty($claims['email']) || !$verified) {
			throw new RuntimeException('email_not_verified');
		}
		$claims['email'] = strtolower(trim((string)$claims['email']));
		return $claims;
	}

	public static function domainAllowed($email)
	{
		$domains = self::allowedDomains();
		if (!$domains) {
			return true;
		}
		$at = strrpos($email, '@');
		return $at !== false && in_array(substr($email, $at + 1), $domains, true);
	}

	protected static function decodeIdToken($jwt)
	{
		$parts = explode('.', (string)$jwt);
		if (count($parts) !== 3) {
			throw new RuntimeException('malformed_id_token');
		}
		$json = base64_decode(strtr($parts[1], '-_', '+/') . str_repeat('=', (4 - strlen($parts[1]) % 4) % 4), true);
		$claims = $json === false ? null : json_decode($json, true);
		if (!is_array($claims)) {
			throw new RuntimeException('malformed_id_token');
		}
		return $claims;
	}

	protected static function post($url, array $fields)
	{
		$ch = curl_init($url);
		$opts = array(
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query($fields, '', '&'),
			CURLOPT_HTTPHEADER => array('Accept: application/json', 'Content-Type: application/x-www-form-urlencoded'),
			CURLOPT_SSL_VERIFYPEER => true,
			CURLOPT_SSL_VERIFYHOST => 2,
			CURLOPT_CONNECTTIMEOUT => 5,
			CURLOPT_TIMEOUT => 10,
		);
		$ca = trim((string)Env::get('GOOGLE_CA_BUNDLE', ''));
		if ($ca !== '' && is_readable($ca)) {
			$opts[CURLOPT_CAINFO] = $ca;
		}
		curl_setopt_array($ch, $opts);
		$body = curl_exec($ch);
		$errno = curl_errno($ch);
		curl_close($ch);
		if ($body === false || $errno) {
			throw new RuntimeException('network_error:' . $errno);
		}
		$data = json_decode((string)$body, true);
		return is_array($data) ? $data : array();
	}
}
