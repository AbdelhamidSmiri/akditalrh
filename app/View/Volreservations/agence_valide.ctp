<?php
/**
 * Agence: émettre le billet. 2-step flow (Billet → Transfert & documents) beside the request summary.
 * Field names unchanged; VolreservationsController::agence_valide() is untouched.
 * Required: réponse, n° de vol, prix, and at least the outbound ticket. Return ticket is optional. Every transfer field is required when a transfer was requested.
 */
$v = $vol['Volreservation'];
$transfer = (string)$v['transfer'] === '1';
$from = $this->Ui->airport($v['depart']);
$to = $this->Ui->airport($v['destination']);
$who = trim(($vol['User']['nom'] ?? '') . ' ' . ($vol['User']['prenom'] ?? ''));
$alert = $this->Icon->svg('circle-alert');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Émettre le billet');
$this->set('pageSubtitle', ($from['code'] ?: $from['city']) . ' → ' . ($to['code'] ?: $to['city']) . ($who !== '' ? ' · ' . $who : ''));

$upload = function ($name, $id, $title, $hint, $required = true) use ($alert) {
	ob_start(); ?>
	<div class="ui-field"<?php echo $required ? ' data-required' : ''; ?>>
		<span class="ui-field__label" id="<?php echo $id; ?>-lbl"><?php echo h($title); ?><?php echo $required ? '' : ' <span class="opt">(facultatif)</span>'; ?></span>
		<div class="ui-upload">
			<span class="ui-upload__ico"><?php echo $this->Icon->svg('upload'); ?></span>
			<span class="ui-upload__txt"><b>Déposez ou choisissez un fichier</b><small><?php echo h($hint); ?> · 10 Mo max.</small></span>
			<span class="ui-act ui-upload__btn">Parcourir</span>
			<input type="file" name="data[Volreservation][<?php echo $name; ?>][]" accept=".jpg,.jpeg,.png,.pdf" multiple aria-labelledby="<?php echo $id; ?>-lbl">
		</div>
		<ul class="ui-files"></ul>
		<p class="ui-field__error"><?php echo $alert; ?>Ajoutez ce document.</p>
	</div>
	<?php return ob_get_clean();
};
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour à la demande', array('action' => 'view', $opaqueId), array('class' => 'ui-back', 'escape' => false)); ?>

