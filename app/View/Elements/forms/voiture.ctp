<?php
/**
 * Vehicle form, shared by Voitures/add and Voitures/edit. Posts the same fields as before to
 * VoituresController::add()/edit() (unchanged). Vars: $users (list), $cancel (url array), $isEdit.
 */
$isEdit = !empty($isEdit);
$f = function ($name, $label, array $o = array()) {
	return $this->element('ui/field', array('name' => $name, 'label' => $label) + $o);
};
$serviceOptions = array('Inclus' => 'Inclus', 'Non inclus' => 'Non inclus');
$cur = (string)$this->Form->value('Voiture.service_link');
if ($cur !== '' && !isset($serviceOptions[$cur])) {
	$serviceOptions[$cur] = $cur;
}
?>
<div class="ui-flow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Voiture', array('id' => 'car-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>
		<datalist id="car-lessors"><option value="ALD"><option value="ARVAL"><option value="AVIS"><option value="CHAABI"><option value="BUDGET LOCASOM"></datalist>

		<section class="ui-panel" data-step aria-labelledby="car-s1">
			<div class="ui-panel__head">
				<h2 id="car-s1">Véhicule et collaborateur</h2>
				<p>La voiture, telle qu’elle figure sur la carte grise, et la personne qui la conduit.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('immatriculation', 'Immatriculation', array('icon' => 'tag', 'required' => true, 'error' => 'Saisissez l’immatriculation.', 'attrs' => array('placeholder' => '12345-A-6', 'class' => 'is-plate'))); ?>
					<?php echo $f('user_id', 'Collaborateur', array('type' => 'select', 'icon' => 'user', 'options' => $users, 'empty' => 'Choisissez le collaborateur', 'required' => true, 'error' => 'Choisissez le collaborateur.')); ?>
					<?php echo $f('marque', 'Marque', array('required' => true, 'error' => 'Saisissez la marque.', 'attrs' => array('placeholder' => 'Renault'))); ?>
					<?php echo $f('modele', 'Modèle', array('required' => true, 'error' => 'Saisissez le modèle.', 'attrs' => array('placeholder' => 'Clio 5 1.5 dCi'))); ?>
				</div>
				<?php echo $f('categorie_vr', 'Catégorie', array('optional' => true, 'attrs' => array('placeholder' => 'B - City Car'))); ?>
			</div>

			<div class="ui-panel__head"><h2>Contrat de location</h2><p>La date de fin alimente le calendrier des contrats et les alertes d’échéance.</p></div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('ste_location', 'Société de location', array('icon' => 'building-2', 'required' => true, 'error' => 'Saisissez la société de location.', 'attrs' => array('list' => 'car-lessors', 'placeholder' => 'ALD, Arval…'))); ?>
					<?php echo $f('valeur_locative_ht', 'Loyer mensuel HT', array('type' => 'number', 'unit' => 'MAD', 'optional' => true, 'attrs' => array('step' => '0.01'))); ?>
					<?php echo $f('livraison', 'Livraison', array('type' => 'date', 'required' => true, 'error' => 'Choisissez la date de livraison.')); ?>
					<?php echo $f('duree_mois', 'Durée', array('type' => 'number', 'unit' => 'mois', 'optional' => true, 'attrs' => array('step' => '1', 'inputmode' => 'numeric'))); ?>
					<?php echo $f('fin_contrat', 'Fin de contrat', array('type' => 'date', 'required' => true, 'error' => 'Choisissez la date de fin.', 'help' => 'Calculée depuis la livraison et la durée si vous la laissez vide.')); ?>
					<?php echo $f('service_link', 'Service Link', array('type' => 'select', 'options' => $serviceOptions, 'empty' => 'Non renseigné')); ?>
				</div>
			</div>

			<div class="ui-panel__head"><h2>Kilométrage</h2><p>Le forfait du contrat et le relevé le plus récent.</p></div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('km', 'Km inclus au contrat', array('type' => 'number', 'unit' => 'km', 'optional' => true, 'attrs' => array('step' => '1', 'inputmode' => 'numeric'))); ?>
					<?php echo $f('km_actuel', 'Km au compteur', array('type' => 'number', 'unit' => 'km', 'optional' => true, 'attrs' => array('step' => '1', 'inputmode' => 'numeric'))); ?>
					<?php echo $f('cout_km_suplm_ttc', 'Coût du km supplémentaire', array('type' => 'number', 'unit' => 'MAD TTC', 'optional' => true, 'attrs' => array('step' => '0.001'))); ?>
					<?php echo $f('nbr_pneus', 'Pneus inclus', array('type' => 'number', 'optional' => true, 'attrs' => array('step' => '1', 'inputmode' => 'numeric'))); ?>
				</div>
				<div class="ui-meter" id="car-km" hidden>
					<div class="ui-meter__head"><span>Forfait consommé</span><b></b></div>
					<div class="ui-meter__bar"><span></span></div>
				</div>
			</div>

			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint">Les champs sans mention sont obligatoires.</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Ajouter le véhicule'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>

	<aside class="ui-flow__aside" aria-label="Aperçu">
		<div class="ui-summary">
			<div class="ui-summary__head"><span class="ui-module__count"><?php echo $this->Icon->svg('car'); ?></span> Aperçu</div>
			<div class="car-preview">
				<span class="plate" data-sum="plate">—</span>
				<b data-sum="model">—</b>
			</div>
			<dl>
				<div><dt>Loueur</dt><dd data-sum="lessor" class="is-empty">—</dd></div>
				<div><dt>Contrat</dt><dd data-sum="span" class="is-empty">—</dd></div>
				<div><dt>Échéance</dt><dd data-sum="end" class="is-empty">—</dd></div>
			</dl>
			<p class="ui-summary__note"><?php echo $this->Icon->svg('info'); ?> Un contrat qui se termine dans moins de 90 jours apparaît en orange dans la liste et le calendrier.</p>
		</div>
	</aside>
