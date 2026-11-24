<?php
/**
 * Parc automobile (Admin). Data: VoituresController::index() (unchanged). Most urgent contracts first.
 * Table on desktop, vehicle cards on phones; search, contract-state chips and lessor chips.
 */
$this->assign('title', 'Parc automobile');
$this->set('pageSubtitle', 'Suivez les contrats de location, leurs échéances et le kilométrage de chaque véhicule.');
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('calendar-days') . ' Calendrier des contrats', array('action' => 'calendrier'), array('class' => 'ui-btn ui-btn--secondary', 'escape' => false))
	. $this->Html->link($this->Icon->svg('plus') . ' Nouveau véhicule', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
);
$slug = function ($s) { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string)$s)), '-'); };

$rows = array();
$count = array('expired' => 0, 'soon' => 0, 'active' => 0, 'unknown' => 0);
$lessors = array();
$rent = 0.0;
foreach ($voitures as $row) {
	$v = $row['Voiture'];
	$c = $this->Fleet->contract($v);
	$count[$c['state']]++;
	$l = strtoupper(trim((string)$v['ste_location']));
	if ($l !== '') {
		$lessors[$l] = isset($lessors[$l]) ? $lessors[$l] + 1 : 1;
	}
	if ($c['state'] !== 'expired') {
		$rent += (float)$v['valeur_locative_ht'];
	}
	$rows[] = array('row' => $row, 'c' => $c, 'lessor' => $l);
}
arsort($lessors);
$rank = array('expired' => 0, 'soon' => 1, 'active' => 2, 'unknown' => 3);
usort($rows, function ($a, $b) use ($rank) {
	$r = $rank[$a['c']['state']] - $rank[$b['c']['state']];
	return $r ?: strcmp((string)$a['row']['Voiture']['fin_contrat'], (string)$b['row']['Voiture']['fin_contrat']);
});
$total = count($rows);

$bar = function ($pct, $kind) {
	return '<span class="ui-bar ui-bar--' . $kind . '" role="img" aria-label="' . (int)$pct . ' %"><span style="width:' . max(0, min(100, (int)$pct)) . '%"></span></span>';
};
?>
<section class="ui-module appt-figs" aria-label="Synthèse">
	<div class="ui-figs">
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--muted"></span>Véhicules</span><span class="ui-fig__num"><?php echo $total; ?></span><span class="ui-fig__note"><?php echo count($lessors); ?> société<?php echo count($lessors) > 1 ? 's' : ''; ?> de location</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--danger"></span>Contrats expirés</span><span class="ui-fig__num"><?php echo $count['expired']; ?></span><span class="ui-fig__note">à renouveler ou restituer</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--warn"></span>Fin sous 90 jours</span><span class="ui-fig__num"><?php echo $count['soon']; ?></span><span class="ui-fig__note">à anticiper</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--ok"></span>Loyers mensuels</span><span class="ui-fig__num ui-fig__num--money"><?php echo $this->Fleet->money(round($rent), ''); ?></span><span class="ui-fig__note">MAD HT, contrats en cours</span></div>
	</div>
</section>

