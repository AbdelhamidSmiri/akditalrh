<?php
/**
 * Détail d'une réservation d'hôtel. Data: ReservationsController::view() ($reservation, $hotel).
 */
$r = $reservation['Reservation'];
$h = isset($hotel['Hotel']) ? $hotel['Hotel'] : array();
$role = AuthComponent::user('Role.role');
$kind = $this->Status->kind($r['etat']);
$nights = $this->Ui->nights($r['checkin'], $r['checkout']);
$countdown = $kind !== 'danger' ? $this->Ui->countdown($r['checkin']) : null;
$who = trim(($reservation['User']['nom'] ?? '') . ' ' . ($reservation['User']['prenom'] ?? ''));
$hotelName = !empty($h['hotel']) ? $h['hotel'] : 'Hôtel';
$city = isset($hotel['Ville']['ville']) ? $hotel['Ville']['ville'] : '';
$stars = isset($h['etoile']) ? (int)$h['etoile'] : 0;
$token = $this->SecureId->encode('reservation', $r['id']);
$isOwner = (int)$r['user_id'] === (int)AuthComponent::user('id');
$canEdit = ($role === 'Admin' || $isOwner) && $kind === 'progress';
$weekday = function ($d) {
	$ts = $this->Ui->ts($d);
	$days = array('dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi');
	return $ts === null ? '' : $days[(int)date('w', $ts)];
};
$this->assign('title', $hotelName);
$this->set('pageSubtitle', 'Réservation d’hôtel' . ($city !== '' ? ' à ' . $city : '') . ' · ' . html_entity_decode($this->Status->label($r['etat']), ENT_QUOTES, 'UTF-8'));
if ($canEdit) {
	$this->assign('pageActions', $this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $token), array('class' => 'ui-btn ui-btn--secondary', 'escape' => false)));
}
$back = $role === 'Admin' ? array('action' => 'index') : array('action' => 'agent_index');
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux réservations', $back, array('class' => 'ui-back', 'escape' => false)); ?>

