<?php
/**
 * Hotel stay as a photo card. Params: r (Reservation row), url, hotelName, image (URL or null),
 * showUser (bool), search (haystack)
 */
$res = $r['Reservation'];
$kind = $this->Status->kind($res['etat']);
$nights = $this->Ui->nights($res['checkin'], $res['checkout']);
$countdown = $kind !== 'danger' ? $this->Ui->countdown($res['checkin']) : null;
$who = !empty($showUser) ? trim(($r['User']['nom'] ?? '') . ' ' . ($r['User']['prenom'] ?? '')) : '';
?>
<li data-item data-status="<?php echo h($kind); ?>" data-search="<?php echo $search; ?>">
	<a class="stay" href="<?php echo $url; ?>">
		<div class="stay__media<?php echo $image ? '' : ' stay__media--empty'; ?>">
			<?php if ($image): ?>
				<img src="<?php echo $image; ?>" alt="" loading="lazy" decoding="async">
			<?php else: ?>
				<?php echo $this->Icon->svg('hotel'); ?>
			<?php endif; ?>
			<div class="stay__badges">
				<?php echo $this->Status->badge($res['etat']); ?>
				<?php if ($countdown): ?><span class="ui-tag ui-tag--ink"><?php echo h($countdown); ?></span><?php endif; ?>
			</div>
		</div>
		<div class="stay__body">
			<h3 class="stay__name"><?php echo h($hotelName !== '' ? $hotelName : 'Hôtel'); ?></h3>
			<div class="stay__room">
				<?php if (!empty($r['Chambre']['nom'])): ?><span><?php echo h($r['Chambre']['nom']); ?></span><?php endif; ?>
				<?php if (!empty($r['Site']['site'])): ?><span>· <?php echo h($r['Site']['site']); ?></span><?php endif; ?>
				<?php if ($who !== ''): ?><span>· <?php echo h($who); ?></span><?php endif; ?>
			</div>
		</div>
		<div class="stay__dates">
			<div><small>Arrivée</small><b><time datetime="<?php echo $this->Ui->iso($res['checkin']); ?>"><?php echo $this->Ui->date($res['checkin']) ?: '—'; ?></time></b></div>
			<div class="stay__nights"><?php echo $this->Icon->svg('moon'); ?><?php echo $nights; ?> nuit<?php echo $nights > 1 ? 's' : ''; ?></div>
			<div><small>Départ</small><b><time datetime="<?php echo $this->Ui->iso($res['checkout']); ?>"><?php echo $this->Ui->date($res['checkout']) ?: '—'; ?></time></b></div>
		</div>
		<div class="stay__foot">
			<?php if (!empty($res['num_odm'])): ?><span class="ui-tag ui-tag--line">ODM <?php echo h($res['num_odm']); ?></span><?php endif; ?>
			<span>Demandé le <?php echo $this->Ui->date($res['created']); ?></span>
			<span class="go">Détails <?php echo $this->Icon->svg('arrow-right'); ?></span>
		</div>
	</a>
	<?php if (!empty($editUrl)): ?>
		<div class="ui-card-actions"><a class="ui-act" href="<?php echo $editUrl; ?>"><?php echo $this->Icon->svg('pencil'); ?> Modifier la demande</a></div>
	<?php endif; ?>
</li>
