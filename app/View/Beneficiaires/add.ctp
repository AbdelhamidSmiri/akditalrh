<?php
/**
 * Affecter un logement: 3-step flow (Séjour → Logement → Bénéficiaire).
 * Step 2 searches free apartments through BeneficiairesController::recherche() (AJAX, now sent with the CSRF token).
 * Field names are unchanged; add() is untouched (it saves, emails the beneficiary, then redirects).
 */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Affecter un logement');
$this->set('pageSubtitle', 'Choisissez les dates, un appartement libre, puis renseignez la personne à loger : elle reçoit les conditions par e-mail.');
$alert = $this->Icon->svg('circle-alert');
$statuts = array('Stagiaire' => 'Stagiaire', 'Employe' => 'Employé', 'Externe' => 'Externe', 'Nouvelle recrue' => 'Nouvelle recrue', 'Autre' => 'Autre');
$urls = array(
	'search' => $this->Html->url(array('controller' => 'beneficiaires', 'action' => 'recherche')),
	'media' => $this->Html->url(array('controller' => 'media', 'action' => 'serve', 'appartements')),
	'view' => $this->Html->url(array('controller' => 'appartements', 'action' => 'view')),
	'sprite' => $this->Icon->spriteUrl(),
);
?>
<div class="ui-flow">
	<div class="ui-flow__main">
		<ol class="ui-steps" data-steps-for="housing-form" aria-label="Étapes">
			<li><span>Séjour</span></li>
			<li><span>Logement</span></li>
			<li><span>Bénéficiaire</span></li>
		</ol>

		<?php echo $this->Form->create('Beneficiaire', array('id' => 'housing-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php echo $this->Form->hidden('appartement_id', array('id' => 'hs-appt')); ?>

		<section class="ui-panel" data-step aria-labelledby="hs-s1">
			<div class="ui-panel__head">
				<h2 id="hs-s1">Le séjour</h2>
				<p>Les dates et le type de logement : nous cherchons ensuite les appartements qui ont une place libre sur toute la période.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="hs-in">Arrivée</label>
						<?php echo $this->Form->text('date_debut', array('type' => 'date', 'id' => 'hs-in', 'min' => date('Y-m-d'))); ?>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez la date d’arrivée.</p>
					</div>
					<div class="ui-field" data-required>
						<label for="hs-out">Départ</label>
						<?php echo $this->Form->text('date_fin', array('type' => 'date', 'id' => 'hs-out', 'min' => date('Y-m-d'))); ?>
						<p class="ui-field__error"><?php echo $alert; ?><span>Choisissez la date de départ.</span></p>
					</div>
				</div>
				<p class="ui-alert" id="hs-nights" hidden><?php echo $this->Icon->svg('moon'); ?><span></span></p>
				<div class="ui-field" data-required>
					<span class="ui-field__label" id="hs-sex-lbl">Logement réservé aux</span>
					<div class="ui-seg ui-seg--big" role="radiogroup" aria-labelledby="hs-sex-lbl">
						<label><input type="radio" name="data[Beneficiaire][sexe]" value="Homme"><span><?php echo $this->Icon->svg('user'); ?> Hommes</span></label>
						<label><input type="radio" name="data[Beneficiaire][sexe]" value="Femme"><span><?php echo $this->Icon->svg('user'); ?> Femmes</span></label>
					</div>
					<p class="ui-field__error"><?php echo $alert; ?>Indiquez s’il s’agit d’un homme ou d’une femme.</p>
				</div>
				<div class="ui-field" data-required>
					<label for="hs-city">Ville</label>
					<div class="ui-input-ico"><?php echo $this->Icon->svg('map-pin'); ?>
						<?php echo $this->Form->select('ville_id', array_map(function ($v) { return mb_convert_case(trim((string)$v), MB_CASE_TITLE, 'UTF-8'); }, $villes), array('id' => 'hs-city', 'empty' => 'Choisissez la ville')); ?>
					</div>
					<p class="ui-field__error"><?php echo $alert; ?>Choisissez la ville.</p>
				</div>
			</div>
			<div class="ui-panel__foot">
				<span class="hint">Étape 1 sur 3</span>
				<button type="button" class="ui-btn ui-btn--primary" data-next><?php echo $this->Icon->svg('search'); ?> Voir les logements libres</button>
			</div>
		</section>

		<section class="ui-panel" data-step aria-labelledby="hs-s2" hidden>
			<div class="ui-panel__head">
				<h2 id="hs-s2">Choisissez un logement</h2>
				<p id="hs-sub">Appartements avec au moins une place libre sur la période.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-field" data-required>
					<span class="sr-only" id="hs-appt-lbl">Appartement</span>
					<div class="ui-choices" id="hs-results" role="radiogroup" aria-labelledby="hs-appt-lbl"></div>
					<p class="ui-field__error"><?php echo $alert; ?>Sélectionnez un appartement pour continuer.</p>
				</div>
			</div>
			<div class="ui-panel__foot">
				<button type="button" class="ui-btn ui-btn--secondary" data-prev><?php echo $this->Icon->svg('arrow-left'); ?> Retour</button>
				<span class="hint">Étape 2 sur 3</span>
				<button type="button" class="ui-btn ui-btn--primary" data-next>Continuer <?php echo $this->Icon->svg('arrow-right'); ?></button>
			</div>
		</section>

		<section class="ui-panel" data-step aria-labelledby="hs-s3" hidden>
			<div class="ui-panel__head">
				<h2 id="hs-s3">La personne à loger</h2>
				<p>Elle reçoit un e-mail pour accepter les conditions du logement avant son arrivée.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="hs-name">Nom complet</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('user'); ?><?php echo $this->Form->text('nom', array('id' => 'hs-name', 'autocomplete' => 'off', 'placeholder' => 'Prénom et nom')); ?></div>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez le nom de la personne.</p>
					</div>
					<div class="ui-field" data-required>
						<label for="hs-status">Profil</label>
						<?php echo $this->Form->select('status', $statuts, array('id' => 'hs-status', 'empty' => 'Choisissez le profil')); ?>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez le profil.</p>
					</div>
				</div>
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="hs-mail">E-mail</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('mail'); ?><?php echo $this->Form->text('mail', array('id' => 'hs-mail', 'type' => 'email', 'inputmode' => 'email', 'autocomplete' => 'off', 'placeholder' => 'prenom.nom@akdital.ma')); ?></div>
						<p class="ui-field__help">Les conditions du logement sont envoyées à cette adresse.</p>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez une adresse e-mail.</p>
					</div>
					<div class="ui-field" data-required>
						<label for="hs-tel">Téléphone</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('phone'); ?><?php echo $this->Form->text('telephone', array('id' => 'hs-tel', 'type' => 'tel', 'inputmode' => 'tel', 'autocomplete' => 'off', 'placeholder' => '06 …')); ?></div>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez un numéro de téléphone.</p>
					</div>
				</div>
				<div class="ui-field">
					<label for="hs-site">Site Akdital <span class="opt">(facultatif)</span></label>
					<div class="ui-input-ico"><?php echo $this->Icon->svg('building-2'); ?>
						<?php echo $this->Form->select('site_id', $sites, array('id' => 'hs-site', 'empty' => 'Choisissez le site')); ?>
					</div>
				</div>
				<div class="ui-field">
					<label for="hs-note">Notes <span class="opt">(facultatif)</span></label>
					<?php echo $this->Form->textarea('note', array('id' => 'hs-note', 'rows' => 3, 'placeholder' => 'Ex. arrivée tardive, besoin particulier…')); ?>
				</div>
			</div>
			<div class="ui-panel__foot">
				<button type="button" class="ui-btn ui-btn--secondary" data-prev><?php echo $this->Icon->svg('arrow-left'); ?> Retour</button>
				<span class="hint">Étape 3 sur 3</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> Affecter le logement</button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>

	<aside class="ui-flow__aside" aria-label="Récapitulatif">
		<div class="ui-summary">
			<div class="ui-summary__head"><span class="ui-module__count"><?php echo $this->Icon->svg('building-2'); ?></span> Récapitulatif</div>
			<dl>
				<div><dt>Dates</dt><dd data-sum="dates" class="is-empty">—</dd></div>
				<div><dt>Logement</dt><dd data-sum="type" class="is-empty">—</dd></div>
				<div><dt>Ville</dt><dd data-sum="city" class="is-empty">—</dd></div>
				<div><dt>Appartement</dt><dd data-sum="appt" class="is-empty">—</dd></div>
				<div><dt>Personne</dt><dd data-sum="who" class="is-empty">—</dd></div>
			</dl>
			<p class="ui-summary__note"><?php echo $this->Icon->svg('info'); ?> L’affectation passe « en cours », puis « validée » quand la personne accepte les conditions reçues par e-mail.</p>
		</div>
	</aside>
</div>

<script>
(function () {
	var URLS = <?php echo json_encode($urls, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
	var $ = function (id) { return document.getElementById(id); };
	var form = $('housing-form'), dIn = $('hs-in'), dOut = $('hs-out'), city = $('hs-city'), box = $('hs-results');
	var found = {}, lastKey = null;
	var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
	var icon = function (n) { return '<svg class="ui-ico" aria-hidden="true"><use href="' + URLS.sprite + '#' + n + '"></use></svg>'; };
	var fmt = function (v) { if (!v) return ''; var d = new Date(v + 'T00:00:00'); return isNaN(d) ? v : d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short', year: 'numeric' }); };
	var nights = function () { if (!dIn.value || !dOut.value) return 0; var n = Math.round((new Date(dOut.value) - new Date(dIn.value)) / 86400000); return n > 0 ? n : 0; };
	var sex = function () { var r = form.querySelector('input[name="data[Beneficiaire][sexe]"]:checked'); return r ? r.value : ''; };
	var set = function (k, v) { var el = document.querySelector('[data-sum="' + k + '"]'); if (!el) return; el.textContent = v || '—'; el.classList.toggle('is-empty', !v); };
	var refresh = function () {
		var n = nights();
		set('dates', dIn.value && dOut.value ? fmt(dIn.value) + ' → ' + fmt(dOut.value) + (n ? ' · ' + n + ' nuit' + (n > 1 ? 's' : '') : '') : '');
		set('type', sex() ? (sex() === 'Femme' ? 'Appartement femmes' : 'Appartement hommes') : '');
		set('city', city.value ? tc(city.options[city.selectedIndex].text) : '');
		var a = found[$('hs-appt').value]; set('appt', a ? a.nom : '');
		set('who', $('hs-name').value.trim());
		var note = $('hs-nights');
		note.hidden = !n; if (n) note.querySelector('span').textContent = n + ' nuit' + (n > 1 ? 's' : '') + ' du ' + fmt(dIn.value) + ' au ' + fmt(dOut.value) + '.';
	};
	['input', 'change'].forEach(function (ev) { form.addEventListener(ev, refresh); });
	dIn.addEventListener('change', function () { dOut.min = dIn.value || dOut.min; if (dOut.value && dOut.value <= dIn.value) dOut.value = ''; });
	box.addEventListener('change', function (e) { if (e.target.name === 'hs_appt') { $('hs-appt').value = e.target.value; box.closest('.ui-field').classList.remove('is-invalid'); refresh(); } });

	function tc(t) { return String(t || '').toLowerCase().replace(/(^|[\s\-'])(\S)/g, function (m, a, b) { return a + b.toUpperCase(); }); }
	function search() {
		var key = [dIn.value, dOut.value, sex(), city.value].join('|');
		if (key === lastKey) return Promise.resolve(true);
		box.innerHTML = '<div class="ui-skel ui-choice-skel"></div><div class="ui-skel ui-choice-skel"></div>';
		$('hs-sub').textContent = (sex() === 'Femme' ? 'Appartements femmes' : 'Appartements hommes') + ' à ' + tc(city.options[city.selectedIndex].text) + ', libres du ' + fmt(dIn.value) + ' au ' + fmt(dOut.value) + '.';
		var fd = new FormData();
		var token = form.querySelector('input[name="data[_Token][key]"]');
		if (token) fd.append('data[_Token][key]', token.value);
		fd.append('data[Beneficiaire][date_debut]', dIn.value);
		fd.append('data[Beneficiaire][date_fin]', dOut.value);
		fd.append('data[Beneficiaire][sexe]', sex());
		fd.append('data[Beneficiaire][ville_id]', city.value);
		return fetch(URLS.search, { method: 'POST', credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, body: fd })
			.then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
			.then(function (list) {
				found = {}; $('hs-appt').value = '';
				if (!Array.isArray(list) || !list.length) {
					box.innerHTML = '<div class="ui-list-empty">' + icon('building-2') + '<b>Aucun logement libre</b><p>Tous les appartements de cette ville sont complets sur ces dates. Essayez d’autres dates ou une autre ville.</p></div>';
				} else {
					box.innerHTML = list.map(function (it) {
						var a = it.Appartement || {}, v = it.Ville || {};
						found[a.id] = a;
						var cap = parseInt(a.capacite, 10) || 0, occ = parseInt(a.nb_occupants, 10) || 0, free = Math.max(0, cap - occ);
						var imgs = []; try { imgs = (JSON.parse(a.images || '[]') || []).filter(function (x) { return typeof x === 'string'; }); } catch (e) {}
						var media = imgs.length
							? '<span class="ui-choice__media"><img src="' + esc(URLS.media + '?f=' + encodeURIComponent(imgs[0])) + '" alt="" loading="lazy"></span>'
							: '<span class="ui-choice__media ui-choice__media--empty">' + icon('building-2') + '</span>';
						var beds = ''; for (var i = 0; i < Math.min(cap, 10); i++) beds += '<span class="bed' + (i < occ ? ' is-taken' : '') + '">' + icon('bed-double') + '</span>';
						return '<label class="ui-choice"><input type="radio" name="hs_appt" value="' + esc(a.id) + '"><span class="ui-choice__card">' + media +
							'<span class="ui-choice__body"><span class="ui-choice__title">' + esc(a.nom) + '</span>' +
							'<span class="ui-choice__meta">' + icon('map-pin') + esc([a.adresse, (a.adresse || '').toLowerCase().indexOf((v.ville || '').toLowerCase()) > -1 ? '' : tc(v.ville)].filter(Boolean).join(', ')) + '</span>' +
							'<span class="occ__beds">' + beds + '</span>' +
							'<span class="ui-choice__price"><b>' + free + '</b><small>place' + (free > 1 ? 's' : '') + ' libre' + (free > 1 ? 's' : '') + ' sur ' + cap + '</small></span>' +
							'</span></span><span class="ui-choice__check">' + icon('check') + '</span></label>';
					}).join('');
				}
				lastKey = key;
				return true;
			})
			.catch(function () {
				box.innerHTML = '<div class="ui-list-empty">' + icon('circle-alert') + '<b>Recherche impossible</b><p>La liste des logements n’a pas pu être chargée. Réessayez dans un instant.</p></div>';
				return true;
			});
	}

	window.MgrFlowHooks = window.MgrFlowHooks || {};
	window.MgrFlowHooks['housing-form'] = {
		beforeNext: function (step) {
			if (step === 0) {
				var f = dOut.closest('.ui-field');
				if (!nights()) {
					f.dataset.customError = '1';
					f.querySelector('.ui-field__error span').textContent = 'Le départ doit être au moins un jour après l’arrivée.';
					f.classList.add('is-invalid'); dOut.focus(); return false;
				}
				delete f.dataset.customError;
				return search();
			}
			if (step === 1 && !$('hs-appt').value) { box.closest('.ui-field').classList.add('is-invalid'); return false; }
			return true;
		}
	};
	refresh();
})();
</script>
