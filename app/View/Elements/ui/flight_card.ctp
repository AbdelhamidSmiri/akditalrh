<?php
/**
 * Flight request as a boarding pass. One record, one card; same markup on every breakpoint.
 * Params: v (find('all') row with Volreservation, Site, User), url (view link),
 *         showUser (bool), showPrice (bool), search (pre-built haystack), kind (status kind)
 */
$f = $v['Volreservation'];
$from = $this->Ui->airport($f['depart']);
$to = $this->Ui->airport($f['destination']);
$kind = $this->Status->kind($f['etat']);
$who = !empty($showUser) ? trim(($v['User']['nom'] ?? '') . ' ' . ($v['User']['prenom'] ?? '')) : '';
$site = $v['Site']['site'] ?? '';
$hasReturn = !empty($f['date_retour']) && $f['date_retour'] !== $f['date_aller'];
?>
<li data-item data-status="<?php echo h($kind); ?>" data-search="<?php echo $search; ?>">
	<a class="trip<?php echo $kind === 'danger' ? ' trip--cancel' : ''; ?>" href="<?php echo $url; ?>">
		<div class="trip__head">
			<?php echo $this->Icon->svg('plane-takeoff', 'ui-ico--sm'); ?>
			<span class="who"><?php echo h($who !== '' ? $who : $site); ?></span>
			<?php if ($who !== '' && $site !== ''): ?><span>· <?php echo h($site); ?></span><?php endif; ?>
			<?php echo $this->Status->badge($f['etat']); ?>
		</div>
		<div class="trip__route">
			<div class="trip__city">
				<span class="trip__code"><?php echo h($from['code'] ?: $from['city']); ?></span>
				<span class="trip__name" title="<?php echo h($from['full']); ?>"><?php echo h($from['code'] ? $from['full'] : 'Départ'); ?></span>
			</div>
			<div class="trip__path" aria-hidden="true"><?php echo $this->Icon->svg('plane'); ?></div>
			<div class="trip__city">
				<span class="trip__code"><?php echo h($to['code'] ?: $to['city']); ?></span>
				<span class="trip__name" title="<?php echo h($to['full']); ?>"><?php echo h($to['code'] ? $to['full'] : 'Destination'); ?></span>
			</div>
		</div>
		<div class="trip__dates">
			<div><small>Aller</small><b><time datetime="<?php echo $this->Ui->iso($f['date_aller']); ?>"><?php echo $this->Ui->date($f['date_aller']) ?: '—'; ?></time></b></div>
			<div><small>Retour</small><b><?php echo $hasReturn ? '<time datetime="' . $this->Ui->iso($f['date_retour']) . '">' . $this->Ui->date($f['date_retour']) . '</time>' : 'Aller simple'; ?></b></div>
		</div>
		<?php if (!empty($f['message'])): ?>
			<p class="trip__note"><?php echo h($f['message']); ?></p>
		<?php endif; ?>
		<div class="trip__tear" aria-hidden="true"></div>
		<div class="trip__foot">
			<?php if (!empty($f['num_odm'])): ?><span class="ui-tag ui-tag--line">ODM <?php echo h($f['num_odm']); ?></span><?php endif; ?>
			<?php if ((string)$f['transfer'] === '1'): ?><span class="ui-tag ui-tag--outline"><?php echo $this->Icon->svg('car'); ?>Transfert</span><?php endif; ?>
			<?php if (!empty($showPrice) && !empty($f['prix_vol'])): ?><span class="ui-tag ui-tag--muted"><?php echo h($f['prix_vol']); ?> DH</span><?php endif; ?>
			<?php if (empty($f['num_odm']) && (string)$f['transfer'] !== '1' && !empty($f['created'])): ?><span>Demandé le <?php echo $this->Ui->date($f['created']); ?></span><?php endif; ?>
			<span class="go">Détails <?php echo $this->Icon->svg('arrow-right'); ?></span>
		</div>
	</a>
</li>
