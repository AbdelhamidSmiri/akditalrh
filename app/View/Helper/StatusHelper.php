<?php

App::uses('AppHelper', 'View/Helper');

/**
 * Request status chips. One vocabulary for every screen:
 *   progress (amber)  En cours / En attente
 *   ok       (green)  Validé / Émis / Confirmé / Acceptée
 *   danger   (red)    Refusée / Annulé
 *   info     (blue)   Checkin (logé)
 *   muted    (grey)   Passé / Checkout / unknown
 * Tolerates damaged DB values such as "Valid??".
 */
class StatusHelper extends AppHelper
{
	public $helpers = array('Icon');

	/**
	 * @param string $etat Raw status from DB
	 * @return string HTML chip
	 */
	public function badge($etat)
	{
		list($kind, $icon, $label) = $this->resolve($etat);
		return '<span class="ui-tag ui-tag--' . $kind . '">'
			. $this->Icon->svg($icon)
			. $label
			. '</span>';
	}

	/**
	 * Semantic kind: progress | ok | danger | muted
	 * @param string $etat
	 * @return string
	 */
	public function kind($etat)
	{
		$r = $this->resolve($etat);
		return $r[0];
	}

	/**
	 * Plain French label (escaped).
	 */
	public function label($etat)
	{
		$r = $this->resolve($etat);
		return $r[2];
	}

	/**
	 * @return array(kind, lucide icon, label html)
	 */
	protected function resolve($etat)
	{
		$key = $this->normalize($etat);

		if ($key === 'encours' || strpos($key, 'cours') !== false || strpos($key, 'attente') !== false) {
			return array('progress', 'clock', 'En cours');
		}
		if (strpos($key, 'valid') === 0 || $key === 'valider') {
			return array('ok', 'circle-check', 'Valid&eacute;');
		}
		if (strpos($key, 'emis') === 0) {
			return array('ok', 'circle-check', '&Eacute;mis');
		}
		if (strpos($key, 'accept') === 0 || strpos($key, 'confirm') === 0) {
			return array('ok', 'circle-check', 'Confirm&eacute;');
		}
		if (strpos($key, 'refus') === 0) {
			return array('danger', 'circle-x', 'Refus&eacute;');
		}
		if (strpos($key, 'annul') === 0) {
			return array('danger', 'ban', 'Annul&eacute;');
		}
		if (strpos($key, 'checkin') === 0) {
			return array('info', 'house', 'Arriv&eacute;');
		}
		if (strpos($key, 'checkout') === 0) {
			return array('muted', 'log-out', 'Parti');
		}
		if (strpos($key, 'pass') === 0) {
			return array('muted', 'calendar-x', 'Pass&eacute;');
		}

		$raw = trim((string)$etat);
		return array('muted', 'circle-help', $raw === '' ? 'Inconnu' : h($raw));
	}

	/**
	 * @param string $etat
	 * @return string
	 */
	protected function normalize($etat)
	{
		$etat = trim((string)$etat);
		if ($etat === '') {
			return '';
		}

		$etat = str_replace(array('?', "\xEF\xBF\xBD"), '', $etat);

		$etat = str_replace(
			array(
				"\xC3\xA9", "\xC3\xA8", "\xC3\xAA", "\xC3\xAB",
				"\xC3\x89", "\xC3\x88", "\xC3\x8A", "\xC3\x8B",
				"\xC3\xA0", "\xC3\xA2", "\xC3\x80", "\xC3\x82",
				"\xC3\xB9", "\xC3\xBB", "\xC3\xA7", "\xC3\x87",
			),
			array(
				'e', 'e', 'e', 'e',
				'e', 'e', 'e', 'e',
				'a', 'a', 'a', 'a',
				'u', 'u', 'c', 'c',
			),
			$etat
		);

		$etat = strtolower($etat);
		return preg_replace('/[^a-z0-9]+/', '', $etat);
	}
}
