<?php
/**
 * Fuel card form, shared by Cartecarburants/add and edit. Same fields as before, posted to the
 * unchanged controller actions. Vars: $users, $sites (lists), $cancel (url array), $isEdit.
 */
$isEdit = !empty($isEdit);
$f = function ($name, $label, array $o = array()) {
	return $this->element('ui/field', array('name' => $name, 'label' => $label) + $o);
};
$statusOptions = array('Active' => 'Active', 'Bloquée' => 'Bloquée');
$cur = (string)$this->Form->value('Cartecarburant.status');
if ($cur !== '' && !isset($statusOptions[$cur])) {
	$statusOptions[$cur] = $cur;
}
?>
<div class="ui-flow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Cartecarburant', array('id' => 'card-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>
		<datalist id="card-types"><option value="Voiture"><option value="Voiture de fonction"><option value="Voiture de service"><option value="Motocycle"></datalist>
		<datalist id="card-providers"><option value="AFRIQUIA"><option value="SHELL"><option value="TOTALENERGIES"><option value="WINXO"></datalist>

		<section class="ui-panel" data-step aria-labelledby="cd-s1">
			<div class="ui-panel__head">
				<h2 id="cd-s1">La carte</h2>
				<p>Les informations imprimées sur la carte et son plafond mensuel.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('carte_labelle', 'Libellé de la carte', array('icon' => 'tag', 'required' => true, 'error' => 'Saisissez le libellé.')); ?>
					<?php echo $f('identifiant', 'Numéro de carte', array('required' => true, 'error' => 'Saisissez le numéro de carte.', 'attrs' => array('inputmode' => 'numeric', 'class' => 'tnum'))); ?>
					<?php echo $f('prestataire', 'Prestataire', array('icon' => 'fuel', 'required' => true, 'error' => 'Saisissez le prestataire.', 'attrs' => array('list' => 'card-providers'))); ?>
					<?php echo $f('nv_plafond', 'Plafond mensuel', array('type' => 'number', 'unit' => 'MAD', 'optional' => true, 'attrs' => array('step' => '0.01'))); ?>
					<?php echo $f('type_mt', 'Type de véhicule', array('optional' => true, 'attrs' => array('list' => 'card-types'))); ?>
					<?php echo $f('status', 'Statut', array('type' => 'select', 'options' => $statusOptions, 'empty' => false)); ?>
				</div>
			</div>
			<div class="ui-panel__head"><h2>Titulaire</h2><p>Le collaborateur responsable de la carte et son site.</p></div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('user_id', 'Collaborateur', array('type' => 'select', 'icon' => 'user', 'options' => $users, 'empty' => 'Choisissez le collaborateur', 'required' => true, 'error' => 'Choisissez le collaborateur.')); ?>
					<?php echo $f('site_id', 'Site', array('type' => 'select', 'icon' => 'building-2', 'options' => $sites, 'empty' => 'Choisissez le site', 'required' => true, 'error' => 'Choisissez le site.')); ?>
				</div>
				<?php echo $f('utilisateur', 'Nom affiché sur la carte', array('required' => true, 'error' => 'Saisissez le nom de l’utilisateur.', 'help' => 'Souvent le nom du collaborateur, ou le véhicule pour une carte de service.')); ?>
			</div>
			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint">Les champs sans mention sont obligatoires.</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Ajouter la carte'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>
	<aside class="ui-flow__aside" aria-label="Aperçu">
		<div class="fuelcard" id="card-preview">
			<div class="fuelcard__top"><span class="fuelcard__brand" data-p="provider">Carte carburant</span><span class="fuelcard__chip" aria-hidden="true"></span></div>
			<div class="fuelcard__num" data-p="num">•••• •••• ••••</div>
			<div class="fuelcard__bottom"><span><small>Titulaire</small><span data-p="who">—</span></span><span style="text-align:right"><small>Plafond</small><span data-p="max">—</span></span></div>
		</div>
	</aside>
</div>
<script>
(function () {
	var form = document.getElementById('card-form'), card = document.getElementById('card-preview');
	var v = function (id) { var e = document.getElementById(id); return e ? e.value.trim() : ''; };
	var p = function (k, t) { card.querySelector('[data-p="' + k + '"]').textContent = t; };
	var nf = new Intl.NumberFormat('fr-FR');
	function refresh() {
		p('provider', v('f-prestataire').toUpperCase() || 'Carte carburant');
		var n = v('f-identifiant').replace(/\s+/g, '');
		p('num', n ? n.replace(/(.{4})/g, '$1 ').trim() : '•••• •••• ••••');
		p('who', v('f-utilisateur') || '—');
		var m = parseFloat(v('f-nv-plafond'));
		p('max', m > 0 ? nf.format(m) + ' MAD' : '—');
		card.classList.toggle('is-blocked', /bloq/i.test(v('f-status')));
	}
	['input', 'change'].forEach(function (e) { form.addEventListener(e, refresh); });
	refresh();
})();
</script>
