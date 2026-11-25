<?php
/** Site form, shared by Sites/add and Sites/edit (unchanged controller actions). Vars: $villes, $cancel, $isEdit. */
$isEdit = !empty($isEdit);
$f = function ($name, $label, array $o = array()) {
	return $this->element('ui/field', array('name' => $name, 'label' => $label) + $o);
};
$villes = array_map(function ($v) { return mb_convert_case(trim((string)$v), MB_CASE_TITLE, 'UTF-8'); }, $villes);
?>
<div class="ui-flow ui-flow--narrow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Site', array('id' => 'site-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>
		<section class="ui-panel" data-step aria-labelledby="st-s1">
			<div class="ui-panel__head">
				<h2 id="st-s1">Site</h2>
				<p>La clinique ou le bureau rattaché aux demandes de déplacement et de logement.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('site', 'Nom du site', array('icon' => 'building-2', 'required' => true, 'error' => 'Saisissez le nom du site.')); ?>
					<?php echo $f('ville_id', 'Ville', array('type' => 'select', 'icon' => 'map-pin', 'options' => $villes, 'empty' => 'Choisissez la ville', 'required' => true, 'error' => 'Choisissez la ville.')); ?>
				</div>
				<?php echo $f('adresse', 'Adresse', array('optional' => true)); ?>
				<div class="ui-grid-2">
					<?php echo $f('telephone', 'Téléphone', array('type' => 'tel', 'icon' => 'phone', 'optional' => true, 'attrs' => array('inputmode' => 'tel'))); ?>
					<?php echo $f('mail', 'E-mail', array('type' => 'email', 'icon' => 'mail', 'optional' => true, 'attrs' => array('inputmode' => 'email', 'autocapitalize' => 'none'))); ?>
				</div>
			</div>
			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint"></span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Ajouter le site'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>
</div>
