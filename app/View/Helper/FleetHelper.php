<?php

App::uses('AppHelper', 'View/Helper');

/**
 * Parc automobile: contract and mileage maths shared by the vehicle list, the vehicle page and the
 * contract calendar, so the three screens always agree. Read-only; nothing here touches the DB.
 */
class FleetHelper extends AppHelper
{
	/** Days before the end of a contract when it counts as "ending soon". */
	const SOON_DAYS = 90;

	/**
	 * @param array $v Voiture row (fields of the voitures table)
	 * @return array state (expired|soon|active|unknown), label, kind (danger|progress|ok|muted), days (to end, negative when past),
	 *               timePct, elapsedDays, totalDays, kmPct, kmLeft, kmProjected, overKm, overCost
	 */
	public function contract(array $v)
	{
		$today = strtotime('today');
		$start = $this->day($v['livraison'] ?? null);
		$end = $this->day($v['fin_contrat'] ?? null);
		$out = array(
			'state' => 'unknown', 'label' => 'Sans date de fin', 'kind' => 'muted', 'days' => null,
			'timePct' => 0, 'elapsedDays' => 0, 'totalDays' => 0,
			'kmPct' => 0, 'kmLeft' => null, 'kmProjected' => null, 'overKm' => 0, 'overCost' => 0.0,
		);

		if ($end !== null) {
			$days = (int)round(($end - $today) / 86400);
			$out['days'] = $days;
			if ($days < 0) {
				$out['state'] = 'expired';
				$out['kind'] = 'danger';
				$out['label'] = 'Expiré depuis ' . $this->span(-$days);
			} elseif ($days <= self::SOON_DAYS) {
				$out['state'] = 'soon';
				$out['kind'] = 'progress';
				$out['label'] = $days === 0 ? 'Fin aujourd’hui' : 'Fin dans ' . $this->span($days);
			} else {
				$out['state'] = 'active';
				$out['kind'] = 'ok';
				$out['label'] = 'En cours';
			}
		}

		if ($start !== null && $end !== null && $end > $start) {
			$total = (int)round(($end - $start) / 86400);
			$elapsed = max(0, min($total, (int)round(($today - $start) / 86400)));
			$out['totalDays'] = $total;
			$out['elapsedDays'] = $elapsed;
			$out['timePct'] = (int)round($elapsed / $total * 100);
		}

		$kmMax = (int)($v['km'] ?? 0);
		$kmNow = (int)($v['km_actuel'] ?? 0);
		if ($kmMax > 0) {
			$out['kmPct'] = (int)round($kmNow / $kmMax * 100);
			$out['kmLeft'] = $kmMax - $kmNow;
			// Straight-line projection to the end of the contract, once a month of data exists.
			if ($out['elapsedDays'] >= 30 && $out['totalDays'] > 0 && $kmNow > 0) {
				$proj = (int)round($kmNow / $out['elapsedDays'] * $out['totalDays']);
				$out['kmProjected'] = max($proj, $kmNow);
			} elseif ($out['state'] === 'expired') {
				$out['kmProjected'] = $kmNow;
			}
			$basis = $out['kmProjected'] !== null ? $out['kmProjected'] : $kmNow;
			$out['overKm'] = max(0, $basis - $kmMax);
			$out['overCost'] = $out['overKm'] * (float)($v['cout_km_suplm_ttc'] ?? 0);
		}
		return $out;
	}

	/** "4 250 MAD" (no decimals unless there are cents). */
	public function money($value, $unit = 'MAD')
	{
		if ($value === null || $value === '') {
			return '—';
		}
		$f = (float)$value;
		$dec = abs($f - round($f)) > 0.004 ? 2 : 0;
		return number_format($f, $dec, ',', "\u{202F}") . ($unit !== '' ? "\u{00A0}" . $unit : '');
	}

	/** "29 607" */
	public function num($value, $unit = '')
	{
		if ($value === null || $value === '') {
			return '—';
		}
		return number_format((float)$value, 0, ',', "\u{202F}") . ($unit !== '' ? "\u{00A0}" . $unit : '');
	}

