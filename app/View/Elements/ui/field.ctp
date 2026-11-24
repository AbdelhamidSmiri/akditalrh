<?php
/**
 * One form field in the MGR style. Values and validation errors come from the Form helper as usual.
 *
 *   echo $this->element('ui/field', array(
 *     'name' => 'immatriculation', 'label' => 'Immatriculation',
 *     'type' => 'text',            // text | number | date | select | textarea | email | tel
 *     'icon' => 'tag',             // optional lucide icon on the left
 *     'unit' => 'km',              // optional unit on the right
 *     'options' => array(...),     // select only; 'empty' => 'Choisissez…'
 *     'required' => true,          // client check by the data-flow script + server validation
 *     'optional' => true,          // shows "(facultatif)"
 *     'help' => '…', 'error' => 'Message when empty', 'attrs' => array('step' => '0.01'),
 *     'wide' => true,              // span both columns of a .ui-grid-2
 *   ));
 */
$type = isset($type) ? $type : 'text';
$id = isset($id) ? $id : 'f-' . str_replace(array('.', '_'), '-', $name);
$attrs = (isset($attrs) ? $attrs : array()) + array('id' => $id);
$required = !empty($required);
$serverError = $this->Form->isFieldError($name);
$alert = $this->Icon->svg('circle-alert');

if ($type === 'select') {
	$control = $this->Form->select($name, isset($options) ? $options : array(), $attrs + array('empty' => isset($empty) ? $empty : 'Choisissez…'));
} elseif ($type === 'textarea') {
	$control = $this->Form->textarea($name, $attrs + array('rows' => 3));
} else {
	if ($type === 'number') {
		$attrs += array('inputmode' => 'decimal', 'step' => 'any', 'min' => 0);
	}
	if ($type === 'date') {
		// the column is a DATE: keep only the day part of the stored value
		$cur = $this->Form->value($name);
		$cur = is_array($cur) ? (isset($cur['value']) ? $cur['value'] : '') : (string)$cur;
		$attrs += array('value' => $cur !== '' ? substr($cur, 0, 10) : '');
	}
	if (!isset($attrs['value'])) {
		// a one-line input drops line breaks without a space ("SUV\nMedium" -> "SUVMedium"): turn them into spaces
		$cur = $this->Form->value($name);
		if (is_string($cur) && preg_match('/\R/', $cur)) {
			$attrs['value'] = trim(preg_replace('/\s*\R\s*/', ' ', $cur));
		}
	}
	$control = $this->Form->text($name, $attrs + array('type' => $type, 'autocomplete' => 'off'));
}
if (!empty($unit)) {
	$control = '<div class="ui-input-unit">' . $control . '<span>' . h($unit) . '</span></div>';
}
if (!empty($icon)) {
	$control = '<div class="ui-input-ico">' . $this->Icon->svg($icon) . $control . '</div>';
}
$msg = $serverError ? strip_tags($this->Form->error($name, null, array('wrap' => false))) : (isset($error) ? $error : 'Ce champ est obligatoire.');
?>
<div class="ui-field<?php echo $serverError ? ' is-invalid' : ''; ?><?php echo !empty($wide) ? ' ui-field--wide' : ''; ?>"<?php echo $required ? ' data-required' : ''; ?>>
	<label for="<?php echo h($id); ?>"><?php echo h($label); ?><?php if (!empty($optional)): ?> <span class="opt">(facultatif)</span><?php endif; ?></label>
	<?php echo $control; ?>
	<?php if (!empty($help)): ?><p class="ui-field__help"><?php echo h($help); ?></p><?php endif; ?>
	<p class="ui-field__error"><?php echo $alert; ?><span><?php echo h($msg); ?></span></p>
</div>