<div class="ui-flow">
	<div class="ui-flow__main">
		<ol class="ui-steps" data-steps-for="issue-form" aria-label="Étapes">
			<li><span>Billet</span></li>
			<li><span><?php echo $transfer ? 'Transfert et documents' : 'Documents'; ?></span></li>
		</ol>

		<?php echo $this->Form->create('Volreservation', array('type' => 'file', 'id' => 'issue-form', 'data-flow' => '', 'novalidate' => true)); ?>

		<section class="ui-panel" data-step aria-labelledby="issue-s1">
			<div class="ui-panel__head">
				<h2 id="issue-s1">Le billet</h2>
				<p>Les informations envoyées au collaborateur avec ses billets.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-field" data-required>
					<label for="is-reply">Message au collaborateur</label>
					<?php echo $this->Form->textarea('reponse', array('id' => 'is-reply', 'rows' => 3, 'placeholder' => 'Ex. Billet émis sur le vol AT 404, enregistrement 2 h avant le départ.')); ?>
					<p class="ui-field__help">Visible dans le suivi de sa demande.</p>
					<p class="ui-field__error"><?php echo $alert; ?>Écrivez un message pour le collaborateur.</p>
				</div>
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="is-flight">Numéro du vol</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('plane'); ?>
							<?php echo $this->Form->text('num_vol', array('id' => 'is-flight', 'autocomplete' => 'off', 'autocapitalize' => 'characters', 'placeholder' => 'Ex. AT 404')); ?>
						</div>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez le numéro du vol.</p>
					</div>
					<div class="ui-field" data-required>
						<label for="is-price">Prix du billet TTC (DH)</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('receipt'); ?>
							<?php echo $this->Form->text('prix_vol', array('id' => 'is-price', 'inputmode' => 'decimal', 'autocomplete' => 'off', 'placeholder' => 'Ex. 1250')); ?>
						</div>
						<p class="ui-field__error"><?php echo $alert; ?>Indiquez le prix du billet.</p>
					</div>
				</div>
				<div class="ui-grid-2">
					<?php echo $upload('file_aller', 'is-out', 'Billet aller', 'PDF ou photo. Un seul fichier suffit.'); ?>
					<?php echo $upload('file_retour', 'is-back', 'Billet retour', 'PDF ou photo, ou le même fichier', false); ?>
				</div>
			</div>
			<div class="ui-panel__foot">
				<span class="hint">Étape 1 sur 2</span>
				<button type="button" class="ui-btn ui-btn--primary" data-next>Continuer <?php echo $this->Icon->svg('arrow-right'); ?></button>
			</div>
		</section>

		<section class="ui-panel" data-step aria-labelledby="issue-s2" hidden>
			<div class="ui-panel__head">
				<h2 id="issue-s2"><?php echo $transfer ? 'Transfert et documents' : 'Documents complémentaires'; ?></h2>
				<p><?php echo $transfer ? 'Le collaborateur a demandé un transfert : renseignez le chauffeur et la prise en charge.' : 'Aucun transfert demandé. Ajoutez d’autres documents si besoin.'; ?></p>
			</div>
			<div class="ui-panel__body">
				<?php if ($transfer): ?>
					<div class="ui-grid-2">
						<div class="ui-field" data-required>
							<label for="is-driver">Nom du chauffeur</label>
							<div class="ui-input-ico"><?php echo $this->Icon->svg('user'); ?><?php echo $this->Form->text('nom_transfer', array('id' => 'is-driver', 'autocomplete' => 'off')); ?></div>
							<p class="ui-field__error"><?php echo $alert; ?>Indiquez le nom du chauffeur.</p>
						</div>
						<div class="ui-field" data-required>
							<label for="is-tel">Téléphone du chauffeur</label>
							<div class="ui-input-ico"><?php echo $this->Icon->svg('phone'); ?><?php echo $this->Form->text('tel_transfer', array('id' => 'is-tel', 'type' => 'tel', 'inputmode' => 'tel', 'autocomplete' => 'off', 'placeholder' => '06 …')); ?></div>
							<p class="ui-field__error"><?php echo $alert; ?>Indiquez le téléphone du chauffeur.</p>
						</div>
					</div>
					<div class="ui-grid-2">
						<div class="ui-field" data-required>
							<label for="is-when">Date et heure du transfert</label>
							<input type="datetime-local" id="is-when" min="<?php echo date('Y-m-d'); ?>T00:00">
							<?php echo $this->Form->hidden('date_transfer', array('id' => 'is-when-value')); ?>
							<p class="ui-field__error"><?php echo $alert; ?>Choisissez la date et l’heure.</p>
						</div>
						<div class="ui-field" data-required>
							<label for="is-pickup">Lieu de prise en charge</label>
							<div class="ui-input-ico"><?php echo $this->Icon->svg('map-pin'); ?><?php echo $this->Form->text('pick_up', array('id' => 'is-pickup', 'placeholder' => 'Ex. Aéroport, sortie terminal 1')); ?></div>
							<p class="ui-field__error"><?php echo $alert; ?>Indiquez le lieu de prise en charge.</p>
						</div>
					</div>
					<div class="ui-grid-2">
						<div class="ui-field" data-required>
							<label for="is-tdesc">Description du transfert</label>
							<?php echo $this->Form->text('description_transfer', array('id' => 'is-tdesc', 'placeholder' => 'Ex. Aéroport → Clinique Akdital Agadir')); ?>
							<p class="ui-field__error"><?php echo $alert; ?>Décrivez le transfert.</p>
						</div>
						<div class="ui-field" data-required>
							<label for="is-tprice">Prix du transfert TTC (DH)</label>
							<div class="ui-input-ico"><?php echo $this->Icon->svg('receipt'); ?><?php echo $this->Form->text('prix_transfert', array('id' => 'is-tprice', 'inputmode' => 'decimal', 'autocomplete' => 'off', 'placeholder' => 'Ex. 300')); ?></div>
							<p class="ui-field__error"><?php echo $alert; ?>Indiquez le prix du transfert.</p>
						</div>
					</div>
				<?php endif; ?>
				<?php echo $upload('documents', 'is-docs', 'Autres documents', 'Facture, reçu, confirmation…', false); ?>
			</div>
			<div class="ui-panel__foot">
				<button type="button" class="ui-btn ui-btn--secondary" data-prev><?php echo $this->Icon->svg('arrow-left'); ?> Retour</button>
				<span class="hint">Étape 2 sur 2</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('ticket'); ?> Émettre le billet</button>
			</div>
		</section>

		<?php echo $this->Form->end(); ?>
	</div>

	<aside class="ui-flow__aside" aria-label="Demande">
		<div class="ui-summary">
			<div class="ui-summary__head"><span class="ui-module__count"><?php echo $this->Icon->svg('plane'); ?></span> La demande</div>
			<dl>
				<div><dt>Passager</dt><dd><?php echo h($who ?: '—'); ?></dd></div>
				<div><dt>Trajet</dt><dd><?php echo h($v['depart']); ?> → <?php echo h($v['destination']); ?></dd></div>
				<div><dt>Aller</dt><dd><?php echo $this->Ui->date($v['date_aller'], true); ?></dd></div>
				<div><dt>Retour</dt><dd><?php echo !empty($v['date_retour']) && $v['date_retour'] !== $v['date_aller'] ? $this->Ui->date($v['date_retour'], true) : 'Aller simple'; ?></dd></div>
				<div><dt>Site</dt><dd><?php echo h($vol['Site']['site'] ?? '—'); ?></dd></div>
				<div><dt>ODM</dt><dd><?php echo h($v['num_odm'] ?: '—'); ?></dd></div>
				<div><dt>Transfert</dt><dd><?php echo $transfer ? 'Demandé' : 'Non'; ?></dd></div>
			</dl>
			<?php if (!empty($v['message'])): ?><p class="ui-summary__note"><?php echo $this->Icon->svg('file-text'); ?> <?php echo h($v['message']); ?></p><?php endif; ?>
		</div>
	</aside>
</div>

<script>
(function () {
	var when = document.getElementById('is-when');
	if (when) {
		var sync = function () { document.getElementById('is-when-value').value = when.value ? when.value.replace('T', ' ') : ''; };
		when.addEventListener('change', sync);
		when.addEventListener('input', sync);
	}
})();
</script>
