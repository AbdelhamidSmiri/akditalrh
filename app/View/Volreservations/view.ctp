<?php
/**
 * Détail d'une demande de billet. Data: VolreservationsController::view() (unchanged).
 * Agence/Admin on a pending request: "Émettre le billet" (agence_valide) or "Refuser" (agence_archive, POST + motif).
 */
$v = $volreservation['Volreservation'];
$role = AuthComponent::user('Role.role');
$backOffice = in_array($role, array('Agence', 'Admin'), true);
$canDecide = $backOffice && $v['etat'] == 'En cours';
$kind = $this->Status->kind($v['etat']);
$token = $this->SecureId->encode('volreservation', $v['id']);
$from = $this->Ui->airport($v['depart']);
$to = $this->Ui->airport($v['destination']);
$hasReturn = !empty($v['date_retour']) && $v['date_retour'] !== $v['date_aller'];
$who = trim(($volreservation['User']['nom'] ?? '') . ' ' . ($volreservation['User']['prenom'] ?? ''));
$back = $role === 'Agence' ? array('action' => 'agence_index') : ($role === 'Admin' ? array('action' => 'index') : array('action' => 'agent_index'));
$weekday = function ($d) {
	$ts = $this->Ui->ts($d);
	if ($ts === null) {
		return '';
	}
	$days = array('dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi');
	return $days[(int)date('w', $ts)];
};

$this->assign('title', ($from['code'] ?: $from['city']) . ' → ' . ($to['code'] ?: $to['city']));
$this->set('pageSubtitle', 'Demande de billet d’avion' . ($who !== '' && $backOffice ? ' de ' . $who : '') . ' · ' . html_entity_decode($this->Status->label($v['etat']), ENT_QUOTES, 'UTF-8'));
if ($canDecide) {
	$this->assign('bodyClass', 'has-decide');
}
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux demandes', $back, array('class' => 'ui-back', 'escape' => false)); ?>

