<?php

App::uses('AppHelper', 'View/Helper');

/**
 * Presentation formatting shared by desktop and mobile views (French UI).
 */
class UiHelper extends AppHelper
{
	protected static $_months = array(1 => 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.');

	/**
	 * "2025-08-10" or "2025-08-10 00:40:18" → "10 août" (adds the year when not the current one).
	 * @param string|null $value
	 * @param bool $withYear force the year
	 * @return string escaped
	 */
	public function date($value, $withYear = false)
	{
		$ts = $this->ts($value);
		if ($ts === null) {
			return '';
		}
		$out = (int)date('j', $ts) . ' ' . self::$_months[(int)date('n', $ts)];
		if ($withYear || date('Y', $ts) !== date('Y')) {
			$out .= ' ' . date('Y', $ts);
		}
		return h($out);
	}

	/**
	 * Machine-readable date for <time datetime>.
	 */
	public function iso($value)
	{
		$ts = $this->ts($value);
		return $ts === null ? '' : date('Y-m-d', $ts);
	}

	/**
	 * Split "start -> end" (dashboard format) into array(start, end).
	 * @return array
	 */
	public function range($value)
	{
		$parts = array_map('trim', explode('->', (string)$value));
		return array(isset($parts[0]) ? $parts[0] : '', isset($parts[1]) ? $parts[1] : '');
	}

	/**
	 * "10 → 12 août" style range, escaped.
	 */
	public function dateRange($start, $end)
	{
		$a = $this->date($start);
		$b = $this->date($end);
		if ($a === '' && $b === '') {
			return '';
		}
		if ($b === '' || $a === $b) {
			return $a;
		}
		return $a . ' → ' . $b;
	}

	/**
	 * Relative time for activity: "aujourd’hui", "hier", "il y a 3 j", else a date.
	 */
	public function ago($value)
	{
		$ts = $this->ts($value);
		if ($ts === null) {
			return '';
		}
		$days = (int)floor((strtotime('today') - strtotime(date('Y-m-d', $ts))) / 86400);
		if ($days <= 0) {
			return 'Aujourd’hui';
		}
		if ($days === 1) {
			return 'Hier';
		}
		if ($days < 7) {
			return 'Il y a ' . $days . ' j';
		}
		return $this->date($value);
	}

	/**
	 * Initials for the avatar.
	 */
	public function initials($first, $last)
	{
		$a = function_exists('mb_substr') ? mb_substr(trim((string)$first), 0, 1, 'UTF-8') : substr(trim((string)$first), 0, 1);
		$b = function_exists('mb_substr') ? mb_substr(trim((string)$last), 0, 1, 'UTF-8') : substr(trim((string)$last), 0, 1);
		$out = function_exists('mb_strtoupper') ? mb_strtoupper($a . $b, 'UTF-8') : strtoupper($a . $b);
		return h($out !== '' ? $out : '?');
	}

	/**
	 * @return int|null
	 */
	public function ts($value)
	{
		$value = trim((string)$value);
		if ($value === '' || strpos($value, '0000-00-00') === 0) {
			return null;
		}
		$ts = strtotime($value);
		return $ts === false ? null : $ts;
	}
}
