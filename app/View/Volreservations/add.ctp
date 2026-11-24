<?php
/**
 * Demande de billet d’avion: 2-step flow (Trajet → Documents), live summary on desktop,
 * sticky action bar on phones. Field names are unchanged; VolreservationsController::add() is untouched.
 */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Demande de billet d’avion');
$this->set('pageSubtitle', 'Deux étapes : votre trajet, puis les pièces justificatives. L’agence émet le billet dès validation.');
$err = function ($field) {
	return $this->Form->isFieldError($field) ? $this->Form->error($field, null, array('wrap' => 'p', 'class' => 'ui-field__help', 'escape' => true)) : '';
};
$alert = $this->Icon->svg('circle-alert');
$cities = array('Casablanca', 'Rabat', 'Marrakech', 'Agadir', 'Tanger', 'Fès', 'Oujda', 'Nador', 'Laâyoune', 'Dakhla', 'Tétouan', 'Essaouira', 'Ouarzazate', 'Errachidia', 'Al Hoceima', 'Guelmim', 'Béni Mellal', 'Paris', 'Madrid', 'Istanbul', 'Dubai');
?>
<div class="ui-flow">
	<div class="ui-flow__main">
		<ol class="ui-steps" data-steps-for="flight-form" aria-label="Étapes">
			<li><span>Trajet</span></li>
			<li><span>Documents</span></li>
		</ol>

		<?php echo $this->Form->create('Volreservation', array('type' => 'file', 'id' => 'flight-form', 'data-flow' => '', 'novalidate' => true, 'inputDefaults' => array('div' => false, 'label' => false))); ?>

		<section class="ui-panel" data-step aria-labelledby="flight-s1">
			<div class="ui-panel__head">
				<h2 id="flight-s1">Votre trajet</h2>
				<p>Le site qui prend en charge la mission, l’itinéraire et les dates souhaitées.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-field" data-required>
					<label for="fl-site">Site Akdital</label>
					<div class="ui-input-ico">
						<?php echo $this->Icon->svg('building-2'); ?>
						<?php echo $this->Form->select('site_id', $sites, array('id' => 'fl-site', 'empty' => 'Choisissez le site de prise en charge')); ?>
					</div>
					<p class="ui-field__help">Le site qui finance et suit le déplacement.</p>
					<p class="ui-field__error"><?php echo $alert; ?>Choisissez un site.</p>
					<?php echo $err('site_id'); ?>
				</div>

				<div class="ui-route">
					<div class="ui-field" data-required>
						<label for="fl-from">Départ</label>
						<div class="ui-input-ico">
							<?php echo $this->Icon->svg('plane-takeoff'); ?>
							<?php echo $this->Form->text('depart', array('id' => 'fl-from', 'list' => 'fl-cities', 'autocomplete' => 'off', 'placeholder' => 'Ville de départ')); ?>
						</div>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez la ville de départ.</p>
						<?php echo $err('depart'); ?>
					</div>
					<button type="button" class="ui-route__swap" data-swap aria-label="Inverser départ et destination" title="Inverser"><?php echo $this->Icon->svg('arrow-left-right'); ?></button>
					<div class="ui-field" data-required>
						<label for="fl-to">Destination</label>
						<div class="ui-input-ico">
							<?php echo $this->Icon->svg('map-pin'); ?>
							<?php echo $this->Form->text('destination', array('id' => 'fl-to', 'list' => 'fl-cities', 'autocomplete' => 'off', 'placeholder' => 'Ville d’arrivée')); ?>
						</div>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez la destination.</p>
						<?php echo $err('destination'); ?>
					</div>
				</div>
				<datalist id="fl-cities">
					<?php foreach ($cities as $c): ?><option value="<?php echo h($c); ?>"></option><?php endforeach; ?>
				</datalist>

				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="fl-out">Date de départ</label>
						<?php echo $this->Form->text('date_aller', array('type' => 'date', 'id' => 'fl-out', 'min' => date('Y-m-d'))); ?>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez la date de départ.</p>
						<?php echo $err('date_aller'); ?>
					</div>
					<div class="ui-field" data-required>
						<label for="fl-back">Date de retour</label>
						<?php echo $this->Form->text('date_retour', array('type' => 'date', 'id' => 'fl-back', 'min' => date('Y-m-d'))); ?>
						<p class="ui-field__error" data-msg-default="Choisissez la date de retour."><?php echo $alert; ?><span>Choisissez la date de retour.</span></p>
						<?php echo $err('date_retour'); ?>
					</div>
				</div>

				<label class="ui-switch">
					<input type="hidden" name="data[Volreservation][transfer]" id="fl-transfer-value" value="">
					<input type="checkbox" id="fl-transfer">
					<span class="ui-switch__track" aria-hidden="true"></span>
					<span><b>Ajouter un transfert</b><small>Une navette entre l’aéroport et votre lieu de mission.</small></span>
				</label>
			</div>
			<div class="ui-panel__foot">
				<span class="hint">Étape 1 sur 2</span>
				<button type="button" class="ui-btn ui-btn--primary" data-next>Continuer <?php echo $this->Icon->svg('arrow-right'); ?></button>
			</div>
		</section>

		<section class="ui-panel" data-step aria-labelledby="flight-s2" hidden>
			<div class="ui-panel__head">
				<h2 id="flight-s2">Pièces justificatives</h2>
				<p>Tous les documents sont obligatoires pour que l’agence émette le billet.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-field" data-required>
					<label for="fl-odm">Numéro d’ordre de mission</label>
					<div class="ui-input-ico">
						<?php echo $this->Icon->svg('file-text'); ?>
						<?php echo $this->Form->text('num_odm', array('id' => 'fl-odm', 'autocomplete' => 'off', 'placeholder' => 'Ex. ODM-2026-0142', 'autocapitalize' => 'characters')); ?>
					</div>
					<p class="ui-field__error"><?php echo $alert; ?>Saisissez le numéro d’ODM.</p>
					<?php echo $err('num_odm'); ?>
				</div>

				<?php
				$uploads = array(
					'ordre_mission' => array('Ordre de mission signé', 'PDF ou photo, plusieurs fichiers possibles'),
					'cin' => array('Carte d’identité (CIN)', 'Recto et verso, PDF ou photo'),
					'passport' => array('Passeport', 'Page d’identité, PDF ou photo'),
				);
				foreach ($uploads as $name => $u): ?>
					<div class="ui-field" data-required>
						<span class="ui-field__label" id="fl-<?php echo $name; ?>-lbl"><?php echo h($u[0]); ?></span>
						<div class="ui-upload">
							<span class="ui-upload__ico"><?php echo $this->Icon->svg('upload'); ?></span>
							<span class="ui-upload__txt"><b>Déposez ou choisissez un fichier</b><small><?php echo h($u[1]); ?> · 10 Mo max.</small></span>
							<span class="ui-act ui-upload__btn">Parcourir</span>
							<?php echo $this->Form->file($name, array(
								'name' => 'data[Volreservation][' . $name . '][]',
								'accept' => '.jpg,.jpeg,.png,.pdf',
								'multiple' => true,
								'aria-labelledby' => 'fl-' . $name . '-lbl',
							)); ?>
						</div>
						<ul class="ui-files"></ul>
						<p class="ui-field__error"><?php echo $alert; ?>Ajoutez ce document.</p>
					</div>
				<?php endforeach; ?>

				<div class="ui-field" data-required>
					<label for="fl-motif">Motif du voyage</label>
					<?php echo $this->Form->textarea('message', array('id' => 'fl-motif', 'rows' => 4, 'placeholder' => 'Ex. Audit qualité de la clinique d’Agadir, 2 jours')); ?>
					<p class="ui-field__help">Une phrase suffit : la mission et sa durée.</p>
					<p class="ui-field__error"><?php echo $alert; ?>Expliquez brièvement le motif du voyage.</p>
					<?php echo $err('message'); ?>
				</div>
			</div>
			<div class="ui-panel__foot">
				<button type="button" class="ui-btn ui-btn--secondary" data-prev><?php echo $this->Icon->svg('arrow-left'); ?> Retour</button>
				<span class="hint">Étape 2 sur 2</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> Envoyer la demande</button>
			</div>
		</section>

		<?php echo $this->Form->end(); ?>
	</div>

	<aside class="ui-flow__aside" aria-label="Récapitulatif">
		<div class="ui-summary">
			<div class="ui-summary__head"><span class="ui-module__count"><?php echo $this->Icon->svg('plane'); ?></span> Récapitulatif</div>
			<dl>
				<div><dt>Site</dt><dd data-sum="site" class="is-empty">—</dd></div>
				<div><dt>Trajet</dt><dd data-sum="route" class="is-empty">—</dd></div>
				<div><dt>Aller</dt><dd data-sum="out" class="is-empty">—</dd></div>
				<div><dt>Retour</dt><dd data-sum="back" class="is-empty">—</dd></div>
				<div><dt>Transfert</dt><dd data-sum="transfer">Non</dd></div>
			</dl>
			<p class="ui-summary__note"><?php echo $this->Icon->svg('info'); ?> L’agence de voyage reçoit votre demande, émet le billet et vous le retrouvez dans « Mes billets ».</p>
		</div>
	</aside>
