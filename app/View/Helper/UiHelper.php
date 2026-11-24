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
	 * "mardi 24 novembre" (today by default).
	 */
	public function longDate($value = null)
	{
		$ts = $value === null ? time() : $this->ts($value);
		if ($ts === null) {
			return '';
		}
		$days = array('dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi');
		$months = array(1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre');
		return h($days[(int)date('w', $ts)] . ' ' . (int)date('j', $ts) . ' ' . $months[(int)date('n', $ts)]);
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

	/** IATA codes for the airports staff actually fly between (Morocco + frequent hubs). */
	protected static $_airports = array(
		'casablanca' => 'CMN', 'rabat' => 'RBA', 'sale' => 'RBA', 'marrakech' => 'RAK', 'agadir' => 'AGA',
		'tanger' => 'TNG', 'tangier' => 'TNG', 'fes' => 'FEZ', 'oujda' => 'OUD', 'nador' => 'NDR',
		'laayoune' => 'EUN', 'dakhla' => 'VIL', 'tetouan' => 'TTU', 'essaouira' => 'ESU', 'ouarzazate' => 'OZZ',
		'errachidia' => 'ERH', 'al hoceima' => 'AHU', 'alhoceima' => 'AHU', 'guelmim' => 'GLN', 'tan-tan' => 'TTA',
		'tantan' => 'TTA', 'beni mellal' => 'BEM', 'zagora' => 'OZG', 'paris' => 'PAR', 'madrid' => 'MAD',
		'istanbul' => 'IST', 'dubai' => 'DXB', 'bruxelles' => 'BRU', 'lyon' => 'LYS', 'marseille' => 'MRS',
	);

	/**
	 * Airport display for a free-text place: array('code' => 'CMN'|null, 'city' => 'Casablanca').
	 * Only real codes are shown; unknown places fall back to the city name.
	 */
	public function airport($place)
	{
		$place = trim((string)$place);
		$city = trim(preg_replace('/\s*\(.*$/', '', $place));
		$key = strtolower(strtr($city, array('é' => 'e', 'è' => 'e', 'ê' => 'e', 'É' => 'e', 'à' => 'a', 'â' => 'a', 'ô' => 'o', 'î' => 'i', 'ç' => 'c')));
		$code = null;
		foreach (self::$_airports as $name => $iata) {
			if ($key === $name || strpos($key, $name . ' ') === 0) {
				$code = $iata;
				break;
			}
		}
		return array('code' => $code, 'city' => $city !== '' ? $city : $place, 'full' => $place);
	}

	/**
	 * Nights between two dates (0 when unknown).
	 */
	public function nights($start, $end)
	{
		$a = $this->ts($start);
		$b = $this->ts($end);
		if ($a === null || $b === null || $b <= $a) {
			return 0;
		}
		return (int)round((strtotime(date('Y-m-d', $b)) - strtotime(date('Y-m-d', $a))) / 86400);
	}

	/**
	 * Countdown label for an upcoming date: "Aujourd’hui", "Demain", "Dans 5 j"; null when past/unknown.
	 */
	public function countdown($value)
	{
		$ts = $this->ts($value);
		if ($ts === null) {
			return null;
		}
		$days = (int)round((strtotime(date('Y-m-d', $ts)) - strtotime('today')) / 86400);
		if ($days < 0) {
			return null;
		}
		if ($days === 0) {
			return 'Aujourd’hui';
		}
		if ($days === 1) {
			return 'Demain';
		}
		return 'Dans ' . $days . ' j';
	}

	/**
	 * Lower-case haystack for client-side search.
	 */
	public function searchText(array $parts)
	{
		$s = implode(' ', array_filter(array_map('strval', $parts), 'strlen'));
		return h(function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s));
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
