<?php
/**
 * Fiche véhicule (Admin). Data: VoituresController::view() ($voiture with User). Contract and mileage
 * gauges come from FleetHelper::contract().
 */
$v = $voiture['Voiture'];
$u = $voiture['User'];
$c = $this->Fleet->contract($v);
$name = $this->Fleet->name($v['marque'], $v['modele']);
$lessor = strtoupper(trim((string)$v['ste_location']));
$this->assign('title', $name !== '' ? $name : 'Véhicule');
$this->set('pageSubtitle', trim($v['immatriculation'] . ($lessor !== '' ? ' · ' . $lessor : '') . (!empty($u['nom']) ? ' · ' . $u['nom'] : '')));
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $v['id']), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
	. $this->Form->postLink($this->Icon->svg('trash-2') . ' Supprimer', array('action' => 'delete', $v['id']), array('class' => 'ui-btn ui-btn--danger-ghost', 'escape' => false, 'confirm' => 'Supprimer le véhicule ' . $v['immatriculation'] . ' ? Cette action est définitive.'))
);
$kmMax = (int)$v['km'];
$kmNow = (int)$v['km_actuel'];
$monthsLeft = $c['days'] !== null && $c['days'] > 0 ? (int)ceil($c['days'] / 30.44) : 0;
$rentLeft = $monthsLeft * (float)$v['valeur_locative_ht'];
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au parc', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>

