<?php
/**
 * Hôtel conventionné (Admin). Data: HotelsController::view() ($hotel with Ville, Chambre[] each with Hotelprice[]).
 * Rooms and their price periods are managed in three sheets that post exactly what the old modals posted:
 *   - new room        -> hotels/view/{id}       data[Chambre][hotel_id|nom|type|images] + data[Chambre][prices][i][date_debut|date_fin|prix]
 *   - room prices     -> hotelprices/edit/{id}  data[Chambre][delete_ids] + data[Chambre][prices][i][id|chambre_id|date_debut|date_fin|prix]
 *   - room details    -> chambres/edit/{id}     data[Chambre][id|nom|type|images]
 * Room photos are a single file (Chambre.images holds one name; the old multi-file input was never stored).
 * No flatpickr / Bootstrap modal / CDN: native date inputs and the app's <dialog> sheets.
 */
$x = $hotel['Hotel'];
$hid = $x['id'];
$city = mb_convert_case(trim((string)($hotel['Ville']['ville'] ?? '')), MB_CASE_TITLE, 'UTF-8');
$stars = max(0, min(5, (int)$x['etoile']));
$photos = array_values(array_filter(array_map('trim', explode(',', (string)$x['images']))));
$emails = array_values(array_filter(array_map('trim', explode(';', (string)$x['mail']))));
$rooms = (array)($hotel['Chambre'] ?? array());
$today = date('Y-m-d');
$alert = $this->Icon->svg('circle-alert');

$this->assign('title', $x['hotel']);
$this->set('pageSubtitle', trim(implode(' · ', array_filter(array($city, $stars ? $stars . ' étoile' . ($stars > 1 ? 's' : '') : '', count($rooms) . ' chambre' . (count($rooms) > 1 ? 's' : ''))))));
$this->assign('pageActions',
	'<button type="button" class="ui-btn ui-btn--primary" data-sheet-open="sheet-room-new">' . $this->Icon->svg('plus') . ' Nouvelle chambre</button>'
	. $this->Html->link($this->Icon->svg('pencil') . ' Modifier l’hôtel', array('action' => 'edit', $hid), array('class' => 'ui-btn ui-btn--secondary', 'escape' => false))
);

// price periods: sorted, with the current one and the next one
$periods = function ($room) use ($today) {
	$p = (array)($room['Hotelprice'] ?? array());
	usort($p, function ($a, $b) { return strcmp((string)$a['date_debut'], (string)$b['date_debut']); });
	$cur = null;
	$next = null;
	foreach ($p as $r) {
		if ($r['date_debut'] <= $today && $r['date_fin'] >= $today && $cur === null) {
			$cur = $r;
		} elseif ($r['date_debut'] > $today && $next === null) {
			$next = $r;
		}
	}
	return array($p, $cur, $next);
};
$price = function ($v) { return is_numeric(str_replace(array(' ', ','), array('', '.'), (string)$v)) ? $this->Fleet->money(str_replace(array(' ', ','), array('', '.'), (string)$v)) : h($v); };
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux hôtels', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>

