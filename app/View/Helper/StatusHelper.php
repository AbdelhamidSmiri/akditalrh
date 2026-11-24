<?php

App::uses('AppHelper', 'View/Helper');

/**
 * Status badges using Lucide icons (loaded in the layout via lucide.createIcons()).
 * Tolerates corrupted DB values such as "Valid??".
 */
class StatusHelper extends AppHelper
{
	/**
	 * @param string $etat Raw status from DB
	 * @return string HTML badge
	 */
	public function badge($etat)
	{
		$key = $this->normalize($etat);

		if ($key === 'encours' || strpos($key, 'cours') !== false) {
			return $this->render('in-progress', 'clock', 'En cours');
		}
		if (strpos($key, 'valid') === 0 || $key === 'valider') {
			return $this->render('confirmed', 'circle-check', 'Valid&eacute;');
		}
		if (strpos($key, 'accept') === 0 || strpos($key, 'confirm') === 0) {
			return $this->render('confirmed', 'circle-check', 'Confirm&eacute;');
		}
		if (strpos($key, 'refus') === 0) {
			return $this->render('refused', 'circle-x', 'Refus&eacute;e');
		}
		if (strpos($key, 'annul') === 0) {
			return $this->render('refused', 'ban', 'Annul&eacute;');
		}
		if (strpos($key, 'pass') === 0) {
			return $this->render('passe', 'calendar-x', 'Pass&eacute;');
		}

		return $this->render('passe', 'circle-help', h((string)$etat));
	}

	/**
	 * @param string $class status-btn modifier
	 * @param string $lucideIcon Lucide icon name
	 * @param string $labelHtml Already-safe label (entities or h())
	 * @return string
	 */
	protected function render($class, $lucideIcon, $labelHtml)
	{
		return '<span class="status-btn ' . h($class) . '">'
			. '<i data-lucide="' . h($lucideIcon) . '" class="status-icon" aria-hidden="true"></i> '
			. $labelHtml
			. '</span>';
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
