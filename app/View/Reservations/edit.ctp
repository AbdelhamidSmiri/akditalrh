<?php
/**
 * Modifier une réservation d'hôtel. Posts to ReservationsController::edit() (unchanged logic).
 * Requester: site, dates, ODM, motif. Admin also: statut, n° de confirmation, réponse.
 * The hotel/room is not changed here (a new room needs a new request so the hotel is notified).
 */
$d = isset($this->request->data['Reservation']) ? $this->request->data['Reservation'] : array();
$room = isset($this->request->data['Chambre']['nom']) ? $this->request->data['Chambre']['nom'] : '';
$isAdmin = AuthComponent::user('Role.role') === 'Admin';
$alert = $this->Icon->svg('circle-alert');
$day = function ($v) { return $v ? substr((string)$v, 0, 10) : ''; };
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier la réservation');
if ($room !== '') {
	$this->set('pageSubtitle', $room);
}
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour à la réservation', array('action' => 'view', $opaqueId), array('class' => 'ui-back', 'escape' => false)); ?>

<div class="ui-flow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('Reservation', array('id' => 'edit-stay', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php echo $this->Form->hidden('id'); ?>

		<section class="ui-panel" data-step aria-labelledby="es-title">
			<div class="ui-panel__head">
				<h2 id="es-title">Séjour</h2>
				<p>Pour changer d’hôtel ou de chambre, faites une nouvelle demande : l’hôtel doit valider chaque réservation.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="es-in">Arrivée</label>
						<?php echo $this->Form->text('checkin', array('type' => 'date', 'id' => 'es-in', 'value' => $day($d['checkin'] ?? ''))); ?>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez la date d’arrivée.</p>
					</div>
					<div class="ui-field" data-required>
						<label for="es-out">Départ</label>
						<?php echo $this->Form->text('checkout', array('type' => 'date', 'id' => 'es-out', 'value' => $day($d['checkout'] ?? ''))); ?>
						<p class="ui-field__error"><?php echo $alert; ?><span>Choisissez la date de départ.</span></p>
					</div>
				</div>
				<p class="ui-alert" id="es-nights" hidden><?php echo $this->Icon->svg('moon'); ?><span></span></p>
				<div class="ui-grid-2">
					<div class="ui-field" data-required>
						<label for="es-site">Site Akdital</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('building-2'); ?>
							<?php echo $this->Form->select('site_id', $sites, array('id' => 'es-site', 'empty' => 'Choisissez un site')); ?>
						</div>
						<p class="ui-field__error"><?php echo $alert; ?>Choisissez un site.</p>
					</div>
					<div class="ui-field" data-required>
						<label for="es-odm">Numéro d’ordre de mission</label>
						<div class="ui-input-ico"><?php echo $this->Icon->svg('file-text'); ?><?php echo $this->Form->text('num_odm', array('id' => 'es-odm', 'autocomplete' => 'off')); ?></div>
						<p class="ui-field__error"><?php echo $alert; ?>Saisissez le numéro d’ODM.</p>
					</div>
				</div>
				<div class="ui-field" data-required>
					<label for="es-motif">Motif du séjour</label>
					<?php echo $this->Form->textarea('message', array('id' => 'es-motif', 'rows' => 3)); ?>
					<p class="ui-field__error"><?php echo $alert; ?>Expliquez brièvement le motif du séjour.</p>
				</div>
			</div>

			<?php if ($isAdmin): ?>
				<div class="ui-panel__head"><h2>Traitement</h2><p>Réservé aux administrateurs : décision de l’hôtel.</p></div>
				<div class="ui-panel__body">
					<div class="ui-grid-2">
						<div class="ui-field">
							<label for="es-state">Statut</label>
							<?php echo $this->Form->select('etat', array('En cours' => 'En cours', 'acceptée' => 'Acceptée par l’hôtel', 'refusée' => 'Refusée par l’hôtel'), array('id' => 'es-state', 'empty' => false)); ?>
						</div>
						<div class="ui-field">
							<label for="es-conf">N° de confirmation <span class="opt">(facultatif)</span></label>
							<?php echo $this->Form->text('confirmation', array('id' => 'es-conf', 'autocomplete' => 'off')); ?>
						</div>
					</div>
					<div class="ui-field">
						<label for="es-reply">Réponse de l’hôtel <span class="opt">(facultatif)</span></label>
						<?php echo $this->Form->textarea('reponse', array('id' => 'es-reply', 'rows' => 2)); ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', array('action' => 'view', $opaqueId), array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint">Les documents se consultent sur la page de la réservation.</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> Enregistrer</button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>

	<aside class="ui-flow__aside" aria-label="État actuel">
		<div class="ui-summary">
			<div class="ui-summary__head"><span class="ui-module__count"><?php echo $this->Icon->svg('bed-double'); ?></span> Réservation actuelle</div>
			<dl>
				<div><dt>Statut</dt><dd><?php echo $this->Status->badge($d['etat'] ?? ''); ?></dd></div>
				<?php if ($room !== ''): ?><div><dt>Chambre</dt><dd><?php echo h($room); ?></dd></div><?php endif; ?>
				<div><dt>Demandé le</dt><dd><?php echo $this->Ui->date($d['created'] ?? '', true) ?: '—'; ?></dd></div>
			</dl>
			<p class="ui-summary__note"><?php echo $this->Icon->svg('info'); ?> L’hôtel n’est pas prévenu automatiquement d’un changement de dates : contactez-le si la réservation est déjà confirmée.</p>
		</div>
	</aside>
</div>

<script>
(function () {
	var $ = function (id) { return document.getElementById(id); };
	var dIn = $('es-in'), dOut = $('es-out'), note = $('es-nights');
	var nights = function () {
		if (!dIn.value || !dOut.value) return 0;
		var n = Math.round((new Date(dOut.value) - new Date(dIn.value)) / 86400000);
		return n > 0 ? n : 0;
	};
	var refresh = function () {
		var n = nights();
		note.hidden = !n;
		if (n) note.querySelector('span').textContent = n + ' nuit' + (n > 1 ? 's' : '') + '.';
		dOut.min = dIn.value || '';
	};
	dIn.addEventListener('change', refresh);
	dOut.addEventListener('change', refresh);
	$('edit-stay').addEventListener('submit', function (e) {
		var f = dOut.closest('.ui-field');
		if (dIn.value && dOut.value && !nights()) {
			e.preventDefault(); e.stopImmediatePropagation();
			f.querySelector('.ui-field__error span').textContent = 'Le départ doit être au moins un jour après l’arrivée.';
			f.classList.add('is-invalid'); dOut.focus();
		}
	}, true);
	refresh();
})();
</script>