<div class="ui-detail">
	<div class="ui-detail__main">
		<article class="stayhero" aria-label="Hôtel">
			<div class="stayhero__media<?php echo $photos ? '' : ' stayhero__media--empty'; ?>">
				<?php if ($photos): ?>
					<a href="<?php echo h($this->File->storageUrl('hotels', $photos[0])); ?>" data-viewer data-title="<?php echo h($x['hotel']); ?>"><img src="<?php echo h($this->File->storageUrl('hotels', $photos[0])); ?>" alt="" decoding="async"></a>
				<?php else: ?>
					<?php echo $this->Icon->svg('hotel'); ?>
				<?php endif; ?>
				<div class="stayhero__badges">
					<?php if ($stars): ?><span class="ui-tag ui-tag--ink stars-tag" aria-label="<?php echo $stars; ?> étoiles"><?php echo str_repeat('★', $stars); ?></span><?php endif; ?>
				</div>
				<div class="stayhero__title">
					<h2><?php echo h($x['hotel']); ?></h2>
					<p><?php if ($city !== ''): ?><span><?php echo h($city); ?></span><?php endif; ?><?php if (!empty($x['adresse'])): ?><span>· <?php echo h($x['adresse']); ?></span><?php endif; ?></p>
				</div>
			</div>
			<?php if (count($photos) > 1): ?>
				<div class="appt-thumbs">
					<?php foreach (array_slice($photos, 1, 6) as $i => $p): ?>
						<a href="<?php echo h($this->File->storageUrl('hotels', $p)); ?>" data-viewer data-title="<?php echo h($x['hotel'] . ' · photo ' . ($i + 2)); ?>"><img src="<?php echo h($this->File->storageUrl('hotels', $p)); ?>" alt="" loading="lazy"></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</article>

		<section class="ui-module" aria-labelledby="m-rooms">
			<div class="ui-module__head">
				<h2 class="ui-module__tab" id="m-rooms"><span class="ui-module__count<?php echo $rooms ? '' : ' ui-module__count--quiet'; ?>"><?php echo count($rooms); ?></span>Chambres et tarifs</h2>
				<button type="button" class="ui-module__more" data-sheet-open="sheet-room-new">Ajouter <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm'); ?></button>
			</div>
			<?php if (!$rooms): ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('bed-double', 'ui-ico--sm'); ?> Aucune chambre : ajoutez-en une pour que l’hôtel soit proposé dans les demandes.</p>
			<?php else: ?>
				<ul class="rooms">
					<?php foreach ($rooms as $room): list($list, $cur, $next) = $periods($room);
						$img = trim((string)$room['images']);
						$json = array_map(function ($r) { return array('id' => $r['id'], 'date_debut' => $r['date_debut'], 'date_fin' => $r['date_fin'], 'prix' => $r['prix']); }, $list);
					?>
						<li class="room">
							<div class="room__head">
								<span class="room__img<?php echo $img === '' ? ' room__img--empty' : ''; ?>">
									<?php if ($img !== ''): ?><img src="<?php echo h($this->File->storageUrl('chambres', $img)); ?>" alt="" loading="lazy"><?php else: ?><?php echo $this->Icon->svg('bed-double'); ?><?php endif; ?>
								</span>
								<div class="room__main">
									<b><?php echo h($room['nom']); ?></b>
									<?php if (!empty($room['type'])): ?><span class="ui-tag ui-tag--line"><?php echo h($room['type']); ?></span><?php endif; ?>
								</div>
								<div class="room__now">
									<?php if ($cur): ?>
										<b><?php echo $price($cur['prix']); ?></b><small>par nuit aujourd’hui</small>
									<?php elseif ($next): ?>
										<b class="muted"><?php echo $price($next['prix']); ?></b><small>à partir du <?php echo $this->Ui->date($next['date_debut']); ?></small>
									<?php else: ?>
										<span class="ui-tag ui-tag--danger">Aucun tarif en cours</span>
									<?php endif; ?>
								</div>
								<div class="room__actions">
									<button type="button" class="ui-btn ui-btn--secondary ui-btn--sm" data-sheet-open="sheet-prices" data-room="<?php echo (int)$room['id']; ?>" data-room-name="<?php echo h($room['nom']); ?>" data-prices="<?php echo h(json_encode($json)); ?>"><?php echo $this->Icon->svg('calendar-days'); ?> Tarifs</button>
									<button type="button" class="ui-act" data-sheet-open="sheet-room-edit" data-room="<?php echo (int)$room['id']; ?>" data-room-name="<?php echo h($room['nom']); ?>" data-room-type="<?php echo h($room['type']); ?>" title="Modifier la chambre"><?php echo $this->Icon->svg('pencil'); ?><span class="sr-only">Modifier la chambre <?php echo h($room['nom']); ?></span></button>
								</div>
							</div>
							<?php if ($list): ?>
								<ol class="periods">
									<?php foreach ($list as $r):
										$state = $r['date_fin'] < $today ? 'past' : ($r['date_debut'] > $today ? 'future' : 'now');
									?>
										<li class="period period--<?php echo $state; ?>">
											<span class="period__dates"><?php echo $this->Ui->dateRange($r['date_debut'], $r['date_fin']) ?: (h($r['date_debut']) . ' → ' . h($r['date_fin'])); ?></span>
											<span class="period__price"><?php echo $price($r['prix']); ?></span>
											<?php if ($state === 'now'): ?><span class="ui-tag ui-tag--ok">En cours</span><?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ol>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</section>
	</div>

	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-contact">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-contact"><span class="ui-module__count"><?php echo $this->Icon->svg('mail'); ?></span>Contact</h2></div>
			<dl class="ui-dl">
				<div><dt>E-mails</dt><dd><?php if ($emails): foreach ($emails as $m): ?><a class="dl-line" href="mailto:<?php echo h($m); ?>"><?php echo h($m); ?></a><?php endforeach; else: ?>—<?php endif; ?></dd></div>
				<div><dt>Téléphone</dt><dd><?php echo $x['telephone'] ? '<a href="tel:' . h(preg_replace('/[^0-9+]/', '', $x['telephone'])) . '">' . h($x['telephone']) . '</a>' : '—'; ?></dd></div>
				<div><dt>Responsable</dt><dd><?php echo h($x['nom_responsable'] ?: '—'); ?></dd></div>
				<?php if (!empty($x['region'])): ?><div><dt>Région</dt><dd><?php echo h($x['region']); ?></dd></div><?php endif; ?>
				<div><dt>Ajouté le</dt><dd><?php echo $this->Ui->date($x['created'], true) ?: '—'; ?></dd></div>
			</dl>
		</section>
		<?php if (trim((string)$x['reglement']) !== ''): ?>
			<section class="ui-module" aria-labelledby="m-rules">
				<div class="ui-module__head"><h2 class="ui-module__tab" id="m-rules"><span class="ui-module__count"><?php echo $this->Icon->svg('file-text'); ?></span>Conditions</h2></div>
				<p class="rules-text"><?php echo nl2br(h($x['reglement'])); ?></p>
			</section>
		<?php endif; ?>
	</aside>
