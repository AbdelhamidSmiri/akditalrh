<?php
/**
 * Jawaz toll badge form, shared by Tagjawazs/add and edit (unchanged controller actions).
 * Vars: $users, $sites (lists), $cancel (url array), $isEdit.
 */
$isEdit = !empty($isEdit);
$f = function ($name, $label, array $o = array()) {
	return $this->element('ui/field', array('name' => $name, 'label' => $label) + $o);
};
?>
<div class="ui-flow ui-flow--narrow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Tagjawaz', array('id' => 'tag-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>
		<section class="ui-panel" data-step aria-labelledby="tg-s1">
			<div class="ui-panel__head">
				<h2 id="tg-s1">Badge Jawaz</h2>
				<p>Le badge de télépéage autoroutier, son titulaire et son site.</p>
			</div>
			<div class="ui-panel__body">
				<?php echo $f('ref_jawaz', 'Référence du badge', array('icon' => 'ticket', 'required' => true, 'error' => 'Saisissez la référence du badge.', 'help' => 'Le numéro imprimé sous le code-barres du badge.', 'attrs' => array('inputmode' => 'numeric', 'class' => 'tnum'))); ?>
				<div class="ui-grid-2">
					<?php echo $f('user_id', 'Collaborateur', array('type' => 'select', 'icon' => 'user', 'options' => $users, 'empty' => 'Choisissez le collaborateur', 'required' => true, 'error' => 'Choisissez le collaborateur.')); ?>
					<?php echo $f('site_id', 'Site', array('type' => 'select', 'icon' => 'building-2', 'options' => $sites, 'empty' => 'Choisissez le site', 'required' => true, 'error' => 'Choisissez le site.')); ?>
				</div>
			</div>
			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint">Tous les champs sont obligatoires.</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Ajouter le badge'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>
</div>
