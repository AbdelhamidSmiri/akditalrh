<?php
/**
 * Apartment form, shared by Appartements/add and Appartements/edit. Posts the same fields as before
 * (nom, sexe, capacite, ville_id, adresse, images[]) to the controller actions.
 * Vars: $villes (list), $cancel (url array), $isEdit.
 *
 * Photo delete buttons are postLinks rendered into the 'postLink' block and printed after the main
 * form closes (a form inside a form is invalid HTML and would submit the wrong one).
 */
$isEdit = !empty($isEdit);
$f = function ($name, $label, array $o = array()) {
	return $this->element('ui/field', array('name' => $name, 'label' => $label) + $o);
};
$alert = $this->Icon->svg('circle-alert');
$id = $this->Form->value('Appartement.id');
$sex = (string)$this->Form->value('Appartement.sexe');
$capa = (int)$this->Form->value('Appartement.capacite');
$villes = array_map(function ($v) { return mb_convert_case(trim((string)$v), MB_CASE_TITLE, 'UTF-8'); }, $villes);
$photos = json_decode((string)$this->Form->value('Appartement.images'), true);
$photos = is_array($photos) ? array_values(array_filter($photos, 'is_string')) : array();
?>
<div class="ui-flow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Appartement', array('type' => 'file', 'id' => 'appt-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>

		<section class="ui-panel" data-step aria-labelledby="ap-s1">
			<div class="ui-panel__head">
				<h2 id="ap-s1">Le logement</h2>
				<p>Le nom, l’adresse et le nombre de lits disponibles pour les collaborateurs.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('nom', 'Nom de l’appartement', array('icon' => 'building-2', 'required' => true, 'error' => 'Saisissez le nom de l’appartement.', 'attrs' => array('placeholder' => 'Résidence Anfa, appt 12'))); ?>
					<?php echo $f('ville_id', 'Ville', array('type' => 'select', 'icon' => 'map-pin', 'options' => $villes, 'empty' => 'Choisissez la ville', 'required' => true, 'error' => 'Choisissez la ville.')); ?>
				</div>
				<?php echo $f('adresse', 'Adresse', array('required' => true, 'error' => 'Saisissez l’adresse.', 'attrs' => array('placeholder' => 'Rue, quartier'))); ?>
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<span class="ui-field__label" id="ap-sex-lbl">Réservé aux</span>
						<div class="ui-seg ui-seg--big" role="radiogroup" aria-labelledby="ap-sex-lbl">
							<label><input type="radio" name="data[Appartement][sexe]" value="Homme"<?php echo $sex === 'Homme' ? ' checked' : ''; ?>><span><?php echo $this->Icon->svg('user'); ?> Hommes</span></label>
							<label><input type="radio" name="data[Appartement][sexe]" value="Femme"<?php echo $sex === 'Femme' ? ' checked' : ''; ?>><span><?php echo $this->Icon->svg('user'); ?> Femmes</span></label>
						</div>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez si le logement est pour des hommes ou des femmes.</p>
					</div>
					<div class="ui-field" data-required>
						<label for="f-capacite">Capacité</label>
						<div class="ui-stepper">
							<button type="button" data-step-by="-1" aria-label="Une place de moins"><?php echo $this->Icon->svg('minus'); ?></button>
							<?php echo $this->Form->text('capacite', array('type' => 'number', 'id' => 'f-capacite', 'min' => 1, 'max' => 30, 'step' => 1, 'inputmode' => 'numeric', 'value' => $capa > 0 ? $capa : '')); ?>
							<button type="button" data-step-by="1" aria-label="Une place de plus"><?php echo $this->Icon->svg('plus'); ?></button>
						</div>
						<p class="ui-field__help">Nombre de lits, donc de collaborateurs logés en même temps.</p>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez le nombre de places.</p>
					</div>
				</div>
			</div>

			<div class="ui-panel__head"><h2>Photos</h2><p>La première photo sert de couverture dans la liste et lors de l’affectation.</p></div>
			<div class="ui-panel__body">
				<?php if ($photos): ?>
					<ul class="photo-grid" aria-label="Photos actuelles">
						<?php foreach ($photos as $i => $p): ?>
							<li>
								<a href="<?php echo h($this->File->storageUrl('appartements', $p)); ?>" data-viewer data-title="Photo <?php echo $i + 1; ?>"><img src="<?php echo h($this->File->storageUrl('appartements', $p)); ?>" alt="Photo <?php echo $i + 1; ?>" loading="lazy"></a>
								<?php if ($i === 0): ?><span class="photo-grid__cover">Couverture</span><?php endif; ?>
								<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer la photo ' . ($i + 1) . '</span>', array('action' => 'deleteImage', $id, $i),
									array('class' => 'photo-grid__del', 'escape' => false, 'title' => 'Supprimer', 'inline' => false, 'confirm' => 'Supprimer cette photo ? Elle sera effacée définitivement.')); ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="ui-field"<?php echo $isEdit ? '' : ' data-required'; ?>>
					<span class="ui-field__label" id="ap-photos-lbl"><?php echo $photos ? 'Ajouter des photos' : 'Photos'; ?><?php if ($isEdit): ?> <span class="opt">(facultatif)</span><?php endif; ?></span>
					<div class="ui-upload">
						<span class="ui-upload__ico"><?php echo $this->Icon->svg('upload'); ?></span>
						<span class="ui-upload__txt"><b>Déposez ou choisissez des photos</b><small>JPG ou PNG · 10 Mo max. par photo</small></span>
						<span class="ui-act ui-upload__btn">Parcourir</span>
						<?php echo $this->Form->file('images', array('name' => 'data[Appartement][images][]', 'id' => 'ap-photos', 'accept' => '.jpg,.jpeg,.png', 'multiple' => true, 'aria-labelledby' => 'ap-photos-lbl')); ?>
					</div>
					<ul class="photo-grid photo-grid--new" id="ap-previews" hidden></ul>
					<p class="ui-field__error"><?php echo $alert; ?>Ajoutez au moins une photo du logement.</p>
				</div>
			</div>

			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint"><?php echo $isEdit ? 'Les nouvelles photos s’ajoutent aux photos actuelles.' : 'Tous les champs sont obligatoires.'; ?></span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Ajouter l’appartement'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
		<?php echo $this->fetch('postLink'); ?>
	</div>

	<aside class="ui-flow__aside" aria-label="Aperçu">
		<article class="hcard hcard--preview" id="ap-card">
			<span class="hcard__media<?php echo $photos ? '' : ' hcard__media--empty'; ?>" data-c="media">
				<?php if ($photos): ?><img src="<?php echo h($this->File->storageUrl('appartements', $photos[0])); ?>" alt=""><?php else: ?><?php echo $this->Icon->svg('building-2'); ?><?php endif; ?>
				<span class="hcard__badges"><span class="hcard__city" data-c="city"><?php echo $this->Icon->svg('map-pin', 'ui-ico--sm'); ?><span>Ville</span></span><span class="hcard__city" data-c="sex">Hommes</span></span>
			</span>
			<span class="hcard__body">
				<b class="hcard__name" data-c="name">Nom de l’appartement</b>
				<span class="hcard__addr" data-c="addr">Adresse</span>
			</span>
			<div class="occ">
				<div class="occ__head"><span><b data-c="capa">0</b> places</span><span class="ui-tag ui-tag--ok" data-c="free">Aperçu</span></div>
				<div class="occ__beds" data-c="beds" aria-hidden="true"></div>
			</div>
		</article>
		<p class="ui-summary__note ap-note"><?php echo $this->Icon->svg('info'); ?> Aperçu de la carte affichée dans la liste des logements.</p>
	</aside>