</div>

<?php /* ---------- Sheet: new room (posts to this page, as before) ---------- */ ?>
<dialog class="ui-sheet ui-sheet--dialog" id="sheet-room-new" aria-labelledby="sheet-room-new-title">
	<div class="ui-sheet__panel">
		<div class="ui-sheet__grab" aria-hidden="true"></div>
		<div class="ui-sheet__head">
			<h2 id="sheet-room-new-title">Nouvelle chambre</h2>
			<button type="button" class="ui-btn ui-btn--ghost ui-btn--icon" data-sheet-close aria-label="Fermer"><?php echo $this->Icon->svg('x'); ?></button>
		</div>
		<?php echo $this->Form->create('Chambre', array('type' => 'file', 'url' => array('controller' => 'hotels', 'action' => 'view', $hid), 'id' => 'room-new-form', 'class' => 'sheet-form', 'novalidate' => true)); ?>
			<input type="hidden" name="data[Chambre][hotel_id]" value="<?php echo (int)$hid; ?>">
			<div class="ui-grid-2">
				<div class="ui-field" data-required><label for="rn-name">Nom ou n° de la chambre</label><input type="text" id="rn-name" name="data[Chambre][nom]" autocomplete="off" placeholder="Chambre supérieure single"><p class="ui-field__error"><?php echo $alert; ?>Saisissez le nom de la chambre.</p></div>
				<div class="ui-field" data-required><label for="rn-type">Catégorie</label><input type="text" id="rn-type" name="data[Chambre][type]" autocomplete="off" list="room-types" placeholder="Cadre / directeur"><p class="ui-field__error"><?php echo $alert; ?>Saisissez la catégorie.</p></div>
			</div>
			<div class="ui-field"><span class="ui-field__label" id="rn-img-lbl">Photo <span class="opt">(facultatif)</span></span>
				<div class="ui-upload"><span class="ui-upload__ico"><?php echo $this->Icon->svg('upload'); ?></span><span class="ui-upload__txt"><b>Déposez ou choisissez une photo</b><small>JPG ou PNG · 10 Mo max.</small></span><span class="ui-act ui-upload__btn">Parcourir</span>
					<input type="file" name="data[Chambre][images]" accept=".jpg,.jpeg,.png" aria-labelledby="rn-img-lbl"></div>
				<ul class="ui-files"></ul>
			</div>
			<div class="price-rows" data-prices-for="new">
				<div class="price-rows__head"><span class="ui-field__label">Tarifs par nuit</span><button type="button" class="ui-btn ui-btn--ghost ui-btn--sm" data-add-price><?php echo $this->Icon->svg('plus'); ?> Ajouter une période</button></div>
				<ol class="price-rows__list"></ol>
				<p class="price-rows__error" hidden><?php echo $alert; ?><span></span></p>
			</div>
			<div class="sheet-form__foot">
				<button type="button" class="ui-btn ui-btn--ghost" data-sheet-close>Annuler</button>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> Ajouter la chambre</button>
			</div>
		<?php echo $this->Form->end(); ?>
	</div>
