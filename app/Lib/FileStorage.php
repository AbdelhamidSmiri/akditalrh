<?php

/**
 * Private file storage outside the webroot.
 */
class FileStorage
{
	protected static $allowedExtensions = array('jpg', 'jpeg', 'png', 'gif', 'pdf');

	/** Extension => MIME types accepted after content inspection. */
	protected static $allowedMimes = array(
		'jpg' => array('image/jpeg', 'image/jpg', 'image/pjpeg'),
		'jpeg' => array('image/jpeg', 'image/jpg', 'image/pjpeg'),
		'png' => array('image/png', 'image/x-png'),
		'gif' => array('image/gif'),
		'pdf' => array('application/pdf', 'application/x-pdf'),
	);

	/** Why the last real upload was refused: type, size, upload, or store. Empty slots do not set this. */
	protected static $lastError = null;

	const MAX_UPLOAD_BYTES = 10485760; // 10 MB

	/** Folders that may be served without authentication (marketing images). */
	public static $publicFolders = array('hotels', 'chambres', 'appartements');

	public static function root()
	{
		if (!defined('STORAGE')) {
			define('STORAGE', APP . 'storage' . DS);
		}
		return STORAGE . 'files' . DS;
	}

	public static function legacyRoot()
	{
		return WWW_ROOT . 'files' . DS;
	}

	/**
	 * Private roots, first one that the web server can write to wins.
	 * app/storage/files is deployed with the site and is often not writable;
	 * app/tmp is, because Cake already stores cache and sessions there.
	 */
	protected static function roots()
	{
		$roots = array(self::root());
		$tmp = defined('TMP') ? TMP : (defined('APP') ? APP . 'tmp' . DS : null);
		if ($tmp) {
			$roots[] = $tmp . 'files' . DS;
		}
		return $roots;
	}

	public static function directory($folder)
	{
		$folder = self::sanitizeFolder($folder);
		$fallback = self::root() . $folder . DS;
		foreach (self::roots() as $root) {
			$dir = $root . $folder . DS;
			if (!is_dir($dir)) {
				@mkdir($dir, 0775, true);
			}
			if (is_dir($dir) && !is_writable($dir)) {
				@chmod($dir, 0775);
			}
			if (is_dir($dir) && is_writable($dir)) {
				return $dir;
			}
			$fallback = $dir;
		}
		return $fallback;
	}

	public static function path($folder, $filename)
	{
		$folder = self::sanitizeFolder($folder);
		$filename = self::sanitizeFilename($filename);
		if ($filename === null) {
			return null;
		}

		foreach (self::roots() as $root) {
			$candidate = $root . $folder . DS . $filename;
			if (is_file($candidate)) {
				return $candidate;
			}
		}

		$legacy = self::legacyRoot() . $folder . DS . $filename;
		if (is_file($legacy)) {
			return $legacy;
		}

		return null;
	}

	public static function lastError()
	{
		return self::$lastError;
	}

	public static function clearLastError()
	{
		self::$lastError = null;
	}

