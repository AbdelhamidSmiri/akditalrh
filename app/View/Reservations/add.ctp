<?php
/**
 * Demande d’hôtel: 4-step booking flow (Séjour → Hôtel → Chambre → Documents).
 * Hotels and rooms load from the existing AJAX endpoints (fetch_hotels_with_details, fetch_chambres);
 * field names are unchanged, ReservationsController::add() is untouched.
 */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Réserver un hôtel');
$this->set('pageSubtitle', 'Choisissez vos dates, un hôtel conventionné et votre chambre : la demande part directement à l’hôtel.');
$err = function ($field) {
	return $this->Form->isFieldError($field) ? $this->Form->error($field, null, array('wrap' => 'p', 'class' => 'ui-field__help', 'escape' => true)) : '';
};
$alert = $this->Icon->svg('circle-alert');
$urls = array(
	'hotels' => $this->Html->url(array('controller' => 'reservations', 'action' => 'fetch_hotels_with_details')),
	'rooms' => $this->Html->url(array('controller' => 'reservations', 'action' => 'fetch_chambres')),
	'media' => $this->Html->url(array('controller' => 'media', 'action' => 'serve', 'hotels')),
	'sprite' => $this->Icon->spriteUrl(),
);
?>
<div class="ui-flow">
	<div class="ui-flow__main">
		<ol class="ui-steps" data-steps-for="hotel-form" aria-label="Étapes">
			<li><span>Séjour</span></li>
			<li><span>Hôtel</span></li>
			<li><span>Chambre</span></li>
			<li><span>Documents</span></li>
		</ol>

		<?php echo $this->Form->create('Reservation', array('type' => 'file', 'id' => 'hotel-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<input type="hidden" name="data[Reservation][hotel_id]" id="ho-hotel-id">

		<!-- 1. Séjour -->
		<section class="ui-panel" data-step aria-labelledby="hotel-s1">
			<div class="ui-panel__head">
				<h2 id="hotel-s1">Votre séjour</h2>
				<p>La ville et les dates : nous vous montrons ensuite les hôtels conventionnés disponibles.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="ho-ville">Ville</label>
						<div class="ui-input-ico">
							<?php echo $this->Icon->svg('map-pin'); ?>
							<?php echo $this->Form->select('ville_id', $villes, array('id' => 'ho-ville', 'empty' => 'Choisissez une ville')); ?>
						</div>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez la ville du séjour.</p>
					</div>
					<div class="ui-field" data-required>
						<label for="ho-site">Site Akdital</label>
						<div class="ui-input-ico">
							<?php echo $this->Icon->svg('building-2'); ?>
							<?php echo $this->Form->select('site_id', $sites, array('id' => 'ho-site', 'empty' => 'Choisissez le site')); ?>
						</div>
						<p class="ui-field__help">Le site qui prend en charge votre mission.</p>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez un site.</p>
						<?php echo $err('site_id'); ?>
					</div>
				</div>
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="ho-in">Arrivée</label>
						<?php echo $this->Form->text('checkin', array('type' => 'date', 'id' => 'ho-in', 'min' => date('Y-m-d'))); ?>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez la date d’arrivée.</p>
						<?php echo $err('checkin'); ?>
					</div>
					<div class="ui-field" data-required>
						<label for="ho-out">Départ</label>
						<?php echo $this->Form->text('checkout', array('type' => 'date', 'id' => 'ho-out', 'min' => date('Y-m-d'))); ?>
						<p class="ui-field__error"><?php echo $alert; ?><span>Choisissez la date de départ.</span></p>
						<?php echo $err('checkout'); ?>
					</div>
				</div>
				<p class="ui-alert" id="ho-nights-note" hidden><?php echo $this->Icon->svg('moon'); ?><span></span></p>
			</div>
			<div class="ui-panel__foot">
				<span class="hint">Étape 1 sur 4</span>
				<button type="button" class="ui-btn ui-btn--primary" data-next><?php echo $this->Icon->svg('search'); ?> Voir les hôtels</button>
			</div>
		</section>

		<!-- 2. Hôtel -->
		<section class="ui-panel" data-step aria-labelledby="hotel-s2" hidden>
			<div class="ui-panel__head">
				<h2 id="hotel-s2">Choisissez un hôtel</h2>
				<p id="ho-hotels-sub">Hôtels conventionnés avec Akdital.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-field" data-required>
					<span class="sr-only" id="ho-hotel-lbl">Hôtel</span>
					<div class="ui-choices" id="ho-hotels" role="radiogroup" aria-labelledby="ho-hotel-lbl"></div>
					<p class="ui-field__error"><?php echo $alert; ?>Sélectionnez un hôtel pour continuer.</p>
				</div>
			</div>
			<div class="ui-panel__foot">
				<button type="button" class="ui-btn ui-btn--secondary" data-prev><?php echo $this->Icon->svg('arrow-left'); ?> Retour</button>
				<span class="hint">Étape 2 sur 4</span>
				<button type="button" class="ui-btn ui-btn--primary" data-next>Voir les chambres <?php echo $this->Icon->svg('arrow-right'); ?></button>
			</div>
		</section>

		<!-- 3. Chambre -->
		<section class="ui-panel" data-step aria-labelledby="hotel-s3" hidden>
			<div class="ui-panel__head">
				<h2 id="hotel-s3">Choisissez une chambre</h2>
				<p>Seules les chambres comprises dans le plafond de votre fonction sont proposées.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-field" data-required>
					<span class="sr-only" id="ho-room-lbl">Chambre</span>
					<div class="ui-choices" id="ho-rooms" role="radiogroup" aria-labelledby="ho-room-lbl"></div>
					<input type="hidden" name="data[Reservation][chambre_id]" id="ho-room-id">
					<p class="ui-field__error"><?php echo $alert; ?>Sélectionnez une chambre pour continuer.</p>
				</div>
			</div>
			<div class="ui-panel__foot">
				<button type="button" class="ui-btn ui-btn--secondary" data-prev><?php echo $this->Icon->svg('arrow-left'); ?> Retour</button>
				<span class="hint">Étape 3 sur 4</span>
				<button type="button" class="ui-btn ui-btn--primary" data-next>Continuer <?php echo $this->Icon->svg('arrow-right'); ?></button>
			</div>
		</section>

		<!-- 4. Documents -->
		<section class="ui-panel" data-step aria-labelledby="hotel-s4" hidden>
			<div class="ui-panel__head">
				<h2 id="hotel-s4">Pièces justificatives</h2>
				<p>L’hôtel reçoit la demande avec votre CIN pour valider la réservation.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-field" data-required>
					<label for="ho-odm">Numéro d’ordre de mission</label>
					<div class="ui-input-ico">
						<?php echo $this->Icon->svg('file-text'); ?>
						<?php echo $this->Form->text('num_odm', array('id' => 'ho-odm', 'autocomplete' => 'off', 'placeholder' => 'Ex. ODM-2026-0142', 'autocapitalize' => 'characters')); ?>
					</div>
					<p class="ui-field__error"><?php echo $alert; ?>Saisissez le numéro d’ODM.</p>
					<?php echo $err('num_odm'); ?>
				</div>
				<?php
				$uploads = array(
					'ordre_mission' => array('Ordre de mission signé', 'PDF ou photo, plusieurs fichiers possibles'),
					'cin' => array('Carte d’identité (CIN)', 'Recto et verso, PDF ou photo'),
				);
				foreach ($uploads as $name => $u): ?>
					<div class="ui-field" data-required>
						<span class="ui-field__label" id="ho-<?php echo $name; ?>-lbl"><?php echo h($u[0]); ?></span>
						<div class="ui-upload">
							<span class="ui-upload__ico"><?php echo $this->Icon->svg('upload'); ?></span>
							<span class="ui-upload__txt"><b>Déposez ou choisissez un fichier</b><small><?php echo h($u[1]); ?> · 10 Mo max.</small></span>
							<span class="ui-act ui-upload__btn">Parcourir</span>
							<?php echo $this->Form->file($name, array(
								'name' => 'data[Reservation][' . $name . '][]',
								'accept' => '.jpg,.jpeg,.png,.pdf',
								'multiple' => true,
								'aria-labelledby' => 'ho-' . $name . '-lbl',
							)); ?>
						</div>
						<ul class="ui-files"></ul>
						<p class="ui-field__error"><?php echo $alert; ?>Ajoutez ce document.</p>
					</div>
				<?php endforeach; ?>
				<div class="ui-field" data-required>
					<label for="ho-motif">Motif du séjour</label>
					<?php echo $this->Form->textarea('message', array('id' => 'ho-motif', 'rows' => 4, 'placeholder' => 'Ex. Formation des équipes du bloc opératoire, 3 nuits')); ?>
					<p class="ui-field__error"><?php echo $alert; ?>Expliquez brièvement le motif du séjour.</p>
					<?php echo $err('message'); ?>
				</div>
			</div>
			<div class="ui-panel__foot">
				<button type="button" class="ui-btn ui-btn--secondary" data-prev><?php echo $this->Icon->svg('arrow-left'); ?> Retour</button>
				<span class="hint">Étape 4 sur 4</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> Envoyer à l’hôtel</button>
			</div>
		</section>

		<?php echo $this->Form->end(); ?>
	</div>

	<aside class="ui-flow__aside" aria-label="Récapitulatif">
		<div class="ui-summary">
			<div class="ui-summary__head"><span class="ui-module__count"><?php echo $this->Icon->svg('bed-double'); ?></span> Récapitulatif</div>
			<dl>
				<div><dt>Ville</dt><dd data-sum="ville" class="is-empty">—</dd></div>
				<div><dt>Site</dt><dd data-sum="site" class="is-empty">—</dd></div>
				<div><dt>Dates</dt><dd data-sum="dates" class="is-empty">—</dd></div>
				<div><dt>Hôtel</dt><dd data-sum="hotel" class="is-empty">—</dd></div>
				<div><dt>Chambre</dt><dd data-sum="room" class="is-empty">—</dd></div>
			</dl>
			<div class="ui-summary__total" id="ho-total" hidden><span>Estimation du séjour</span><b>—</b></div>
			<p class="ui-summary__note"><?php echo $this->Icon->svg('info'); ?> L’hôtel valide ou refuse la demande par e-mail ; vous suivez le statut dans « Mes hôtels ».</p>
		</div>
	</aside>
</div>

<script>
(function () {
	var URLS = <?php echo json_encode($urls, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
	var $ = function (id) { return document.getElementById(id); };
	var ville = $('ho-ville'), site = $('ho-site'), dIn = $('ho-in'), dOut = $('ho-out');
	var hotelsBox = $('ho-hotels'), roomsBox = $('ho-rooms');
	var state = { villeLoaded: null, hotelLoaded: null, hotels: {}, rooms: {} };

	var esc = function (s) {
		return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	};
	var plain = function (html) { // admin-entered rich text → safe plain text
		var d = new DOMParser().parseFromString(String(html || ''), 'text/html');
		return (d.body.textContent || '').replace(/\s+/g, ' ').trim();
	};
	var icon = function (name) { return '<svg class="ui-ico" aria-hidden="true"><use href="' + URLS.sprite + '#' + name + '"></use></svg>'; };
	var fmt = function (v) {
		if (!v) return '';
		var d = new Date(v + 'T00:00:00');
		return isNaN(d) ? v : d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' });
	};
	var nights = function () {
		if (!dIn.value || !dOut.value) return 0;
		var n = Math.round((new Date(dOut.value) - new Date(dIn.value)) / 86400000);
		return n > 0 ? n : 0;
	};
	var money = function (n) { return Number(n).toLocaleString('fr-FR') + ' DH'; };
	var set = function (key, val) {
		var el = document.querySelector('[data-sum="' + key + '"]');
		if (!el) return;
		el.textContent = val || '—';
		el.classList.toggle('is-empty', !val);
	};

	var refresh = function () {
		var n = nights();
		set('ville', ville.value ? ville.options[ville.selectedIndex].text : '');
		set('site', site.value ? site.options[site.selectedIndex].text : '');
		set('dates', dIn.value && dOut.value ? fmt(dIn.value) + ' → ' + fmt(dOut.value) + (n ? ' · ' + n + ' nuit' + (n > 1 ? 's' : '') : '') : '');
		var h = state.hotels[$('ho-hotel-id').value];
		set('hotel', h ? h.hotel : '');
		var r = state.rooms[$('ho-room-id').value];
		set('room', r ? r.nom + ' · ' + money(r.prix) + ' / nuit' : '');
		var total = $('ho-total');
		if (r && n) { total.hidden = false; total.querySelector('b').textContent = money(r.prix * n); } else { total.hidden = true; }
		var note = $('ho-nights-note');
		if (n) { note.hidden = false; note.querySelector('span').textContent = n + ' nuit' + (n > 1 ? 's' : '') + ' du ' + fmt(dIn.value) + ' au ' + fmt(dOut.value) + '.'; } else { note.hidden = true; }
	};

	var post = function (url, data) {
		return fetch(url, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'Accept': 'application/json' },
			body: new URLSearchParams(data).toString()
		}).then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); });
	};
	var skeleton = function (box, n) {
		box.innerHTML = '';
		for (var i = 0; i < n; i++) box.insertAdjacentHTML('beforeend', '<div class="ui-skel ui-choice-skel" aria-hidden="true"></div>');
	};
	var emptyMsg = function (box, title, text) {
		box.innerHTML = '<div class="ui-list-empty">' + icon('inbox') + '<b>' + esc(title) + '</b><p>' + esc(text) + '</p></div>';
	};

	function loadHotels() {
		if (state.villeLoaded === ville.value) return Promise.resolve(true);
		skeleton(hotelsBox, 3);
		$('ho-hotels-sub').textContent = 'Hôtels conventionnés à ' + ville.options[ville.selectedIndex].text + '.';
		return post(URLS.hotels, { ville_id: ville.value }).then(function (res) {
			state.hotels = {};
			$('ho-hotel-id').value = '';
			$('ho-room-id').value = '';
			state.hotelLoaded = null;
			if (!res.success || !res.hotels.length) {
				emptyMsg(hotelsBox, 'Aucun hôtel conventionné', 'Aucun hôtel n’est encore référencé dans cette ville. Choisissez une autre ville ou contactez les moyens généraux.');
			} else {
				hotelsBox.innerHTML = res.hotels.map(function (h) {
					state.hotels[h.id] = h;
					var stars = parseInt(h.etoile, 10) || 0;
					var cover = String(h.images || '').split(',')[0].trim();
					var media = cover
						? '<div class="ui-choice__media"><img src="' + esc(URLS.media + '?f=' + encodeURIComponent(cover)) + '" alt="" loading="lazy"></div>'
						: '<div class="ui-choice__media ui-choice__media--empty">' + icon('hotel') + '</div>';
					var rules = plain(h.reglement);
					return '<label class="ui-choice"><input type="radio" name="ho_hotel" value="' + esc(h.id) + '">' +
						'<span class="ui-choice__card">' + media +
						'<span class="ui-choice__body"><span class="ui-choice__title">' + esc(h.hotel) + '</span>' +
						'<span class="ui-choice__meta">' + (stars ? '<span class="ui-stars" aria-label="' + stars + ' étoiles">' + '★'.repeat(stars) + '</span>' : '') +
						'<span>' + icon('map-pin') + esc(h.ville) + '</span></span>' +
						(h.adresse && h.adresse.trim() ? '<span class="ui-choice__note">' + esc(h.adresse) + '</span>' : '') +
						(rules ? '<span class="ui-choice__note">' + esc(rules) + '</span>' : '') +
						'</span></span><span class="ui-choice__check">' + icon('check') + '</span></label>';
				}).join('');
			}
			state.villeLoaded = ville.value;
			return true;
		}).catch(function () {
			emptyMsg(hotelsBox, 'Chargement impossible', 'La liste des hôtels n’a pas pu être chargée. Vérifiez votre connexion puis réessayez.');
			return true;
		});
	}

	function loadRooms() {
		var hotelId = $('ho-hotel-id').value;
		if (state.hotelLoaded === hotelId) return Promise.resolve(true);
		skeleton(roomsBox, 2);
		return post(URLS.rooms, { hotel_id: hotelId }).then(function (res) {
			state.rooms = {};
			$('ho-room-id').value = '';
			var n = nights();
			if (!res.success || !res.chambres.length) {
				emptyMsg(roomsBox, 'Aucune chambre disponible', 'Aucune chambre de cet hôtel n’entre dans le plafond de votre fonction aux dates d’aujourd’hui. Choisissez un autre hôtel.');
			} else {
				roomsBox.innerHTML = res.chambres.map(function (c) {
					state.rooms[c.id] = c;
					return '<label class="ui-choice"><input type="radio" name="ho_room" value="' + esc(c.id) + '">' +
						'<span class="ui-choice__card"><span class="ui-choice__body">' +
						'<span class="ui-choice__title">' + esc(c.nom) + '</span>' +
						'<span class="ui-choice__meta"><span class="ui-tag ui-tag--line">' + esc(c.type || 'Standard') + '</span>' +
						(c.capacite && c.capacite !== 'N/A' ? '<span>' + icon('users') + esc(c.capacite) + ' pers.</span>' : '') + '</span>' +
						'<span class="ui-choice__price"><b>' + esc(money(c.prix)) + '</b><small>/ nuit</small></span>' +
						(n ? '<span class="ui-choice__total">' + esc(money(c.prix * n)) + ' pour ' + n + ' nuit' + (n > 1 ? 's' : '') + '</span>' : '') +
						'</span></span><span class="ui-choice__check">' + icon('check') + '</span></label>';
				}).join('');
			}
			state.hotelLoaded = hotelId;
			return true;
		}).catch(function () {
			emptyMsg(roomsBox, 'Chargement impossible', 'Les chambres n’ont pas pu être chargées. Vérifiez votre connexion puis réessayez.');
			return true;
		});
	}

	// Choice selection → hidden fields the controller reads
	hotelsBox.addEventListener('change', function (e) {
		if (e.target.name === 'ho_hotel') { $('ho-hotel-id').value = e.target.value; refresh(); }
	});
	roomsBox.addEventListener('change', function (e) {
		if (e.target.name === 'ho_room') { $('ho-room-id').value = e.target.value; refresh(); }
	});
	dIn.addEventListener('change', function () {
		dOut.min = dIn.value || dOut.min;
		if (dOut.value && dOut.value <= dIn.value) dOut.value = '';
		refresh();
	});
	['change', 'input'].forEach(function (ev) { document.getElementById('hotel-form').addEventListener(ev, refresh); });

	window.MgrFlowHooks = window.MgrFlowHooks || {};
	window.MgrFlowHooks['hotel-form'] = {
		beforeNext: function (step) {
			if (step === 0) {
				var field = dOut.closest('.ui-field');
				if (!nights()) {
					field.dataset.customError = '1';
					field.querySelector('.ui-field__error span').textContent = 'Le départ doit être au moins un jour après l’arrivée.';
					field.classList.add('is-invalid');
					dOut.focus();
					return false;
				}
				delete field.dataset.customError;
				field.querySelector('.ui-field__error span').textContent = 'Choisissez la date de départ.';
				return loadHotels();
			}
			if (step === 1) {
				var hf = hotelsBox.closest('.ui-field');
				if (!$('ho-hotel-id').value) { hf.classList.add('is-invalid'); return false; }
				hf.classList.remove('is-invalid');
				return loadRooms();
			}
			if (step === 2) {
				var rf = roomsBox.closest('.ui-field');
				if (!$('ho-room-id').value) { rf.classList.add('is-invalid'); return false; }
				rf.classList.remove('is-invalid');
			}
			return true;
		}
	};
	refresh();
})();
</script>