</dialog>

<?php /* ---------- Sheet: room prices (hotelprices/edit/{hotel}) ---------- */ ?>
<dialog class="ui-sheet ui-sheet--dialog" id="sheet-prices" aria-labelledby="sheet-prices-title">
	<div class="ui-sheet__panel">
		<div class="ui-sheet__grab" aria-hidden="true"></div>
		<div class="ui-sheet__head">
			<h2 id="sheet-prices-title">Tarifs <small data-room-label></small></h2>
			<button type="button" class="ui-btn ui-btn--ghost ui-btn--icon" data-sheet-close aria-label="Fermer"><?php echo $this->Icon->svg('x'); ?></button>
		</div>
		<?php echo $this->Form->create('Hotelprice', array('url' => array('controller' => 'hotelprices', 'action' => 'edit', $hid), 'id' => 'prices-form', 'class' => 'sheet-form', 'novalidate' => true)); ?>
			<input type="hidden" name="data[Chambre][delete_ids]" value="" data-delete-ids>
			<div class="price-rows" data-prices-for="edit">
				<div class="price-rows__head"><span class="ui-field__label">Périodes et prix par nuit</span><button type="button" class="ui-btn ui-btn--ghost ui-btn--sm" data-add-price><?php echo $this->Icon->svg('plus'); ?> Ajouter une période</button></div>
				<ol class="price-rows__list"></ol>
				<p class="price-rows__error" hidden><?php echo $alert; ?><span></span></p>
			</div>
			<p class="ui-field__help">Une période supprimée ici est effacée à l’enregistrement.</p>
			<div class="sheet-form__foot">
				<button type="button" class="ui-btn ui-btn--ghost" data-sheet-close>Annuler</button>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> Enregistrer les tarifs</button>
			</div>
		<?php echo $this->Form->end(); ?>
	</div>
</dialog>