<div class="ui-detail">
	<div class="ui-detail__main">

		<article class="pass<?php echo $kind === 'danger' ? ' pass--cancel' : ''; ?>" aria-label="Billet">
			<div class="pass__band">
				<?php echo $this->Icon->svg('plane-takeoff', 'ui-ico--sm'); ?> Akdital · billet d’avion
				<?php echo $this->Status->badge($v['etat']); ?>
			</div>
			<div class="pass__route">
				<div class="pass__city">
					<span class="pass__code"><?php echo h($from['code'] ?: $from['city']); ?></span>
					<span class="pass__name"><?php echo h($from['full']); ?></span>
				</div>
				<div class="pass__path" aria-hidden="true"><?php echo $this->Icon->svg('plane'); ?></div>
				<div class="pass__city">
					<span class="pass__code"><?php echo h($to['code'] ?: $to['city']); ?></span>
					<span class="pass__name"><?php echo h($to['full']); ?></span>
				</div>
			</div>
			<div class="pass__facts">
				<div class="pass__fact"><small>Aller</small><b><?php echo $this->Ui->date($v['date_aller'], true) ?: '—'; ?></b><span><?php echo h($weekday($v['date_aller'])); ?></span></div>
				<div class="pass__fact"><small>Retour</small><b><?php echo $hasReturn ? $this->Ui->date($v['date_retour'], true) : 'Aller simple'; ?></b><span><?php echo $hasReturn ? h($weekday($v['date_retour'])) : ''; ?></span></div>
				<div class="pass__fact"><small>Passager</small><b><?php echo h($who !== '' ? $who : '—'); ?></b><span><?php echo h($volreservation['Site']['site'] ?? ''); ?></span></div>
				<div class="pass__fact"><small>N° de billet</small><b><?php echo !empty($v['num_vol']) ? h($v['num_vol']) : '—'; ?></b><span><?php echo (string)$v['transfer'] === '1' ? 'Transfert inclus' : 'Sans transfert'; ?></span></div>
			</div>
		</article>

		<?php if (!empty($v['message'])): ?>
			<section class="ui-module" aria-labelledby="m-motif">
				<div class="ui-module__head"><h2 class="ui-module__tab" id="m-motif"><span class="ui-module__count"><?php echo $this->Icon->svg('file-text'); ?></span>Motif du voyage</h2></div>
				<p class="ui-note"><?php echo h($v['message']); ?></p>
			</section>
		<?php endif; ?>

		<section class="ui-module" aria-labelledby="m-tickets">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-tickets"><span class="ui-module__count"><?php echo $this->Icon->svg('ticket'); ?></span>Billets et documents de voyage</h2></div>
			<?php echo $this->element('ui/doc_tiles', array('folder' => 'volreservations', 'empty' => 'Aucun billet joint.', 'groups' => array(
				'Billet aller' => $v['file_aller'] ?? '', 'Billet retour' => $v['file_retour'] ?? '', 'Document' => $v['documents'] ?? '',
			))); ?>
		</section>

		<?php if ((string)$v['transfer'] === '1'): ?>
			<section class="ui-module" aria-labelledby="m-transfer">
				<div class="ui-module__head"><h2 class="ui-module__tab" id="m-transfer"><span class="ui-module__count"><?php echo $this->Icon->svg('car'); ?></span>Transfert</h2></div>
				<?php if (empty($v['nom_transfer']) && empty($v['date_transfer'])): ?>
					<p class="ui-docs__empty">Transfert demandé : les détails du chauffeur apparaîtront ici dès l’émission du billet.</p>
				<?php else: ?>
					<dl class="ui-dl">
						<?php if (!empty($v['date_transfer'])): ?><div><dt>Date et heure</dt><dd><?php echo $this->Ui->date($v['date_transfer'], true); ?> · <?php echo h(date('H:i', strtotime($v['date_transfer']))); ?></dd></div><?php endif; ?>
						<?php if (!empty($v['nom_transfer'])): ?><div><dt>Chauffeur</dt><dd><?php echo h($v['nom_transfer']); ?></dd></div><?php endif; ?>
						<?php if (!empty($v['tel_transfer'])): ?><div><dt>Téléphone</dt><dd><a href="tel:<?php echo h(preg_replace('/[^0-9+]/', '', $v['tel_transfer'])); ?>"><?php echo h($v['tel_transfer']); ?></a></dd></div><?php endif; ?>
						<?php if (!empty($v['pick_up'])): ?><div><dt>Prise en charge</dt><dd><?php echo h($v['pick_up']); ?></dd></div><?php endif; ?>
						<?php if (!empty($v['description_transfer'])): ?><div><dt>Détails</dt><dd><?php echo h($v['description_transfer']); ?></dd></div><?php endif; ?>
						<?php if ($backOffice && !empty($v['prix_transfert'])): ?><div><dt>Prix</dt><dd><?php echo h($v['prix_transfert']); ?> DH TTC</dd></div><?php endif; ?>
					</dl>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<section class="ui-module" aria-labelledby="m-docs">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-docs"><span class="ui-module__count"><?php echo $this->Icon->svg('shield'); ?></span>Pièces justificatives</h2></div>
			<?php echo $this->element('ui/doc_tiles', array('folder' => 'volreservations', 'empty' => 'Aucune pièce justificative jointe.', 'groups' => array(
				'Ordre de mission' => $v['ordre_mission'] ?? '', 'CIN' => $v['cin'] ?? '', 'Passeport' => $v['passport'] ?? '',
			))); ?>
		</section>
	</div>

	<aside class="ui-detail__aside">
		<?php if ($canDecide): ?>
			<section class="ui-module decide-module" aria-labelledby="m-decide">
				<div class="ui-module__head"><h2 class="ui-module__tab" id="m-decide"><span class="ui-module__count"><?php echo $this->Icon->svg('list-checks'); ?></span>À traiter</h2></div>
				<div class="ui-decide ui-decide--bar">
					<p>Vérifiez les pièces puis émettez le billet, ou refusez la demande avec un motif.</p>
					<button type="button" class="ui-btn ui-btn--secondary" data-sheet-open="sheet-refuse"><?php echo $this->Icon->svg('ban'); ?> Refuser</button>
					<?php echo $this->Html->link($this->Icon->svg('ticket') . ' Émettre le billet', array('action' => 'agence_valide', $token), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
				</div>
			</section>
		<?php endif; ?>

		<section class="ui-module" aria-labelledby="m-status">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-status"><span class="ui-module__count"><?php echo $this->Icon->svg('history'); ?></span>Suivi</h2></div>
			<ol class="ui-steps-v">
				<li class="is-done">
					<span class="dot"><?php echo $this->Icon->svg('check'); ?></span>
					<div><b>Demande envoyée</b><time datetime="<?php echo $this->Ui->iso($v['created']); ?>"><?php echo $this->Ui->date($v['created'], true); ?></time></div>
				</li>
				<li class="<?php echo $kind === 'progress' ? 'is-current' : 'is-done'; ?>">
					<span class="dot"><?php echo $this->Icon->svg($kind === 'progress' ? 'clock' : 'check'); ?></span>
					<div><b>Traitement par l’agence</b><small><?php echo $kind === 'progress' ? 'En cours de réservation' : 'Terminé'; ?></small></div>
				</li>
				<?php if ($kind === 'danger'): ?>
					<li class="is-failed">
						<span class="dot"><?php echo $this->Icon->svg('x'); ?></span>
						<div><b><?php echo $this->Status->label($v['etat']); ?></b>
							<?php if (!empty($v['date_reponse'])): ?><time><?php echo $this->Ui->date($v['date_reponse'], true); ?></time><?php endif; ?>
							<?php if (!empty($v['reponse'])): ?><p class="reply"><?php echo h($v['reponse']); ?></p><?php endif; ?>
						</div>
					</li>
				<?php else: ?>
					<li class="<?php echo $kind === 'ok' ? 'is-done' : ''; ?>">
						<span class="dot"><?php echo $this->Icon->svg('ticket'); ?></span>
						<div><b>Billet émis</b>
							<?php if ($kind === 'ok' && !empty($v['date_reponse'])): ?><time><?php echo $this->Ui->date($v['date_reponse'], true); ?></time><?php endif; ?>
							<?php if ($kind === 'ok' && !empty($v['reponse'])): ?><p class="reply"><?php echo h($v['reponse']); ?></p><?php endif; ?>
						</div>
					</li>
				<?php endif; ?>
			</ol>
		</section>

		<section class="ui-module" aria-labelledby="m-facts">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-facts"><span class="ui-module__count"><?php echo $this->Icon->svg('info'); ?></span>Informations</h2></div>
			<dl class="ui-dl">
				<?php if ($backOffice && $who !== ''): ?><div><dt>Demandeur</dt><dd><?php echo h($who); ?></dd></div><?php endif; ?>
				<div><dt>Site</dt><dd><?php echo h($volreservation['Site']['site'] ?? '—'); ?></dd></div>
				<div><dt>N° d’ODM</dt><dd><?php echo h($v['num_odm'] ?: '—'); ?></dd></div>
				<div><dt>Demandé le</dt><dd><?php echo $this->Ui->date($v['created'], true); ?></dd></div>
				<?php if ($backOffice && !empty($v['prix_vol'])): ?><div><dt>Prix du billet</dt><dd><?php echo h($v['prix_vol']); ?> DH TTC</dd></div><?php endif; ?>
			</dl>
		</section>
	</aside>
</div>

<?php if ($canDecide): ?>
<dialog class="ui-sheet" id="sheet-refuse" aria-labelledby="sheet-refuse-title">
	<div class="ui-sheet__panel">
		<div class="ui-sheet__grab" aria-hidden="true"></div>
		<div class="ui-sheet__head">
			<h2 id="sheet-refuse-title">Refuser la demande</h2>
			<button type="button" class="ui-btn ui-btn--ghost ui-btn--icon" data-sheet-close aria-label="Fermer"><?php echo $this->Icon->svg('x'); ?></button>
		</div>
		<?php echo $this->Form->create('Volreservation', array('url' => array('action' => 'agence_archive', $token), 'type' => 'post', 'class' => 'ui-panel__body', 'novalidate' => true, 'id' => 'refuse-form')); ?>
			<div class="ui-field" data-required>
				<label for="rf-motif">Motif du refus</label>
				<?php echo $this->Form->textarea('reponse', array('id' => 'rf-motif', 'rows' => 4, 'required' => true, 'placeholder' => 'Ex. Aucun vol disponible à cette date, merci de proposer une autre date.')); ?>
				<p class="ui-field__help">Le demandeur verra ce message dans le suivi de sa demande.</p>
				<p class="ui-field__error"><?php echo $this->Icon->svg('circle-alert'); ?>Indiquez le motif du refus.</p>
			</div>
			<div class="mfa-actions">
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('ban'); ?> Confirmer le refus</button>
				<button type="button" class="ui-btn ui-btn--ghost" data-sheet-close>Annuler</button>
			</div>
		<?php echo $this->Form->end(); ?>
	</div>
</dialog>
<script>
document.getElementById('refuse-form').addEventListener('submit', function (e) {
	var t = document.getElementById('rf-motif');
	var f = t.closest('.ui-field');
	if (!t.value.trim()) { e.preventDefault(); f.classList.add('is-invalid'); t.focus(); return; }
	f.classList.remove('is-invalid');
	this.querySelector('[type="submit"]').classList.add('is-loading');
});
</script>
<?php endif; ?>