</div>

<script>
(function () {
	var $ = function (id) { return document.getElementById(id); };
	var out = $('fl-out'), back = $('fl-back'), from = $('fl-from'), to = $('fl-to'), site = $('fl-site');
	var fmt = function (v) {
		if (!v) return '';
		var d = new Date(v + 'T00:00:00');
		return isNaN(d) ? v : d.toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
	};
	var set = function (key, val) {
		var el = document.querySelector('[data-sum="' + key + '"]');
		if (!el) return;
		el.textContent = val || '—';
		el.classList.toggle('is-empty', !val);
	};
	var refresh = function () {
		set('site', site.value ? site.options[site.selectedIndex].text : '');
		set('route', from.value && to.value ? from.value + ' → ' + to.value : (from.value || to.value));
		set('out', fmt(out.value));
		set('back', fmt(back.value));
		set('transfer', $('fl-transfer').checked ? 'Oui' : 'Non');
	};

	// Return can't be before departure; prefill it on first pick
	out.addEventListener('change', function () {
		back.min = out.value || back.min;
		if (!back.value || back.value < out.value) back.value = out.value;
		refresh();
	});
	document.querySelector('[data-swap]').addEventListener('click', function () {
		var t = from.value; from.value = to.value; to.value = t; refresh();
	});
	$('fl-transfer').addEventListener('change', function () {
		$('fl-transfer-value').value = this.checked ? '1' : '';
		refresh();
	});
	document.getElementById('flight-form').addEventListener('input', refresh);
	document.getElementById('flight-form').addEventListener('change', refresh);

	window.MgrFlowHooks = window.MgrFlowHooks || {};
	window.MgrFlowHooks['flight-form'] = {
		beforeNext: function () {
			var field = back.closest('.ui-field');
			var bad = out.value && back.value && back.value < out.value;
			if (bad) {
				field.dataset.customError = '1';
				field.querySelector('.ui-field__error span').textContent = 'Le retour doit être après le départ.';
				field.classList.add('is-invalid');
				back.focus();
				return false;
			}
			delete field.dataset.customError;
			return true;
		}
	};
	back.addEventListener('change', function () {
		var field = back.closest('.ui-field');
		if (!(out.value && back.value && back.value < out.value)) {
			delete field.dataset.customError;
			field.querySelector('.ui-field__error span').textContent = 'Choisissez la date de retour.';
		}
	});
	refresh();
})();
</script>