<?php /* ---------- Sheet: room details (chambres/edit/{hotel}) ---------- */ ?>
<dialog class="ui-sheet ui-sheet--dialog" id="sheet-room-edit" aria-labelledby="sheet-room-edit-title">
	<div class="ui-sheet__panel">
		<div class="ui-sheet__grab" aria-hidden="true"></div>
		<div class="ui-sheet__head">
			<h2 id="sheet-room-edit-title">Modifier la chambre</h2>
			<button type="button" class="ui-btn ui-btn--ghost ui-btn--icon" data-sheet-close aria-label="Fermer"><?php echo $this->Icon->svg('x'); ?></button>
		</div>
		<?php echo $this->Form->create('Chambre', array('type' => 'file', 'url' => array('controller' => 'chambres', 'action' => 'edit', $hid), 'id' => 'room-edit-form', 'class' => 'sheet-form', 'novalidate' => true)); ?>
			<input type="hidden" name="data[Chambre][id]" id="re-id" value="">
			<div class="ui-grid-2">
				<div class="ui-field" data-required><label for="re-name">Nom ou n° de la chambre</label><input type="text" id="re-name" name="data[Chambre][nom]" autocomplete="off"><p class="ui-field__error"><?php echo $alert; ?>Saisissez le nom de la chambre.</p></div>
				<div class="ui-field" data-required><label for="re-type">Catégorie</label><input type="text" id="re-type" name="data[Chambre][type]" autocomplete="off" list="room-types"><p class="ui-field__error"><?php echo $alert; ?>Saisissez la catégorie.</p></div>
			</div>
			<div class="ui-field"><span class="ui-field__label" id="re-img-lbl">Nouvelle photo <span class="opt">(facultatif, remplace l’actuelle)</span></span>
				<div class="ui-upload"><span class="ui-upload__ico"><?php echo $this->Icon->svg('upload'); ?></span><span class="ui-upload__txt"><b>Déposez ou choisissez une photo</b><small>JPG ou PNG · 10 Mo max.</small></span><span class="ui-act ui-upload__btn">Parcourir</span>
					<input type="file" name="data[Chambre][images]" accept=".jpg,.jpeg,.png" aria-labelledby="re-img-lbl"></div>
				<ul class="ui-files"></ul>
			</div>
			<div class="sheet-form__foot">
				<button type="button" class="ui-btn ui-btn--ghost" data-sheet-close>Annuler</button>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> Enregistrer</button>
			</div>
		<?php echo $this->Form->end(); ?>
	</div>
</dialog>
<datalist id="room-types"><?php foreach (array_unique(array_filter(array_map(function ($r) { return trim((string)$r['type']); }, $rooms))) as $t): ?><option value="<?php echo h($t); ?>"><?php endforeach; ?></datalist>

<template id="price-row-tpl">
	<li class="price-row">
		<input type="hidden" data-k="id">
		<input type="hidden" data-k="chambre_id">
		<label class="price-row__f"><span>Du</span><input type="date" data-k="date_debut" required></label>
		<label class="price-row__f"><span>Au</span><input type="date" data-k="date_fin" required></label>
		<label class="price-row__f price-row__f--price"><span>Prix / nuit</span><span class="ui-input-unit"><input type="number" data-k="prix" min="0" step="1" inputmode="numeric" required><span>MAD</span></span></label>
		<button type="button" class="ui-act ui-act--danger" data-remove-price title="Retirer cette période"><?php echo $this->Icon->svg('trash-2'); ?><span class="sr-only">Retirer cette période</span></button>
	</li>
</template>