<div class="ui-detail">
	<div class="ui-detail__main">
		<article class="carhero carhero--<?php echo $c['kind']; ?>" aria-label="Véhicule">
			<div class="carhero__id">
				<span class="plate plate--lg"><?php echo $this->Fleet->plate($v['immatriculation']); ?></span>
				<span class="ui-tag ui-tag--<?php echo $c['kind']; ?>"><?php echo h($c['label']); ?></span>
			</div>
			<h2><?php echo h($name ?: '—'); ?></h2>
			<p class="carhero__meta">
				<?php if ($v['categorie_vr']): ?><span><?php echo $this->Icon->svg('car', 'ui-ico--sm'); ?><?php echo h($v['categorie_vr']); ?></span><?php endif; ?>
				<?php if ($lessor !== ''): ?><span><?php echo $this->Icon->svg('building-2', 'ui-ico--sm'); ?><?php echo h($lessor); ?></span><?php endif; ?>
				<?php if (!empty($u['nom'])): ?><span><?php echo $this->Icon->svg('user', 'ui-ico--sm'); ?><?php echo h($u['nom']); ?></span><?php endif; ?>
			</p>
		</article>

		<div class="carstats">
			<section class="ui-module carstat" aria-labelledby="m-contract">
				<div class="ui-module__head"><h2 class="ui-module__tab" id="m-contract"><span class="ui-module__count"><?php echo $this->Icon->svg('calendar-days'); ?></span>Contrat</h2></div>
				<div class="carstat__body">
					<?php if ($c['totalDays']): ?>
						<div class="carstat__big"><b><?php echo $c['timePct']; ?> %</b><span>du contrat écoulé</span></div>
						<span class="ui-bar ui-bar--lg ui-bar--<?php echo $c['kind']; ?>"><span style="width: <?php echo min(100, $c['timePct']); ?>%"></span></span>
						<div class="carstat__ends">
							<span><small>Livraison</small><?php echo $this->Ui->date($v['livraison'], true); ?></span>
							<span><small>Fin</small><?php echo $this->Ui->date($v['fin_contrat'], true); ?></span>
						</div>
						<p class="carstat__note carstat__note--<?php echo $c['kind']; ?>"><?php echo $this->Icon->svg($c['state'] === 'expired' ? 'circle-alert' : 'clock', 'ui-ico--sm'); ?>
							<?php if ($c['state'] === 'expired'): ?>Contrat terminé depuis <?php echo $this->Fleet->span(-$c['days']); ?> : à renouveler ou à restituer.
							<?php else: ?>Reste <?php echo $this->Fleet->span($c['days']); ?><?php echo $rentLeft > 0 ? ', soit environ ' . $this->Fleet->money($rentLeft) . ' HT de loyers' : ''; ?>.<?php endif; ?>
						</p>
					<?php else: ?>
						<p class="ui-empty-line"><?php echo $this->Icon->svg('calendar-x', 'ui-ico--sm'); ?> Dates de livraison ou de fin non renseignées.
							<?php echo $this->Html->link('Compléter', array('action' => 'edit', $v['id'])); ?></p>
					<?php endif; ?>
				</div>
			</section>

			<section class="ui-module carstat" aria-labelledby="m-km">
				<div class="ui-module__head"><h2 class="ui-module__tab" id="m-km"><span class="ui-module__count"><?php echo $this->Icon->svg('fuel'); ?></span>Kilométrage</h2></div>
				<div class="carstat__body">
					<?php if ($kmMax > 0): $kKind = $c['kmPct'] > 100 ? 'danger' : ($c['overKm'] > 0 ? 'progress' : 'ok'); ?>
						<div class="carstat__big"><b><?php echo $this->Fleet->num($kmNow); ?></b><span>km sur <?php echo $this->Fleet->num($kmMax, 'km'); ?> inclus</span></div>
						<span class="ui-bar ui-bar--lg ui-bar--<?php echo $kKind; ?>"><span style="width: <?php echo min(100, $c['kmPct']); ?>%"></span>
							<?php if ($c['timePct'] > 0 && $c['timePct'] < 100): ?><i class="ui-bar__mark" style="left: <?php echo $c['timePct']; ?>%" title="Temps écoulé"></i><?php endif; ?></span>
						<div class="carstat__ends">
							<span><small>Forfait consommé</small><?php echo $c['kmPct']; ?> %</span>
							<span><small><?php echo $c['kmLeft'] >= 0 ? 'Reste' : 'Dépassé de'; ?></small><?php echo $this->Fleet->num(abs((int)$c['kmLeft']), 'km'); ?></span>
						</div>
						<?php if ($c['kmProjected'] !== null): ?>
							<p class="carstat__note carstat__note--<?php echo $c['overKm'] > 0 ? 'progress' : 'ok'; ?>"><?php echo $this->Icon->svg($c['overKm'] > 0 ? 'triangle-alert' : 'circle-check', 'ui-ico--sm'); ?>
								<?php if ($c['overKm'] > 0): ?>
									Au rythme actuel : <?php echo $this->Fleet->num($c['kmProjected'], 'km'); ?> en fin de contrat, soit <?php echo $this->Fleet->num($c['overKm'], 'km'); ?> en trop<?php echo $c['overCost'] > 0 ? ' (environ ' . $this->Fleet->money($c['overCost']) . ' TTC)' : ''; ?>.
								<?php else: ?>
									Au rythme actuel : <?php echo $this->Fleet->num($c['kmProjected'], 'km'); ?> en fin de contrat, dans le forfait.
								<?php endif; ?>
							</p>
						<?php endif; ?>
					<?php else: ?>
						<div class="carstat__big"><b><?php echo $this->Fleet->num($kmNow ?: null); ?></b><span>km au compteur</span></div>
						<p class="ui-empty-line"><?php echo $this->Icon->svg('info', 'ui-ico--sm'); ?> Forfait kilométrique non renseigné.</p>
					<?php endif; ?>
				</div>
			</section>
		</div>
	</div>

	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-who">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-who"><span class="ui-module__count"><?php echo $this->Icon->svg('user'); ?></span>Collaborateur</h2></div>
			<?php if (!empty($u['id'])): ?>
				<a class="person person--flat" href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'view', $u['id'])); ?>">
					<span class="ui-avatar ui-avatar--lg"><?php echo $this->Ui->initials($u['nom'], $u['prenom'] ?? ''); ?></span>
					<span class="person__main"><b><?php echo h(trim($u['nom'] . ' ' . ($u['prenom'] ?? ''))); ?></b><small><?php echo h(trim(($u['poste'] ?? '') . (!empty($u['direction']) ? ' · ' . $u['direction'] : '')) ?: 'Voir le profil'); ?></small></span>
					<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
				</a>
			<?php else: ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('user', 'ui-ico--sm'); ?> Aucun collaborateur attribué.</p>
			<?php endif; ?>
		</section>
		<section class="ui-module" aria-labelledby="m-info">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-info"><span class="ui-module__count"><?php echo $this->Icon->svg('receipt'); ?></span>Conditions</h2></div>
			<dl class="ui-dl">
				<div><dt>Loyer mensuel</dt><dd><?php echo $this->Fleet->money($v['valeur_locative_ht']); ?> HT</dd></div>
				<div><dt>Durée</dt><dd><?php echo $v['duree_mois'] ? (int)$v['duree_mois'] . ' mois' : '—'; ?></dd></div>
				<div><dt>Km suppl.</dt><dd><?php echo $v['cout_km_suplm_ttc'] !== null && $v['cout_km_suplm_ttc'] !== '' ? $this->Fleet->money($v['cout_km_suplm_ttc']) . ' TTC / km' : '—'; ?></dd></div>
				<div><dt>Pneus inclus</dt><dd><?php echo $v['nbr_pneus'] !== null && $v['nbr_pneus'] !== '' ? (int)$v['nbr_pneus'] : '—'; ?></dd></div>
				<div><dt>Service Link</dt><dd><?php echo h($v['service_link'] ?: '—'); ?></dd></div>
				<div><dt>Ajouté le</dt><dd><?php echo $this->Ui->date($v['created'], true) ?: '—'; ?></dd></div>
			</dl>
		</section>
	</aside>
</div>
