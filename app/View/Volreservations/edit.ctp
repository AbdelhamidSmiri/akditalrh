<?php
/**
 * Modifier une demande de billet. Posts to VolreservationsController::edit() (unchanged logic).
 * Requester: trajet, dates, transfert, ODM, motif. Admin also: statut, réponse, n° de vol, prix, transfert.
 * Uploaded files (JSON lists) and the requester are no longer exposed as raw text fields.
 */
$d = isset($this->request->data['Volreservation']) ? $this->request->data['Volreservation'] : array();
$isAdmin = AuthComponent::user('Role.role') === 'Admin';
$alert = $this->Icon->svg('circle-alert');
$day = function ($v) { return $v ? substr((string)$v, 0, 10) : ''; };
$dt = function ($v) { return $v ? str_replace(' ', 'T', substr((string)$v, 0, 16)) : ''; };
$transferOn = isset($d['transfer']) && (string)$d['transfer'] === '1';
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier la demande de billet');
$this->set('pageSubtitle', trim(($d['depart'] ?? '') . ' → ' . ($d['destination'] ?? ''), ' →'));
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour à la demande', array('action' => 'view', $opaqueId), array('class' => 'ui-back', 'escape' => false)); ?>

<div class="ui-flow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Volreservation', array('id' => 'edit-flight', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php echo $this->Form->hidden('id'); ?>

		<section class="ui-panel" data-step aria-labelledby="ef-title">
			<div class="ui-panel__head">
				<h2 id="ef-title">Trajet et dates</h2>
				<p>Les modifications sont visibles immédiatement par l’agence de voyage.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-field" data-required>
					<label for="ef-site">Site Akdital</label>
					<div class="ui-input-ico"><?php echo $this->Icon->svg('building-2'); ?>
						<?php echo $this->Form->select('site_id', $sites, array('id' => 'ef-site', 'empty' => 'Choisissez un site')); ?>
					</div>
					<p class="ui-field__error"><?php echo $alert; ?>Choisissez un site.</p>
				</div>
				<div class="ui-route">
					<div class="ui-field" data-required>
						<label for="ef-from">Départ</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('plane-takeoff'); ?><?php echo $this->Form->text('depart', array('id' => 'ef-from', 'autocomplete' => 'off')); ?></div>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez la ville de départ.</p>
					</div>
					<button type="button" class="ui-route__swap" data-swap aria-label="Inverser départ et destination"><?php echo $this->Icon->svg('arrow-left-right'); ?></button>
					<div class="ui-field" data-required>
						<label for="ef-to">Destination</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('map-pin'); ?><?php echo $this->Form->text('destination', array('id' => 'ef-to', 'autocomplete' => 'off')); ?></div>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez la destination.</p>
					</div>
				</div>
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="ef-out">Date de départ</label>
						<?php echo $this->Form->text('date_aller', array('type' => 'date', 'id' => 'ef-out', 'value' => $day($d['date_aller'] ?? ''))); ?>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez la date de départ.</p>
					</div>
					<div class="ui-field" data-required>
						<label for="ef-back">Date de retour</label>
						<?php echo $this->Form->text('date_retour', array('type' => 'date', 'id' => 'ef-back', 'value' => $day($d['date_retour'] ?? ''))); ?>
						<p class="ui-field__error"><?php echo $alert; ?><span>Choisissez la date de retour.</span></p>
					</div>
				</div>
				<label class="ui-switch">
					<input type="hidden" name="data[Volreservation][transfer]" id="ef-transfer-value" value="<?php echo $transferOn ? '1' : ''; ?>">
					<input type="checkbox" id="ef-transfer"<?php echo $transferOn ? ' checked' : ''; ?>>
					<span class="ui-switch__track" aria-hidden="true"></span>
					<span><b>Transfert aéroport</b><small>Une navette entre l’aéroport et le lieu de mission.</small></span>
				</label>
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="ef-odm">Numéro d’ordre de mission</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('file-text'); ?><?php echo $this->Form->text('num_odm', array('id' => 'ef-odm', 'autocomplete' => 'off')); ?></div>
						<p class="ui-field__error"><?php echo $alert; ?>Saisissez le numéro d’ODM.</p>
					</div>
				</div>
				<div class="ui-field" data-required>
					<label for="ef-motif">Motif du voyage</label>
					<?php echo $this->Form->textarea('message', array('id' => 'ef-motif', 'rows' => 3)); ?>
					<p class="ui-field__error"><?php echo $alert; ?>Expliquez brièvement le motif du voyage.</p>
				</div>
			</div>

			<?php if ($isAdmin): ?>
				<div class="ui-panel__head"><h2>Traitement</h2><p>Réservé aux administrateurs : statut et informations de l’agence.</p></div>
				<div class="ui-panel__body">
					<div class="ui-grid-2">
						<div class="ui-field">
							<label for="ef-state">Statut</label>
							<?php echo $this->Form->select('etat', array('En cours' => 'En cours', 'Validé' => 'Validé (billet émis)', 'Annulé' => 'Annulé'), array('id' => 'ef-state', 'empty' => false)); ?>
						</div>
						<div class="ui-field">
							<label for="ef-flight">Numéro du vol <span class="opt">(facultatif)</span></label>
							<?php echo $this->Form->text('num_vol', array('id' => 'ef-flight', 'autocomplete' => 'off')); ?>
						</div>
					</div>
					<div class="ui-field">
						<label for="ef-reply">Réponse au collaborateur <span class="opt">(facultatif)</span></label>
						<?php echo $this->Form->textarea('reponse', array('id' => 'ef-reply', 'rows' => 2)); ?>
					</div>
					<div class="ui-grid-2">
						<div class="ui-field"><label for="ef-price">Prix du billet TTC (DH)</label><?php echo $this->Form->text('prix_vol', array('id' => 'ef-price', 'inputmode' => 'decimal')); ?></div>
						<div class="ui-field"><label for="ef-tprice">Prix du transfert TTC (DH)</label><?php echo $this->Form->text('prix_transfert', array('id' => 'ef-tprice', 'inputmode' => 'decimal')); ?></div>
					</div>
					<div class="ui-grid-2">
						<div class="ui-field"><label for="ef-driver">Chauffeur</label><?php echo $this->Form->text('nom_transfer', array('id' => 'ef-driver')); ?></div>
						<div class="ui-field"><label for="ef-tel">Téléphone du chauffeur</label><?php echo $this->Form->text('tel_transfer', array('id' => 'ef-tel', 'type' => 'tel', 'inputmode' => 'tel')); ?></div>
					</div>
					<div class="ui-grid-2">
						<div class="ui-field">
							<label for="ef-when">Date et heure du transfert</label>
							<input type="datetime-local" id="ef-when" value="<?php echo h($dt($d['date_transfer'] ?? '')); ?>">
							<?php echo $this->Form->hidden('date_transfer', array('id' => 'ef-when-value')); ?>
						</div>
						<div class="ui-field"><label for="ef-pickup">Prise en charge</label><?php echo $this->Form->text('pick_up', array('id' => 'ef-pickup')); ?></div>
					</div>
					<div class="ui-field"><label for="ef-tdesc">Description du transfert</label><?php echo $this->Form->text('description_transfer', array('id' => 'ef-tdesc')); ?></div>
				</div>
			<?php endif; ?>

			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', array('action' => 'view', $opaqueId), array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint">Les pièces jointes se consultent sur la page de la demande.</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> Enregistrer</button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>

	<aside class="ui-flow__aside" aria-label="État actuel">
		<div class="ui-summary">
			<div class="ui-summary__head"><span class="ui-module__count"><?php echo $this->Icon->svg('plane'); ?></span> Demande actuelle</div>
			<dl>
				<div><dt>Statut</dt><dd><?php echo $this->Status->badge($d['etat'] ?? ''); ?></dd></div>
				<div><dt>Demandé le</dt><dd><?php echo $this->Ui->date($d['created'] ?? '', true) ?: '—'; ?></dd></div>
				<?php if (!empty($d['num_vol'])): ?><div><dt>N° de vol</dt><dd><?php echo h($d['num_vol']); ?></dd></div><?php endif; ?>
			</dl>
			<p class="ui-summary__note"><?php echo $this->Icon->svg('info'); ?> Changer les dates après l’émission du billet ne modifie pas le billet : prévenez l’agence.</p>
		</div>
	</aside>
</div>

<script>
(function () {
	var $ = function (id) { return document.getElementById(id); };
	var out = $('ef-out'), back = $('ef-back');
	out.addEventListener('change', function () { back.min = out.value; if (back.value && back.value < out.value) back.value = out.value; });
	back.min = out.value || '';
	document.querySelector('[data-swap]').addEventListener('click', function () { var a = $('ef-from'), b = $('ef-to'), t = a.value; a.value = b.value; b.value = t; });
	$('ef-transfer').addEventListener('change', function () { $('ef-transfer-value').value = this.checked ? '1' : ''; });
	var when = $('ef-when');
	if (when) when.addEventListener('change', function () { $('ef-when-value').value = when.value ? when.value.replace('T', ' ') : ''; });
	$('edit-flight').addEventListener('submit', function (e) {
		var f = back.closest('.ui-field');
		if (out.value && back.value && back.value < out.value) {
			e.preventDefault(); e.stopImmediatePropagation();
			f.querySelector('.ui-field__error span').textContent = 'Le retour doit être après le départ.';
			f.classList.add('is-invalid'); back.focus();
		}
	}, true);
})();
</script>