</div>

<script>
(function () {
	var $ = function (id) { return document.getElementById(id); };
	var form = $('car-form');
	var el = {
		plate: $('f-immatriculation'), brand: $('f-marque'), model: $('f-modele'), lessor: $('f-ste-location'),
		start: $('f-livraison'), end: $('f-fin-contrat'), months: $('f-duree-mois'), km: $('f-km'), now: $('f-km-actuel')
	};
	var set = function (k, v) { var n = form.closest('.ui-flow').querySelector('[data-sum="' + k + '"]'); n.textContent = v || '—'; n.classList.toggle('is-empty', !v); };
	var fmt = function (v) { var d = new Date(v + 'T00:00:00'); return isNaN(d) ? '' : d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' }); };
	var addMonths = function (v, m) { var d = new Date(v + 'T00:00:00'); d.setMonth(d.getMonth() + m); d.setDate(d.getDate() - 1); return d.toISOString().slice(0, 10); };
	var nf = new Intl.NumberFormat('fr-FR');
	var endTouched = !!el.end.value;
	el.end.addEventListener('input', function () { endTouched = !!el.end.value; });

	function refresh() {
		set('plate', el.plate.value.trim().toUpperCase());
		set('model', [el.brand.value.trim(), el.model.value.trim()].filter(Boolean).join(' '));
		set('lessor', el.lessor.value.trim());
		var m = parseInt(el.months.value, 10);
		if (!endTouched && el.start.value && m > 0) el.end.value = addMonths(el.start.value, m);
		set('span', el.start.value && el.end.value ? fmt(el.start.value) + ' → ' + fmt(el.end.value) : '');
		var days = el.end.value ? Math.round((new Date(el.end.value + 'T00:00:00') - new Date(new Date().toDateString())) / 86400000) : null;
		set('end', days === null ? '' : days < 0 ? 'Expiré depuis ' + (-days) + ' j' : days === 0 ? 'Aujourd’hui' : 'Dans ' + days + ' j');
		var km = parseInt(el.km.value, 10), now = parseInt(el.now.value, 10), meter = $('car-km');
		meter.hidden = !(km > 0 && now >= 0);
		if (!meter.hidden) {
			var pct = Math.round(now / km * 100);
			meter.querySelector('b').textContent = nf.format(now) + ' / ' + nf.format(km) + ' km · ' + pct + ' %';
			meter.querySelector('.ui-meter__bar span').style.width = Math.min(100, pct) + '%';
			meter.classList.toggle('is-over', pct > 100);
		}
	}
	['input', 'change'].forEach(function (ev) { form.addEventListener(ev, refresh); });
	form.addEventListener('submit', function (e) {
		if (el.start.value && el.end.value && el.end.value <= el.start.value) {
			e.preventDefault(); e.stopImmediatePropagation();
			var f = el.end.closest('.ui-field');
			f.querySelector('.ui-field__error span').textContent = 'La fin du contrat doit être après la livraison.';
			f.classList.add('is-invalid'); el.end.focus();
		}
	}, true);
	refresh();
})();
</script>
