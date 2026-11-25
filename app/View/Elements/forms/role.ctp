<?php
/** Role form, shared by Roles/add and Roles/edit (unchanged controller actions). Vars: $cancel, $isEdit. */
$isEdit = !empty($isEdit);
?>
<div class="ui-flow ui-flow--narrow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Role', array('id' => 'role-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>
		<section class="ui-panel" data-step aria-labelledby="rl-s1">
			<div class="ui-panel__head">
				<h2 id="rl-s1">Rôle</h2>
				<p>Le nom du rôle et le prix maximal accepté pour une nuit d’hôtel.</p>
			</div>
			<div class="ui-panel__body">
				<?php echo $this->element('ui/field', array('name' => 'role', 'label' => 'Nom du rôle', 'icon' => 'shield', 'required' => true, 'error' => 'Saisissez le nom du rôle.', 'help' => 'Admin et Agence ont des menus dédiés : gardez ces deux noms tels quels.')); ?>
				<?php echo $this->element('ui/field', array('name' => 'plafond_hotel', 'label' => 'Plafond hôtel', 'type' => 'number', 'unit' => 'MAD / nuit', 'optional' => true, 'help' => '0 pour un rôle qui ne réserve pas d’hôtel.', 'attrs' => array('step' => '1', 'inputmode' => 'numeric'))); ?>
			</div>
			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint"></span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Créer le rôle'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>
</div>