	public static function storeUploaded($folder, $file)
	{
		$error = isset($file['error']) ? (int)$file['error'] : UPLOAD_ERR_NO_FILE;
		if ($error === UPLOAD_ERR_NO_FILE) {
			return false;
		}
		if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
			return self::fail('size');
		}
		if ($error !== UPLOAD_ERR_OK) {
			return self::fail('upload');
		}
		if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
			return self::fail('upload');
		}

		if (!empty($file['size']) && (int)$file['size'] > self::MAX_UPLOAD_BYTES) {
			return self::fail('size');
		}

		$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
		if (!in_array($ext, self::$allowedExtensions, true)) {
			return self::fail('type');
		}

		// Reject names carrying a second, executable-looking extension (foo.php.jpg)
		if (self::hasSuspiciousExtension($file['name'])) {
			return self::fail('type');
		}

		if (!self::contentMatchesExtension($file['tmp_name'], $ext)) {
			return self::fail('type');
		}

		$name = bin2hex(random_bytes(16)) . '.' . $ext;
		$folder = self::sanitizeFolder($folder);
		foreach (self::roots() as $root) {
			$dir = $root . $folder . DS;
			if (!is_dir($dir)) {
				@mkdir($dir, 0775, true);
			}
			if (!is_dir($dir) || !is_writable($dir)) {
				@chmod($dir, 0775);
			}
			if (!is_dir($dir) || !is_writable($dir)) {
				continue;
			}
			$target = $dir . $name;
			if (@move_uploaded_file($file['tmp_name'], $target)) {
				@chmod($target, 0644);
				return $name;
			}
		}

		return self::fail('store');
	}

	protected static function fail($code)
	{
		if (self::$lastError === null) {
			self::$lastError = $code;
		}
		if ($code === 'store' || $code === 'upload') {
			error_log('FileStorage upload failed: ' . $code);
		}
		return false;
	}

	public static function storeUploadedMany($folder, $files)
	{
		$uploaded = array();

		// Normalize single-file shape from CakePHP forms
		if (isset($files['name']) && !is_array($files['name'])) {
			$name = self::storeUploaded($folder, $files);
			return $name ? array($name) : array();
		}

		if (isset($files['name']) && is_array($files['name'])) {
			$count = count($files['name']);
			for ($i = 0; $i < $count; $i++) {
				$one = array(
					'name' => $files['name'][$i],
					'type' => isset($files['type'][$i]) ? $files['type'][$i] : null,
					'tmp_name' => $files['tmp_name'][$i],
					'error' => $files['error'][$i],
					'size' => isset($files['size'][$i]) ? $files['size'][$i] : 0,
				);
				$saved = self::storeUploaded($folder, $one);
				if ($saved) {
					$uploaded[] = $saved;
				}
			}
			return $uploaded;
		}

		foreach ((array)$files as $file) {
			if (!is_array($file)) {
				continue;
			}
			$saved = self::storeUploaded($folder, $file);
			if ($saved) {
				$uploaded[] = $saved;
			}
		}

		return $uploaded;
	}

	public static function delete($folder, $filename)
	{
		$path = self::path($folder, $filename);
		if ($path && is_file($path)) {
			return @unlink($path);
		}
		return false;
	}

	public static function isPublicFolder($folder)
	{
		return in_array(self::sanitizeFolder($folder), self::$publicFolders, true);
	}

	/**
	 * Detect names such as "invoice.php.pdf" or "shell.phtml.png".
	 */
	public static function hasSuspiciousExtension($originalName)
	{
		$blocked = array('php', 'php3', 'php4', 'php5', 'php7', 'phtml', 'phar', 'exe', 'sh', 'bat', 'cgi', 'pl', 'htaccess');
		$parts = explode('.', strtolower(basename((string)$originalName)));
		array_shift($parts); // filename stem
		array_pop($parts); // real extension, already whitelisted
		foreach ($parts as $middle) {
			if (in_array($middle, $blocked, true)) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Inspect real file content so an extension alone cannot smuggle a payload.
	 */
	public static function contentMatchesExtension($tmpPath, $ext)
	{
		if (!isset(self::$allowedMimes[$ext])) {
			return false;
		}

		$detected = self::detectMime($tmpPath);
		if ($detected !== null && in_array($detected, self::$allowedMimes[$ext], true)) {
			return true;
		}

		// Some servers report image/png as application/octet-stream. The file signature still decides.
		return self::magicMatches($tmpPath, $ext);
	}

	protected static function detectMime($path)
	{
		$detected = null;
		if (function_exists('finfo_open')) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			if ($finfo) {
				$raw = finfo_file($finfo, $path);
				if (is_string($raw) && $raw !== '') {
					$detected = $raw;
				}
			}
		}
		if ($detected === null && function_exists('mime_content_type')) {
			$raw = mime_content_type($path);
			if (is_string($raw) && $raw !== '') {
				$detected = $raw;
			}
		}
		if ($detected === null) {
			return null;
		}
		$detected = strtolower(trim(strtok($detected, ';')));
		$aliases = array(
			'image/x-png' => 'image/png',
			'image/pjpeg' => 'image/jpeg',
			'image/jpg' => 'image/jpeg',
		);
		return isset($aliases[$detected]) ? $aliases[$detected] : $detected;
	}

	protected static function magicMatches($path, $ext)
	{
		$head = @file_get_contents($path, false, null, 0, 8);
		if (!is_string($head) || $head === '') {
			return false;
		}
		if ($ext === 'png') {
			return strncmp($head, "\x89PNG\r\n\x1a\n", 8) === 0;
		}
		if ($ext === 'jpg' || $ext === 'jpeg') {
			return strncmp($head, "\xFF\xD8\xFF", 3) === 0;
		}
		if ($ext === 'gif') {
			return strncmp($head, 'GIF87a', 6) === 0 || strncmp($head, 'GIF89a', 6) === 0;
		}
		if ($ext === 'pdf') {
			return strncmp($head, '%PDF-', 5) === 0;
		}
		return false;
	}

	public static function sanitizeFolder($folder)
	{
		$folder = strtolower(preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$folder));
		return $folder !== '' ? $folder : 'misc';
	}

	public static function sanitizeFilename($filename)
	{
		$filename = basename((string)$filename);
		if ($filename === '' || $filename === '.' || $filename === '..') {
			return null;
		}
		if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename)) {
			return null;
		}
		return $filename;
	}
}