<div class="ui-list" data-list data-present="table" data-noun="véhicule">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Immatriculation, modèle, collaborateur…" autocomplete="off" enterkeyhint="search">
		</label>
		<?php if ($total): ?>
			<div class="ui-chips" role="group" aria-label="Filtrer">
				<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Tous <span class="n"><?php echo $total; ?></span></button>
				<?php foreach (array('expired' => 'Expirés', 'soon' => 'Fin sous 90 j', 'active' => 'En cours') as $k => $label): if (!$count[$k]) continue; ?>
					<button type="button" class="ui-chip" data-list-status="<?php echo $k; ?>" aria-pressed="false"><?php echo $label; ?> <span class="n"><?php echo $count[$k]; ?></span></button>
				<?php endforeach; ?>
				<?php if (count($lessors) > 1) foreach ($lessors as $l => $n): ?>
					<button type="button" class="ui-chip" data-list-status="<?php echo h($slug($l)); ?>" aria-pressed="false"><?php echo h($l); ?> <span class="n"><?php echo $n; ?></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo $total; ?> véhicules</span>
	</div>

	<?php if (!$total): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('car'); ?>
			<b>Aucun véhicule</b>
			<p>Ajoutez les voitures de fonction et de service pour suivre leurs contrats et leur kilométrage.</p>
			<?php echo $this->Html->link($this->Icon->svg('plus') . ' Nouveau véhicule', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
		</div>
	<?php else: ?>
		<div class="ui-table-wrap">
			<table class="ui-table ui-table--fleet">
				<thead>
					<tr><th>Véhicule</th><th>Collaborateur</th><th>Contrat</th><th>Kilométrage</th><th class="num">Loyer HT</th><th class="actions"><span class="sr-only">Actions</span></th></tr>
				</thead>
				<tbody>
					<?php foreach ($rows as $r): $v = $r['row']['Voiture']; $u = $r['row']['User']; $c = $r['c'];
						$name = $this->Fleet->name($v['marque'], $v['modele']);
						$search = $this->Ui->searchText(array($v['immatriculation'], $v['marque'], $v['modele'], $u['nom'] ?? '', $r['lessor'], $v['categorie_vr']));
					?>
						<tr data-item data-status="<?php echo $c['state']; ?>" data-tags="<?php echo h($slug($r['lessor'])); ?>" data-search="<?php echo $search; ?>">
							<td>
								<a class="car-cell" href="<?php echo $this->Html->url(array('action' => 'view', $v['id'])); ?>">
									<span class="plate"><?php echo $this->Fleet->plate($v['immatriculation']); ?></span>
									<span><b title="<?php echo h($name); ?>"><?php echo h($name); ?></b><small><?php echo h(implode(' · ', array_filter(array($r['lessor'], $v['categorie_vr'])))); ?></small></span>
								</a>
							</td>
							<td><?php echo !empty($u['id']) ? '<span class="person-inline"><span class="ui-avatar">' . $this->Ui->initials($u['nom'], '') . '</span>' . h($u['nom']) . '</span>' : '<span class="muted">Non attribué</span>'; ?></td>
							<td class="fleet-gauge">
								<span class="fleet-gauge__top"><span class="ui-tag ui-tag--<?php echo $c['kind']; ?>"><?php echo h($c['label']); ?></span></span>
								<?php echo $c['totalDays'] ? $bar($c['timePct'], $c['kind']) : ''; ?>
								<small><?php echo $v['fin_contrat'] ? 'Fin le ' . $this->Ui->date($v['fin_contrat'], true) : 'Date de fin non renseignée'; ?></small>
							</td>
							<td class="fleet-gauge">
								<?php if ((int)$v['km'] > 0): ?>
									<span class="fleet-gauge__top"><b><?php echo $this->Fleet->num($v['km_actuel']); ?></b> / <?php echo $this->Fleet->num($v['km'], 'km'); ?></span>
									<?php echo $bar($c['kmPct'], $c['kmPct'] > 100 ? 'danger' : ($c['overKm'] > 0 ? 'progress' : 'ok')); ?>
									<small class="<?php echo $c['overKm'] > 0 ? 'is-warn' : ''; ?>"><?php echo $c['overKm'] > 0 ? '+' . $this->Fleet->num($c['overKm'], 'km') . ' prévus' : $c['kmPct'] . ' % du forfait'; ?></small>
								<?php else: ?>
									<span class="muted"><?php echo $this->Fleet->num($v['km_actuel'] ?: null, 'km'); ?></span>
								<?php endif; ?>
							</td>
							<td class="num"><?php echo $this->Fleet->money($v['valeur_locative_ht']); ?></td>
							<td class="actions">
								<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $v['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
								<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $v['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer le véhicule ' . $v['immatriculation'] . ' ? Cette action est définitive.')); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<ul class="ui-cards">
			<?php foreach ($rows as $r): $v = $r['row']['Voiture']; $u = $r['row']['User']; $c = $r['c'];
				$search = $this->Ui->searchText(array($v['immatriculation'], $v['marque'], $v['modele'], $u['nom'] ?? '', $r['lessor'], $v['categorie_vr']));
			?>
				<li data-item data-status="<?php echo $c['state']; ?>" data-tags="<?php echo h($slug($r['lessor'])); ?>" data-search="<?php echo $search; ?>">
					<a class="car" href="<?php echo $this->Html->url(array('action' => 'view', $v['id'])); ?>">
						<span class="car__top">
							<span class="plate"><?php echo $this->Fleet->plate($v['immatriculation']); ?></span>
							<span class="ui-tag ui-tag--<?php echo $c['kind']; ?>"><?php echo h($c['label']); ?></span>
						</span>
						<b class="car__name"><?php echo h($this->Fleet->name($v['marque'], $v['modele'])); ?></b>
						<span class="car__who"><?php echo $this->Icon->svg('user', 'ui-ico--sm'); ?><?php echo h($u['nom'] ?? 'Non attribué'); ?><?php if ($r['lessor']): ?> · <?php echo h($r['lessor']); ?><?php endif; ?></span>
						<span class="car__gauges">
							<span>
								<small>Contrat<?php echo $v['fin_contrat'] ? ' · fin ' . $this->Ui->date($v['fin_contrat'], true) : ''; ?></small>
								<?php echo $bar($c['timePct'], $c['kind']); ?>
							</span>
							<?php if ((int)$v['km'] > 0): ?>
								<span>
									<small><?php echo $this->Fleet->num($v['km_actuel']); ?> / <?php echo $this->Fleet->num($v['km'], 'km'); ?></small>
									<?php echo $bar($c['kmPct'], $c['kmPct'] > 100 ? 'danger' : ($c['overKm'] > 0 ? 'progress' : 'ok')); ?>
								</span>
							<?php endif; ?>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucun véhicule trouvé</b>
			<p>Aucun véhicule ne correspond à cette recherche ou à ce filtre.</p>
		</div>
	<?php endif; ?>
</div>