</div>

<script>
(function () {
	var form = document.getElementById('appt-form'), card = document.getElementById('ap-card');
	var $ = function (id) { return document.getElementById(id); };
	var c = function (k) { return card.querySelector('[data-c="' + k + '"]'); };
	var capa = $('f-capacite'), city = $('f-ville-id'), photos = $('ap-photos'), previews = $('ap-previews');
	// sprite path from an icon already on the page (the toast region is rendered after this script)
	var anyUse = form.querySelector('svg use');
	var sprite = anyUse ? anyUse.getAttribute('href').split('#')[0] : '';
	var bed = '<span class="bed"><svg class="ui-ico ui-ico--sm" aria-hidden="true"><use href="' + sprite + '#bed-double"></use></svg></span>';
	var urls = [];

	form.querySelectorAll('[data-step-by]').forEach(function (b) {
		b.addEventListener('click', function () {
			var v = Math.min(30, Math.max(1, (parseInt(capa.value, 10) || 0) + parseInt(b.dataset.stepBy, 10)));
			capa.value = v;
			capa.dispatchEvent(new Event('input', { bubbles: true }));
		});
	});

	function refresh() {
		c('name').textContent = $('f-nom').value.trim() || 'Nom de l’appartement';
		c('addr').textContent = $('f-adresse').value.trim() || 'Adresse';
		c('city').querySelector('span').textContent = city.value ? city.options[city.selectedIndex].text : 'Ville';
		var s = form.querySelector('input[name="data[Appartement][sexe]"]:checked');
		c('sex').textContent = s && s.value === 'Femme' ? 'Femmes' : 'Hommes';
		var n = Math.min(30, Math.max(0, parseInt(capa.value, 10) || 0));
		c('capa').textContent = n;
		c('beds').innerHTML = new Array(Math.min(n, 16) + 1).join(bed);
		c('free').textContent = n ? n + ' place' + (n > 1 ? 's' : '') : 'Aperçu';
	}

	photos.addEventListener('change', function () {
		urls.forEach(URL.revokeObjectURL);
		urls = Array.from(photos.files || []).filter(function (f) { return /^image\//.test(f.type); }).map(function (f) { return URL.createObjectURL(f); });
		previews.hidden = !urls.length;
		previews.innerHTML = urls.map(function (u) { return '<li><img src="' + u + '" alt=""></li>'; }).join('');
		if (urls.length && !card.querySelector('[data-c="media"] img')) {
			var m = c('media');
			m.classList.remove('hcard__media--empty');
			var svg = m.querySelector(':scope > svg'); if (svg) svg.remove();
			var img = document.createElement('img'); img.alt = ''; m.insertBefore(img, m.firstChild);
		}
		var cover = card.querySelector('[data-c="media"] img');
		if (cover && urls.length && !<?php echo $photos ? 'true' : 'false'; ?>) cover.src = urls[0];
	});

	form.addEventListener('submit', function (e) {
		var n = parseInt(capa.value, 10);
		if (capa.value !== '' && !(n >= 1 && n <= 30)) {
			e.preventDefault(); e.stopImmediatePropagation();
			var fld = capa.closest('.ui-field');
			fld.querySelector('.ui-field__error').lastChild.textContent = 'Indiquez entre 1 et 30 places.';
			fld.classList.add('is-invalid'); capa.focus();
		}
	}, true);
	['input', 'change'].forEach(function (ev) { form.addEventListener(ev, refresh); });
	refresh();
})();
</script>