<script>
(function () {
	var tpl = document.getElementById('price-row-tpl');

	// One price-rows block = a list of rows named data[Chambre][prices][i][...]
	function rows(block) { return block.querySelector('.price-rows__list'); }
	function renumber(block) {
		var list = rows(block).children;
		Array.prototype.forEach.call(list, function (li, i) {
			li.querySelectorAll('[data-k]').forEach(function (inp) { inp.name = 'data[Chambre][prices][' + i + '][' + inp.dataset.k + ']'; });
		});
		block.querySelectorAll('[data-remove-price]').forEach(function (b) { b.hidden = list.length < 2 && block.dataset.pricesFor === 'new'; });
	}
	function addRow(block, v) {
		v = v || {};
		var li = tpl.content.firstElementChild.cloneNode(true);
		['id', 'chambre_id', 'date_debut', 'date_fin', 'prix'].forEach(function (k) {
			var inp = li.querySelector('[data-k="' + k + '"]');
			inp.value = v[k] != null ? String(v[k]).replace(/\s/g, '') : '';
		});
		if (!v.id) li.querySelector('[data-k="id"]').remove();
		if (block.dataset.pricesFor === 'new') li.querySelector('[data-k="chambre_id"]').remove();
		else li.querySelector('[data-k="chambre_id"]').value = block.dataset.room || '';
		rows(block).appendChild(li);
		renumber(block);
		return li;
	}
	function validate(block, needOne) {
		var err = block.querySelector('.price-rows__error'), msg = '';
		var list = Array.prototype.slice.call(rows(block).children);
		list.forEach(function (li) { li.classList.remove('is-invalid'); });
		for (var i = 0; i < list.length; i++) {
			var g = function (k) { return list[i].querySelector('[data-k="' + k + '"]').value; };
			if (!g('date_debut') || !g('date_fin') || g('prix') === '') { msg = 'Complétez les dates et le prix de chaque période.'; list[i].classList.add('is-invalid'); break; }
			if (g('date_fin') < g('date_debut')) { msg = 'La fin d’une période doit être après son début.'; list[i].classList.add('is-invalid'); break; }
		}
		if (!msg && needOne && !list.length) msg = 'Ajoutez au moins une période.';
		err.hidden = !msg;
		err.querySelector('span').textContent = msg;
		return !msg;
	}
	function required(form) {
		var first = null;
		form.querySelectorAll('.ui-field[data-required]').forEach(function (f) {
			var inp = f.querySelector('input, select, textarea');
			var ok = inp && inp.value.trim() !== '';
			f.classList.toggle('is-invalid', !ok);
			if (!ok && !first) first = inp;
		});
		if (first) first.focus();
		return !first;
	}
	document.querySelectorAll('.price-rows').forEach(function (block) {
		block.addEventListener('click', function (e) {
			if (e.target.closest('[data-add-price]')) { addRow(block).querySelector('input[type="date"]').focus(); }
			var rm = e.target.closest('[data-remove-price]');
			if (rm) {
				var li = rm.closest('li'), idInp = li.querySelector('[data-k="id"]');
				var del = block.closest('form').querySelector('[data-delete-ids]');
				if (idInp && idInp.value && del) del.value = del.value ? del.value + ',' + idInp.value : idInp.value;
				li.remove();
				renumber(block);
			}
		});
	});

	// New room: fresh form each time it opens
	var newForm = document.getElementById('room-new-form'), newBlock = newForm.querySelector('.price-rows');
	document.querySelectorAll('[data-sheet-open="sheet-room-new"]').forEach(function (b) {
		b.addEventListener('click', function () {
			newForm.reset();
			newForm.querySelectorAll('.is-invalid').forEach(function (f) { f.classList.remove('is-invalid'); });
			rows(newBlock).innerHTML = '';
			addRow(newBlock);
			newBlock.querySelector('.price-rows__error').hidden = true;
		});
	});
	newForm.addEventListener('submit', function (e) {
		if (!required(newForm) || !validate(newBlock, true)) e.preventDefault();
	});

	// Prices: load the room's periods into the sheet
	var pForm = document.getElementById('prices-form'), pBlock = pForm.querySelector('.price-rows');
	document.querySelectorAll('[data-sheet-open="sheet-prices"]').forEach(function (b) {
		b.addEventListener('click', function () {
			var list = [];
			try { list = JSON.parse(b.dataset.prices || '[]'); } catch (err) { list = []; }
			pBlock.dataset.room = b.dataset.room;
			pForm.querySelector('[data-delete-ids]').value = '';
			pForm.closest('.ui-sheet__panel').querySelector('[data-room-label]').textContent = '· ' + b.dataset.roomName;
			rows(pBlock).innerHTML = '';
			list.forEach(function (p) { addRow(pBlock, p); });
			if (!list.length) addRow(pBlock);
			pBlock.querySelector('.price-rows__error').hidden = true;
		});
	});
	pForm.addEventListener('submit', function (e) { if (!validate(pBlock, false)) e.preventDefault(); });

	// Room details
	var eForm = document.getElementById('room-edit-form');
	document.querySelectorAll('[data-sheet-open="sheet-room-edit"]').forEach(function (b) {
		b.addEventListener('click', function () {
			eForm.reset();
			eForm.querySelectorAll('.is-invalid').forEach(function (f) { f.classList.remove('is-invalid'); });
			document.getElementById('re-id').value = b.dataset.room;
			document.getElementById('re-name').value = b.dataset.roomName || '';
			document.getElementById('re-type').value = b.dataset.roomType || '';
			document.getElementById('sheet-room-edit-title').textContent = 'Modifier · ' + (b.dataset.roomName || 'chambre');
		});
	});
	eForm.addEventListener('submit', function (e) { if (!required(eForm)) e.preventDefault(); });
})();
</script>