<div class="ui-detail">
	<div class="ui-detail__main">
		<article class="stayhero" aria-label="Séjour">
			<div class="stayhero__media<?php echo empty($h['images']) ? ' stayhero__media--empty' : ''; ?>">
				<?php if (!empty($h['images'])): ?>
					<img src="<?php echo $this->Html->url(array('controller' => 'media', 'action' => 'serve', 'hotels', '?' => array('f' => trim(explode(',', (string)$h['images'])[0])))); ?>" alt="" decoding="async">
				<?php else: ?>
					<?php echo $this->Icon->svg('hotel'); ?>
				<?php endif; ?>
				<div class="stayhero__badges">
					<?php echo $this->Status->badge($r['etat']); ?>
					<?php if ($countdown): ?><span class="ui-tag ui-tag--ink"><?php echo h($countdown); ?></span><?php endif; ?>
				</div>
				<div class="stayhero__title">
					<h2><?php echo h($hotelName); ?></h2>
					<p>
						<?php if ($stars): ?><span class="ui-stars" aria-label="<?php echo $stars; ?> étoiles"><?php echo str_repeat('★', $stars); ?></span><?php endif; ?>
						<?php if ($city !== ''): ?><span><?php echo h($city); ?></span><?php endif; ?>
						<?php if (!empty($reservation['Chambre']['nom'])): ?><span>· <?php echo h($reservation['Chambre']['nom']); ?></span><?php endif; ?>
					</p>
				</div>
			</div>
			<div class="stayhero__dates">
				<div><small>Arrivée</small><b><?php echo $this->Ui->date($r['checkin'], true) ?: '—'; ?></b><span><?php echo h($weekday($r['checkin'])); ?></span></div>
				<div class="stayhero__nights"><?php echo $this->Icon->svg('moon'); ?><?php echo $nights; ?> nuit<?php echo $nights > 1 ? 's' : ''; ?></div>
				<div><small>Départ</small><b><?php echo $this->Ui->date($r['checkout'], true) ?: '—'; ?></b><span><?php echo h($weekday($r['checkout'])); ?></span></div>
			</div>
		</article>

		<?php if (!empty($r['message'])): ?>
			<section class="ui-module" aria-labelledby="m-motif">
				<div class="ui-module__head"><h2 class="ui-module__tab" id="m-motif"><span class="ui-module__count"><?php echo $this->Icon->svg('file-text'); ?></span>Motif du séjour</h2></div>
				<p class="ui-note"><?php echo h($r['message']); ?></p>
			</section>
		<?php endif; ?>

		<?php if (!empty($h['adresse']) || !empty($h['telephone']) || !empty($h['reglement'])): ?>
			<section class="ui-module" aria-labelledby="m-hotel">
				<div class="ui-module__head"><h2 class="ui-module__tab" id="m-hotel"><span class="ui-module__count"><?php echo $this->Icon->svg('hotel'); ?></span>L’hôtel</h2></div>
				<dl class="ui-dl">
					<?php if (!empty($h['adresse'])): ?><div><dt>Adresse</dt><dd><?php echo h($h['adresse']); ?></dd></div><?php endif; ?>
					<?php if (!empty($h['telephone'])): ?><div><dt>Téléphone</dt><dd><a href="tel:<?php echo h(preg_replace('/[^0-9+]/', '', $h['telephone'])); ?>"><?php echo h($h['telephone']); ?></a></dd></div><?php endif; ?>
					<?php if (!empty($h['reglement'])): ?><div><dt>Conditions</dt><dd><?php echo h(trim(preg_replace('/\s+/', ' ', strip_tags($h['reglement'])))); ?></dd></div><?php endif; ?>
				</dl>
			</section>
		<?php endif; ?>

		<section class="ui-module" aria-labelledby="m-docs">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-docs"><span class="ui-module__count"><?php echo $this->Icon->svg('shield'); ?></span>Documents</h2></div>
			<?php echo $this->element('ui/doc_tiles', array('folder' => 'reservations', 'groups' => array(
				'Ordre de mission' => $r['ordre_mission'] ?? '', 'CIN' => $r['cin'] ?? '',
				'Réponse de l’hôtel' => !empty($r['image_repense']) ? (json_decode($r['image_repense'], true) ?: array($r['image_repense'])) : array(),
			))); ?>
		</section>
	</div>

	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-status">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-status"><span class="ui-module__count"><?php echo $this->Icon->svg('history'); ?></span>Suivi</h2></div>
			<ol class="ui-steps-v">
				<li class="is-done">
					<span class="dot"><?php echo $this->Icon->svg('check'); ?></span>
					<div><b>Demande envoyée à l’hôtel</b><time datetime="<?php echo $this->Ui->iso($r['created']); ?>"><?php echo $this->Ui->date($r['created'], true); ?></time></div>
				</li>
				<?php if ($kind === 'danger'): ?>
					<li class="is-failed">
						<span class="dot"><?php echo $this->Icon->svg('x'); ?></span>
						<div><b><?php echo $this->Status->label($r['etat']); ?> par l’hôtel</b>
							<?php if (!empty($r['date_reponse'])): ?><time><?php echo $this->Ui->date($r['date_reponse'], true); ?></time><?php endif; ?>
							<?php if (!empty($r['reponse'])): ?><p class="reply"><?php echo h($r['reponse']); ?></p><?php endif; ?>
						</div>
					</li>
				<?php else: ?>
					<li class="<?php echo $kind === 'ok' ? 'is-done' : 'is-current'; ?>">
						<span class="dot"><?php echo $this->Icon->svg($kind === 'ok' ? 'check' : 'clock'); ?></span>
						<div><b><?php echo $kind === 'ok' ? 'Confirmée par l’hôtel' : 'En attente de l’hôtel'; ?></b>
							<?php if ($kind === 'ok' && !empty($r['date_reponse'])): ?><time><?php echo $this->Ui->date($r['date_reponse'], true); ?></time><?php endif; ?>
							<?php if ($kind !== 'ok'): ?><small>L’hôtel confirme ou refuse depuis l’e-mail reçu.</small><?php endif; ?>
							<?php if (!empty($r['reponse'])): ?><p class="reply"><?php echo h($r['reponse']); ?></p><?php endif; ?>
						</div>
					</li>
					<li class="<?php echo $kind === 'ok' && $this->Ui->countdown($r['checkin']) === null ? 'is-done' : ''; ?>">
						<span class="dot"><?php echo $this->Icon->svg('bed-double'); ?></span>
						<div><b>Séjour</b><small><?php echo $this->Ui->dateRange($r['checkin'], $r['checkout']); ?></small></div>
					</li>
				<?php endif; ?>
			</ol>
		</section>

		<section class="ui-module" aria-labelledby="m-facts">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-facts"><span class="ui-module__count"><?php echo $this->Icon->svg('info'); ?></span>Informations</h2></div>
			<dl class="ui-dl">
				<?php if ($who !== ''): ?><div><dt>Demandeur</dt><dd><?php echo h($who); ?></dd></div><?php endif; ?>
				<div><dt>Chambre</dt><dd><?php echo h($reservation['Chambre']['nom'] ?? '—'); ?></dd></div>
				<div><dt>Site</dt><dd><?php echo h($reservation['Site']['site'] ?? '—'); ?></dd></div>
				<div><dt>N° d’ODM</dt><dd><?php echo h($r['num_odm'] ?: '—'); ?></dd></div>
				<?php if (!empty($r['confirmation'])): ?><div><dt>Confirmation</dt><dd><?php echo h($r['confirmation']); ?></dd></div><?php endif; ?>
				<div><dt>Demandé le</dt><dd><?php echo $this->Ui->date($r['created'], true); ?></dd></div>
			</dl>
		</section>
	</aside>
</div>
