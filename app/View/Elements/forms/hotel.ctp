<?php
/**
 * Partner hotel form, shared by Hotels/add and Hotels/edit. Posts the same fields as before:
 * hotel, etoile, region, ville_select / ville_autre, adresse, images[], deleted_images (edit),
 * mail (one per line, joined with ";" on submit as before), telephone, nom_responsable, reglement.
 * Vars: $villes_hotel (list), $cancel (url array), $isEdit.
 */
$isEdit = !empty($isEdit);
$f = function ($name, $label, array $o = array()) {
	return $this->element('ui/field', array('name' => $name, 'label' => $label) + $o);
};
$alert = $this->Icon->svg('circle-alert');
$villes = array_map(function ($v) { return mb_convert_case(trim((string)$v), MB_CASE_TITLE, 'UTF-8'); }, $villes_hotel);
asort($villes);
$villeId = (string)$this->Form->value('Hotel.ville_id');
$posted = (string)$this->Form->value('Hotel.ville_select');
$selected = $posted !== '' ? $posted : $villeId;
$autre = (string)$this->Form->value('Hotel.ville_autre');
if ($selected !== '' && $selected !== '__autre__' && !isset($villes[$selected])) {
	$selected = '__autre__';
}
$stars = (int)$this->Form->value('Hotel.etoile');
$photos = array_values(array_filter(array_map('trim', explode(',', (string)$this->Form->value('Hotel.images')))));
$mails = str_replace(';', "\n", (string)$this->Form->value('Hotel.mail'));
?>
<div class="ui-flow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Hotel', array('type' => 'file', 'id' => 'hotel-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>
		<?php if ($isEdit): ?><input type="hidden" name="data[Hotel][deleted_images]" id="ht-deleted" value=""><?php endif; ?>

		<section class="ui-panel" data-step aria-labelledby="ht-s1">
			<div class="ui-panel__head">
				<h2 id="ht-s1">L’hôtel</h2>
				<p>Tel qu’il apparaît dans l’annuaire et lors d’une réservation.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('hotel', 'Nom de l’hôtel', array('icon' => 'hotel', 'required' => true, 'error' => 'Saisissez le nom de l’hôtel.')); ?>
					<div class="ui-field">
						<span class="ui-field__label" id="ht-stars-lbl">Classement</span>
						<div class="ui-stars" role="radiogroup" aria-labelledby="ht-stars-lbl">
							<?php for ($i = 1; $i <= 5; $i++): ?>
								<label title="<?php echo $i; ?> étoile<?php echo $i > 1 ? 's' : ''; ?>"><input type="radio" name="data[Hotel][etoile]" value="<?php echo $i; ?>"<?php echo $stars === $i ? ' checked' : ''; ?>><span aria-hidden="true">★</span><span class="sr-only"><?php echo $i; ?> étoile<?php echo $i > 1 ? 's' : ''; ?></span></label>
							<?php endfor; ?>
						</div>
					</div>
				</div>
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="ht-city">Ville</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('map-pin'); ?>
							<select name="data[Hotel][ville_select]" id="ht-city">
								<option value="">Choisissez la ville</option>
								<?php foreach ($villes as $id => $v): ?><option value="<?php echo h($id); ?>"<?php echo (string)$id === $selected ? ' selected' : ''; ?>><?php echo h($v); ?></option><?php endforeach; ?>
								<option value="__autre__"<?php echo $selected === '__autre__' ? ' selected' : ''; ?>>Autre ville…</option>
							</select>
						</div>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez la ville.</p>
					</div>
					<div class="ui-field" id="ht-other-field" data-required<?php echo $selected === '__autre__' ? '' : ' hidden'; ?>>
						<label for="ht-other">Nom de la ville</label>
						<input type="text" name="data[Hotel][ville_autre]" id="ht-other" value="<?php echo h($autre); ?>" autocomplete="off"<?php echo $selected === '__autre__' ? '' : ' disabled'; ?>>
						<p class="ui-field__help">Elle sera ajoutée à la liste des villes.</p>
						<p class="ui-field__error"><?php echo $alert; ?>Saisissez le nom de la ville.</p>
					</div>
					<?php echo $f('region', 'Région', array('optional' => true)); ?>
				</div>
				<?php echo $f('adresse', 'Adresse', array('optional' => true)); ?>
			</div>

			<div class="ui-panel__head"><h2>Photos</h2><p>La première photo illustre l’hôtel dans l’annuaire et dans les demandes.</p></div>
			<div class="ui-panel__body">
				<?php if ($photos): ?>
					<ul class="photo-grid" id="ht-photos" aria-label="Photos actuelles">
						<?php foreach ($photos as $i => $p): ?>
							<li data-photo="<?php echo h($p); ?>">
								<img src="<?php echo h($this->File->storageUrl('hotels', $p)); ?>" alt="Photo <?php echo $i + 1; ?>" loading="lazy">
								<?php if ($i === 0): ?><span class="photo-grid__cover">Couverture</span><?php endif; ?>
								<button type="button" class="photo-grid__del" data-remove aria-pressed="false" title="Retirer"><?php echo $this->Icon->svg('trash-2'); ?><span class="sr-only">Retirer la photo <?php echo $i + 1; ?></span></button>
								<span class="photo-grid__removed">Sera supprimée<button type="button" data-undo>Annuler</button></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="ui-field">
					<span class="ui-field__label" id="ht-up-lbl"><?php echo $photos ? 'Ajouter des photos' : 'Photos'; ?> <span class="opt">(facultatif)</span></span>
					<div class="ui-upload">
						<span class="ui-upload__ico"><?php echo $this->Icon->svg('upload'); ?></span>
						<span class="ui-upload__txt"><b>Déposez ou choisissez des photos</b><small>JPG ou PNG · 10 Mo max. par photo</small></span>
						<span class="ui-act ui-upload__btn">Parcourir</span>
						<?php echo $this->Form->file('images', array('name' => 'data[Hotel][images][]', 'id' => 'ht-up', 'accept' => '.jpg,.jpeg,.png', 'multiple' => true, 'aria-labelledby' => 'ht-up-lbl')); ?>
					</div>
					<ul class="photo-grid photo-grid--new" id="ht-previews" hidden></ul>
				</div>
			</div>

			<div class="ui-panel__head"><h2>Contact</h2><p>Les adresses reçoivent les demandes de réservation et y répondent.</p></div>
			<div class="ui-panel__body">
				<div class="ui-field" data-required>
					<label for="ht-mail">E-mails de réservation</label>
					<textarea name="data[Hotel][mail]" id="ht-mail" rows="3" placeholder="reservations@hotel.ma" spellcheck="false" autocapitalize="none"><?php echo h($mails); ?></textarea>
					<p class="ui-field__help">Une adresse par ligne. Toutes reçoivent les demandes.</p>
					<p class="ui-field__error"><?php echo $alert; ?><span>Saisissez au moins une adresse e-mail.</span></p>
				</div>
				<div class="ui-grid-2">
					<?php echo $f('telephone', 'Téléphone', array('type' => 'tel', 'icon' => 'phone', 'optional' => true, 'attrs' => array('inputmode' => 'tel'))); ?>
					<?php echo $f('nom_responsable', 'Responsable', array('icon' => 'user', 'optional' => true)); ?>
				</div>
				<?php echo $f('reglement', 'Conditions et règlement', array('type' => 'textarea', 'optional' => true, 'help' => 'Mode de paiement, conditions d’annulation, documents à présenter…', 'attrs' => array('rows' => 4))); ?>
			</div>

			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint"><?php echo $isEdit ? 'Les chambres et les prix se gèrent sur la page de l’hôtel.' : 'Ajoutez ensuite les chambres et leurs prix depuis la page de l’hôtel.'; ?></span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Ajouter l’hôtel'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>
	<aside class="ui-flow__aside" aria-label="Aperçu">
		<article class="hcard hcard--preview" id="ht-card">
			<span class="hcard__media<?php echo $photos ? '' : ' hcard__media--empty'; ?>" data-c="media">
				<?php if ($photos): ?><img src="<?php echo h($this->File->storageUrl('hotels', $photos[0])); ?>" alt=""><?php else: ?><?php echo $this->Icon->svg('hotel'); ?><?php endif; ?>
				<span class="hcard__badges"><span class="hcard__city"><?php echo $this->Icon->svg('map-pin', 'ui-ico--sm'); ?><span data-c="city">Ville</span></span><span class="hcard__stars" data-c="stars"></span></span>
			</span>
			<span class="hcard__body">
				<b class="hcard__name" data-c="name">Nom de l’hôtel</b>
				<span class="hcard__addr" data-c="addr">Adresse</span>
			</span>
		</article>
		<p class="ui-summary__note ap-note"><?php echo $this->Icon->svg('info'); ?> Aperçu de la carte affichée dans l’annuaire des hôtels.</p>
	</aside>
