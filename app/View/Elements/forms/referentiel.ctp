<?php
/**
 * Reference price form, shared by Referentiels/add and edit (unchanged controller actions).
 * Vars: $cancel (url array), $isEdit.
 */
$isEdit = !empty($isEdit);
$f = function ($name, $label, array $o = array()) {
	return $this->element('ui/field', array('name' => $name, 'label' => $label) + $o);
};
$money = array('type' => 'number', 'optional' => true, 'attrs' => array('step' => '0.01'));
$offer = function ($key, $name) use ($f, $money) {
	return '<div class="ui-panel__head"><h2>Offre ' . $name . '</h2><p>Laissez le loyer vide si ' . $name . ' ne propose pas ce modèle.</p></div>'
		. '<div class="ui-panel__body"><div class="ui-grid-2">'
		. $f('loyer_ht_' . $key, 'Loyer mensuel HT', array('unit' => 'MAD') + $money)
		. $f('loyer_ttc_' . $key, 'Loyer mensuel TTC', array('unit' => 'MAD') + $money)
		. $f('km_supp_ht_' . $key, 'Km supplémentaire HT', array('type' => 'number', 'optional' => true, 'unit' => 'MAD', 'attrs' => array('step' => '0.0001')))
		. $f('nb_pneus_' . $key, 'Pneus inclus', array('type' => 'number', 'optional' => true, 'attrs' => array('step' => '1', 'inputmode' => 'numeric')))
		. $f('cat_remplacement_' . $key, 'Véhicule de remplacement', array('optional' => true, 'wide' => true, 'attrs' => array('placeholder' => 'SUV - M - SUV Medium')))
		. '</div></div>';
};
?>
<div class="ui-flow ui-flow--narrow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Referentiel', array('id' => 'ref-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>
		<datalist id="ref-cats"><option value="Directeur Pôle"><option value="Directeur"><option value="Responsable +"><option value="Responsable"><option value="cadre"><option value="coursier"></datalist>
		<section class="ui-panel" data-step aria-labelledby="rf-s1">
			<div class="ui-panel__head">
				<h2 id="rf-s1">Modèle et formule</h2>
				<p>Le véhicule et la formule de location comparés.</p>
			</div>
			<div class="ui-panel__body">
				<?php echo $f('modele', 'Modèle', array('icon' => 'car', 'required' => true, 'error' => 'Saisissez le modèle.', 'attrs' => array('placeholder' => 'Volkswagen Touareg Elegance 2.0L TDI BVA'))); ?>
				<div class="ui-grid-2">
					<?php echo $f('categorie', 'Catégorie de collaborateur', array('optional' => true, 'attrs' => array('list' => 'ref-cats'))); ?>
					<?php echo $f('duree', 'Durée', array('required' => true, 'error' => 'Saisissez la durée.', 'attrs' => array('placeholder' => '48 MOIS'))); ?>
					<?php echo $f('kilometrage', 'Kilométrage', array('required' => true, 'error' => 'Saisissez le kilométrage.', 'attrs' => array('placeholder' => '120 000 KM'))); ?>
				</div>
			</div>
			<?php echo $offer('ald', 'ALD'); ?>
			<?php echo $offer('arval', 'Arval'); ?>
			<div class="ui-panel__head"><h2>Synthèse</h2><p>Les valeurs calculées à partir des offres.</p></div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('moyenne_offres_ttc', 'Moyenne des offres TTC', array('unit' => 'MAD') + $money); ?>
					<?php echo $f('valeur_actuelle_moy_ttc', 'Valeur actuelle moyenne TTC', array('unit' => 'MAD') + $money); ?>
					<?php echo $f('augmentation_pourcent', 'Augmentation', array('optional' => true, 'help' => 'En fraction (0,28) ou en pourcentage (28).', 'attrs' => array('inputmode' => 'decimal'))); ?>
				</div>
			</div>
			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint">Les champs sans mention sont obligatoires.</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Ajouter le prix'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>
</div>
