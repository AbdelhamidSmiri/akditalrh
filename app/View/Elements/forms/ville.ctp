<?php
/** City form, shared by Villes/add and Villes/edit (unchanged controller actions). Vars: $cancel, $isEdit. */
$isEdit = !empty($isEdit);
?>
<div class="ui-flow ui-flow--narrow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Ville', array('id' => 'city-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>
		<section class="ui-panel" data-step aria-labelledby="vl-s1">
			<div class="ui-panel__head">
				<h2 id="vl-s1">Ville</h2>
				<p>Les villes servent aux sites, aux hôtels conventionnés et aux appartements.</p>
			</div>
			<div class="ui-panel__body">
				<?php echo $this->element('ui/field', array('name' => 'ville', 'label' => 'Nom de la ville', 'icon' => 'map-pin', 'required' => true, 'error' => 'Saisissez le nom de la ville.', 'attrs' => array('placeholder' => 'Casablanca'))); ?>
			</div>
			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint"></span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Ajouter la ville'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>
</div>