</div>
<script>
(function () {
	var $ = function (id) { return document.getElementById(id); };
	var form = $('hotel-form'), card = $('ht-card'), city = $('ht-city'), other = $('ht-other'), otherField = $('ht-other-field');
	var c = function (k) { return card.querySelector('[data-c="' + k + '"]'); };
	function toggleOther() {
		var on = city.value === '__autre__';
		otherField.hidden = !on;
		other.disabled = !on;
		if (on) { otherField.setAttribute('data-required', ''); } else { otherField.removeAttribute('data-required'); otherField.classList.remove('is-invalid'); }
	}
	function refresh() {
		c('name').textContent = $('f-hotel').value.trim() || 'Nom de l’hôtel';
		c('addr').textContent = $('f-adresse').value.trim() || 'Adresse';
		c('city').textContent = city.value === '__autre__' ? (other.value.trim() || 'Ville') : (city.value ? city.options[city.selectedIndex].text : 'Ville');
		var s = form.querySelector('input[name="data[Hotel][etoile]"]:checked');
		c('stars').textContent = s ? new Array(+s.value + 1).join('★') : '';
		c('stars').hidden = !s;
	}
	city.addEventListener('change', toggleOther);

	// Existing photos (edit): mark for deletion, sent in deleted_images on save
	var deleted = $('ht-deleted'), grid = $('ht-photos');
	if (grid && deleted) {
		var sync = function () {
			deleted.value = Array.from(grid.querySelectorAll('li.is-removed')).map(function (li) { return li.dataset.photo; }).join(',');
		};
		grid.addEventListener('click', function (e) {
			var li = e.target.closest('li');
			if (!li) return;
			if (e.target.closest('[data-remove]')) { li.classList.add('is-removed'); sync(); }
			if (e.target.closest('[data-undo]')) { li.classList.remove('is-removed'); sync(); }
		});
	}

	// New photo previews
	var up = $('ht-up'), previews = $('ht-previews'), urls = [];
	up.addEventListener('change', function () {
		urls.forEach(URL.revokeObjectURL);
		urls = Array.from(up.files || []).filter(function (f) { return /^image\//.test(f.type); }).map(function (f) { return URL.createObjectURL(f); });
		previews.hidden = !urls.length;
		previews.innerHTML = urls.map(function (u) { return '<li><img src="' + u + '" alt=""></li>'; }).join('');
	});

	// E-mails: one per line in the form, ";"-separated in the database (as before)
	// (formdata fires only when the form really submits, so a blocked submit keeps one address per line)
	form.addEventListener('formdata', function (e) {
		e.formData.set('data[Hotel][mail]', $('ht-mail').value.split(/[\r\n;,]+/).map(function (x) { return x.trim(); }).filter(Boolean).join(';'));
	});
	['input', 'change'].forEach(function (ev) { form.addEventListener(ev, refresh); });
	toggleOther();
	refresh();
})();
</script>
