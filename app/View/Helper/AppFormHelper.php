<?php

App::uses('FormHelper', 'View/Helper');

/**
 * FormHelper with native date pickers.
 *
 * Cake renders date / datetime / time fields as 3 to 6 <select> boxes. Here every such field
 * (whether typed explicitly or inferred from the column type) becomes one native input:
 *   date     → <input type="date">            value "Y-m-d"
 *   datetime → <input type="datetime-local">  value "Y-m-d\TH:i"  (posted with a T, MySQL accepts it)
 *   time     → <input type="time">            value "H:i"
 * Posted values are plain strings, which Model::save() stores as before.
 * Pass 'nativeDate' => false to keep Cake's select boxes for a field.
 *
 * Registered in AppController::$helpers as 'Form' => array('className' => 'AppForm').
 */
class AppFormHelper extends FormHelper
{
	/**
	 * @param string $fieldName
	 * @param string|null $dateFormat
	 * @param string|null $timeFormat
	 * @param array $attributes
	 * @return string
	 */
	public function dateTime($fieldName, $dateFormat = 'DMY', $timeFormat = '12', $attributes = array())
	{
		if (isset($attributes['nativeDate']) && $attributes['nativeDate'] === false) {
			unset($attributes['nativeDate']);
			return parent::dateTime($fieldName, $dateFormat, $timeFormat, $attributes);
		}
		unset($attributes['nativeDate']);

		$kind = $dateFormat === null || $dateFormat === 'NONE' ? 'time' : ($timeFormat === null || $timeFormat === 'NONE' ? 'date' : 'datetime');

		if (!array_key_exists('value', $attributes) || $attributes['value'] === null || $attributes['value'] === '') {
			$attributes = $this->value($attributes, $fieldName);
		}
		$value = $this->_nativeValue(isset($attributes['value']) ? $attributes['value'] : null, $kind);

		// Options that only make sense for the select boxes
		foreach (array('empty', 'minYear', 'maxYear', 'separator', 'interval', 'monthNames', 'round', 'orderYear', 'dateFormat', 'timeFormat', 'minuteInterval', 'value') as $k) {
			unset($attributes[$k]);
		}
		if (isset($attributes['id']) && is_array($attributes['id'])) {
			unset($attributes['id']);
		}

		$attributes['type'] = $kind === 'datetime' ? 'datetime-local' : $kind;
		$attributes['value'] = $value;
		if ($kind === 'datetime' && !isset($attributes['step'])) {
			$attributes['step'] = 60;
		}
		$attributes = $this->_initInputField($fieldName, $attributes);
		$attributes['value'] = $value; // _initInputField may re-read the raw value

		return $this->Html->useTag('input', $attributes['name'], array_diff_key($attributes, array('name' => null)));
	}

	/**
	 * Labels of date fields point at the single native input instead of the "…Day" select.
	 */
	protected function _inputLabel($fieldName, $label, $options)
	{
		if (isset($options['type']) && in_array($options['type'], array('date', 'datetime', 'time'), true)
			&& !(isset($options['nativeDate']) && $options['nativeDate'] === false)) {
			$options['type'] = 'text';
			if (isset($options['id']) && is_array($options['id'])) {
				unset($options['id']);
			}
		}
		return parent::_inputLabel($fieldName, $label, $options);
	}

	/**
	 * Normalise a stored or posted value (string, timestamp or Cake's array form) for a native input.
	 */
	protected function _nativeValue($value, $kind)
	{
		if ($value === null || $value === '' || $value === false) {
			return '';
		}
		if (is_array($value)) {
			$y = isset($value['year']) ? $value['year'] : '';
			$m = isset($value['month']) ? $value['month'] : '';
			$d = isset($value['day']) ? $value['day'] : '';
			$h = isset($value['hour']) ? $value['hour'] : '';
			$i = isset($value['min']) ? $value['min'] : '';
			if (isset($value['meridian']) && $h !== '') {
				$h = (int)$h % 12 + (strtolower($value['meridian']) === 'pm' ? 12 : 0);
			}
			$value = trim(($y !== '' ? sprintf('%04d-%02d-%02d', $y, $m, $d) : '') . ($h !== '' ? sprintf(' %02d:%02d', $h, $i) : ''));
			if ($value === '') {
				return '';
			}
		}
		if (is_numeric($value)) {
			$ts = (int)$value;
		} else {
			if (strpos((string)$value, '0000-00-00') === 0) {
				return '';
			}
			$ts = strtotime(str_replace('T', ' ', (string)$value));
		}
		if ($ts === false) {
			return '';
		}
		switch ($kind) {
			case 'date':
				return date('Y-m-d', $ts);
			case 'time':
				return date('H:i', $ts);
			default:
				return date('Y-m-d\TH:i', $ts);
		}
	}
}