	/** Registration plate text: upper case, collapsed spaces (escaped). */
	public function plate($value)
	{
		$v = trim(preg_replace('/\s+/', ' ', (string)$value));
		return $v === '' ? '—' : h(function_exists('mb_strtoupper') ? mb_strtoupper($v, 'UTF-8') : strtoupper($v));
	}

	/** "Renault Clio" for a brand + model, without repeating the brand when the model already starts with it. */
	public function name($brand, $model)
	{
		$b = trim((string)$brand);
		$m = trim((string)$model);
		if ($b !== '' && stripos($m, $b) === 0) {
			$b = '';
		}
		return $this->title(trim($b . ' ' . $m));
	}

	/** "Renault Clio" from shouting DB values. */
	public function title($value)
	{
		$v = trim(preg_replace('/\s+/', ' ', (string)$value));
		if ($v === '') {
			return '';
		}
		// keep short all-caps tokens such as BMW, TDI, SUV, BVA as they are
		return implode(' ', array_map(function ($w) {
			return (mb_strlen($w, 'UTF-8') <= 3 || preg_match('/\d/', $w)) ? $w : mb_convert_case($w, MB_CASE_TITLE, 'UTF-8');
		}, explode(' ', $v)));
	}

	/**
	 * Fuel card / badge status. Tolerates damaged DB values such as "Bloqu??".
	 * @return array(key: active|blocked|other, kind, label)
	 */
	public function cardState($status)
	{
		$s = strtolower(trim((string)$status));
		if ($s === '' || strpos($s, 'activ') === 0) {
			return array('active', 'ok', 'Active');
		}
		if (strpos($s, 'bloqu') !== false || strpos($s, 'suspend') !== false || strpos($s, 'désactiv') !== false || strpos($s, 'desactiv') !== false) {
			return array('blocked', 'danger', 'Bloquée');
		}
		return array('other', 'muted', $this->title($status));
	}

	/** "7083 5820 0333 7001 95" (escaped) */
	public function cardNumber($value)
	{
		$v = preg_replace('/\s+/', '', (string)$value);
		if ($v === '') {
			return '—';
		}
		return ctype_digit($v) ? h(trim(chunk_split($v, 4, ' '))) : h(trim((string)$value));
	}

	/**
	 * Reference price row: the cheaper of the ALD / Arval monthly rents (TTC), 0 meaning "no offer".
	 * @return string|null 'ald' | 'arval' | null
	 */
	public function bestOffer(array $r)
	{
		$a = (float)($r['loyer_ttc_ald'] ?? 0);
		$b = (float)($r['loyer_ttc_arval'] ?? 0);
		if ($a <= 0 || $b <= 0) {
			return null; // a single offer is not a comparison
		}
		return $a <= $b ? 'ald' : 'arval';
	}

	/** Stored either as a fraction (0.2888) or as a percentage (28.9): "28,9 %" */
	public function percent($value)
	{
		$v = trim((string)$value);
		if ($v === '' || !is_numeric($v)) {
			return $v === '' ? '—' : h($v);
		}
		$f = (float)$v;
		if (abs($f) <= 1.5) {
			$f *= 100;
		}
		return number_format($f, 1, ',', "\u{202F}") . "\u{00A0}%";
	}

	/** "3 mois", "12 jours", "1 an et 2 mois" */
	public function span($days)
	{
		$days = abs((int)$days);
		if ($days < 45) {
			return $days . ' jour' . ($days > 1 ? 's' : '');
		}
		$months = (int)round($days / 30.44);
		if ($months < 12) {
			return $months . ' mois';
		}
		$y = intdiv($months, 12);
		$m = $months % 12;
		return $y . ' an' . ($y > 1 ? 's' : '') . ($m ? ' et ' . $m . ' mois' : '');
	}

	private function day($value)
	{
		$value = trim((string)$value);
		if ($value === '' || strpos($value, '0000-00-00') === 0) {
			return null;
		}
		$ts = strtotime(substr($value, 0, 10));
		return $ts === false ? null : $ts;
	}
}
