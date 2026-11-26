<?php
/**
 * Dashboard: welcome hero + next trip, KPI cards, work lists, activity.
 * Data from UsersController::dashboard() (unchanged): $data, $statistique, $isAdmin.
 */
$isAdmin = !empty($isAdmin);
$data = isset($data) ? $data : array();

$billetsList = array('controller' => 'volreservations', 'action' => $isAdmin ? 'index' : 'agent_index');
$hotelsList = array('controller' => 'reservations', 'action' => $isAdmin ? 'index' : 'agent_index');

$today = strtotime('today');
$pending = array();
$upcoming = array();
$stays = array();
$next = null;
$counts = array('vol' => 0, 'hotel' => 0);
$pendingCounts = array('vol' => 0, 'hotel' => 0);

foreach ($data as $item) {
	$kindKey = $item['controller'] === 'reservations' ? 'hotel' : 'vol';
	$counts[$kindKey]++;
	$status = $this->Status->kind($item['status']);
	if ($status === 'progress') {
		$pending[] = $item;
		$pendingCounts[$kindKey]++;
	}
	list($start) = $this->Ui->range($item['dates']);
	$ts = $this->Ui->ts($start);
	if ($ts !== null && $ts >= $today && $status !== 'danger') {
		$item['_start'] = $ts;
		if ($kindKey === 'hotel') {
			$stays[] = $item;
		} else {
			$upcoming[] = $item;
		}
		if ($next === null || $ts < $next['_start']) {
			$next = $item;
		}
	}
}
$byStart = function ($a, $b) {
	return $a['_start'] - $b['_start'];
};
usort($upcoming, $byStart);
usort($stays, $byStart);
$upcoming = array_slice($upcoming, 0, 5);
$stays = array_slice($stays, 0, 5);
$recent = array_slice($data, 0, 7);
$pendingShown = array_slice($pending, 0, 8);

$firstName = trim((string)AuthComponent::user('prenom')) !== '' ? AuthComponent::user('prenom') : AuthComponent::user('nom');
$nPending = count($pending);
$nUpcoming = count($upcoming) + count($stays);
if ($isAdmin) {
	$summary = $nPending ? sprintf('%d demande%s en attente de traitement dans le groupe.', $nPending, $nPending > 1 ? 's' : '') : 'Aucune demande en attente dans le groupe.';
} else {
	$parts = array();
	$parts[] = $nPending ? sprintf('%d demande%s en cours', $nPending, $nPending > 1 ? 's' : '') : 'aucune demande en attente';
	$parts[] = $nUpcoming ? sprintf('%d voyage%s à venir', $nUpcoming, $nUpcoming > 1 ? 's' : '') : 'aucun voyage prévu';
	$summary = 'Vous avez ' . implode(' et ', $parts) . '.';
}

$this->assign('title', 'Tableau de bord');
$this->assign('bodyClass', 'page-dash');

$tab = function ($id, $label, $count = null, $icon = null) {
	$cell = $count !== null
		? '<span class="ui-module__count' . ($count === 0 ? ' ui-module__count--quiet' : '') . '">' . (int)$count . '</span>'
		: '<span class="ui-module__count">' . $this->Icon->svg($icon) . '</span>';
	return '<h2 class="ui-module__tab" id="' . $id . '">' . $cell . h($label) . '</h2>';
};
$opaque = function ($item) {
	return $item['controller'] === 'reservations'
		? $this->SecureId->encode('reservation', $item['id'])
		: $this->SecureId->encode('volreservation', $item['id']);
};
?>
<div class="dash">

	<section class="dash-hero" aria-labelledby="dash-hello">
		<div class="dash-hero__copy">
			<p class="dash-hero__date"><?php echo $this->Ui->longDate(); ?></p>
			<h2 id="dash-hello">Bonjour, <?php echo h($firstName); ?></h2>
			<p class="dash-hero__lead"><?php echo h($summary); ?></p>
			<div class="dash-hero__actions">
				<?php echo $this->Html->link($this->Icon->svg('plane') . ' Demander un billet', array('controller' => 'volreservations', 'action' => 'add'), array('class' => 'ui-btn dash-btn dash-btn--solid', 'escape' => false)); ?>
				<?php echo $this->Html->link($this->Icon->svg('bed-double') . ' Réserver un hôtel', array('controller' => 'reservations', 'action' => 'add'), array('class' => 'ui-btn dash-btn dash-btn--ghost', 'escape' => false)); ?>
			</div>
		</div>

		<?php if ($next):
			$isHotel = $next['controller'] === 'reservations';
			list($s, $e) = $this->Ui->range($next['dates']);
			$from = $to = null;
			if (!$isHotel) {
				$p = array_map('trim', explode('->', $next['detail']));
				$from = $this->Ui->airport($p[0] ?? '');
				$to = $this->Ui->airport($p[1] ?? '');
			}
		?>
			<a class="dash-next" href="<?php echo $this->Html->url(array('controller' => $next['controller'], 'action' => 'view', $opaque($next))); ?>">
				<span class="dash-next__top">
					<span><?php echo $this->Icon->svg($isHotel ? 'bed-double' : 'plane-takeoff', 'ui-ico--sm'); ?> <?php echo $isHotel ? 'Prochain séjour' : 'Prochain départ'; ?></span>
					<?php echo $this->Status->badge($next['status']); ?>
				</span>
				<?php if ($isHotel): ?>
					<span class="dash-next__hotel"><?php echo h($next['detail']); ?></span>
				<?php else: ?>
					<span class="dash-next__route">
						<b><?php echo h($from['code'] ?: $from['city']); ?></b>
						<span class="dash-next__path" aria-hidden="true"><?php echo $this->Icon->svg('plane'); ?></span>
						<b><?php echo h($to['code'] ?: $to['city']); ?></b>
					</span>
					<span class="dash-next__cities"><span><?php echo h($from['city']); ?></span><span><?php echo h($to['city']); ?></span></span>
				<?php endif; ?>
				<span class="dash-next__foot">
					<span><?php echo $this->Ui->dateRange($s, $e); ?></span>
					<span class="dash-next__count"><?php echo h($this->Ui->countdown($s)); ?></span>
				</span>
			</a>
		<?php else: ?>
			<div class="dash-next dash-next--empty">
				<span class="dash-next__top"><span><?php echo $this->Icon->svg('plane-takeoff', 'ui-ico--sm'); ?> Prochain départ</span></span>
				<span class="dash-next__hotel">Aucun voyage prévu</span>
				<span class="dash-next__foot"><span>Vos prochains vols et séjours apparaîtront ici.</span></span>
			</div>
		<?php endif; ?>
	</section>

	<section class="dash-kpis" aria-label="Synthèse">
		<a class="kpi" href="<?php echo $this->Html->url($billetsList); ?>">
			<span class="kpi__ico kpi__ico--warn"><?php echo $this->Icon->svg('clock'); ?></span>
			<span class="kpi__num"><?php echo (int)$statistique['en_cours']; ?></span>
			<span class="kpi__label">Demandes en cours</span>
			<span class="kpi__note"><?php echo $pendingCounts['vol']; ?> billets · <?php echo $pendingCounts['hotel']; ?> hôtels</span>
		</a>
		<a class="kpi" href="<?php echo $this->Html->url($billetsList); ?>">
			<span class="kpi__ico kpi__ico--blue"><?php echo $this->Icon->svg('ticket'); ?></span>
			<span class="kpi__num"><?php echo (int)$statistique['vols']; ?></span>
			<span class="kpi__label">Billets émis</span>
			<span class="kpi__note">sur <?php echo $counts['vol']; ?> demande<?php echo $counts['vol'] > 1 ? 's' : ''; ?></span>
		</a>
		<a class="kpi" href="<?php echo $this->Html->url($hotelsList); ?>">
			<span class="kpi__ico kpi__ico--ok"><?php echo $this->Icon->svg('bed-double'); ?></span>
			<span class="kpi__num"><?php echo (int)$statistique['hotels']; ?></span>
			<span class="kpi__label">Hôtels confirmés</span>
			<span class="kpi__note">sur <?php echo $counts['hotel']; ?> demande<?php echo $counts['hotel'] > 1 ? 's' : ''; ?></span>
		</a>
		<div class="kpi kpi--total">
			<span class="kpi__ico"><?php echo $this->Icon->svg('layout-grid'); ?></span>
			<span class="kpi__num"><?php echo count($data); ?></span>
			<span class="kpi__label"><?php echo $isAdmin ? 'Demandes au total' : 'Mes demandes'; ?></span>
			<span class="kpi__note"><?php echo $isAdmin ? 'Tous collaborateurs' : 'Billets et hôtels'; ?></span>
		</div>
	</section>

	<div class="dash__col dash__col--main">
		<section class="ui-module dash__pending" aria-labelledby="mod-pending">
			<div class="ui-module__head">
				<?php echo $tab('mod-pending', 'À traiter', count($pending)); ?>
				<?php echo $this->Html->link('Tout voir ' . $this->Icon->svg('chevron-right', 'ui-ico--sm'), $billetsList, array('class' => 'ui-module__more', 'escape' => false)); ?>
			</div>
			<?php if (!empty($pending)): ?>
				<div class="dash__toolbar">
					<div class="ui-chips" data-filter-scope=".dash [data-filterable]" role="group" aria-label="Filtrer par type de demande">
						<button type="button" class="ui-chip" data-filter="all" aria-pressed="true">Tout <span class="n"><?php echo count($pending); ?></span></button>
						<button type="button" class="ui-chip" data-filter="vol" aria-pressed="false"><?php echo $this->Icon->svg('plane', 'ui-ico--sm'); ?>Billets <span class="n"><?php echo $pendingCounts['vol']; ?></span></button>
						<button type="button" class="ui-chip" data-filter="hotel" aria-pressed="false"><?php echo $this->Icon->svg('bed-double', 'ui-ico--sm'); ?>Hôtels <span class="n"><?php echo $pendingCounts['hotel']; ?></span></button>
					</div>
				</div>
				<ul class="ui-rows ui-enter" data-filterable>
					<?php foreach ($pendingShown as $item) {
						echo $this->element('ui/request_row', array('item' => $item));
					} ?>
					<li data-filter-empty hidden><p class="ui-empty-line">Aucune demande de ce type en attente.</p></li>
				</ul>
			<?php else: ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('list-checks', 'ui-ico--sm'); ?> Rien en attente : toutes les demandes ont reçu une réponse.</p>
			<?php endif; ?>
		</section>

		<div class="dash__pair">
			<section class="ui-module dash__upcoming" aria-labelledby="mod-upcoming">
				<div class="ui-module__head">
					<?php echo $tab('mod-upcoming', 'Prochains vols', count($upcoming)); ?>
					<?php echo $this->Html->link('Billets ' . $this->Icon->svg('chevron-right', 'ui-ico--sm'), $billetsList, array('class' => 'ui-module__more', 'escape' => false)); ?>
				</div>
				<?php if (!empty($upcoming)): ?>
					<ul class="ui-rows" data-filterable>
						<?php foreach ($upcoming as $item) {
							echo $this->element('ui/request_row', array('item' => $item));
						} ?>
					</ul>
				<?php else: ?>
					<p class="ui-empty-line"><?php echo $this->Icon->svg('plane-takeoff', 'ui-ico--sm'); ?> Aucun vol prévu.</p>
				<?php endif; ?>
			</section>

			<section class="ui-module dash__stays" aria-labelledby="mod-stays">
				<div class="ui-module__head">
					<?php echo $tab('mod-stays', 'Hébergements', count($stays)); ?>
					<?php echo $this->Html->link('Hôtels ' . $this->Icon->svg('chevron-right', 'ui-ico--sm'), $hotelsList, array('class' => 'ui-module__more', 'escape' => false)); ?>
				</div>
				<?php if (!empty($stays)): ?>
					<ul class="ui-rows" data-filterable>
						<?php foreach ($stays as $item) {
							echo $this->element('ui/request_row', array('item' => $item));
						} ?>
					</ul>
				<?php else: ?>
					<p class="ui-empty-line"><?php echo $this->Icon->svg('bed-double', 'ui-ico--sm'); ?> Aucun séjour à venir.</p>
				<?php endif; ?>
			</section>
		</div>
	</div>

	<div class="dash__col dash__col--side">
		<?php if ($isAdmin): ?>
			<section class="ui-module dash__quick" aria-labelledby="mod-quick">
				<div class="ui-module__head"><?php echo $tab('mod-quick', 'Gestion', null, 'layout-grid'); ?></div>
				<ul class="ui-links">
					<li><a href="<?php echo $this->Html->url(array('controller' => 'voitures', 'action' => 'index')); ?>"><?php echo $this->Icon->svg('car'); ?> Parc automobile <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?></a></li>
					<li><a href="<?php echo $this->Html->url(array('controller' => 'appartements', 'action' => 'index')); ?>"><?php echo $this->Icon->svg('building-2'); ?> Appartements <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?></a></li>
					<li><a href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'index')); ?>"><?php echo $this->Icon->svg('users'); ?> Utilisateurs <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?></a></li>
					<li><a href="<?php echo $this->Html->url(array('controller' => 'hotels', 'action' => 'index')); ?>"><?php echo $this->Icon->svg('hotel'); ?> Hôtels conventionnés <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?></a></li>
				</ul>
			</section>
		<?php endif; ?>

		<section class="ui-module dash__activity" aria-labelledby="mod-activity">
			<div class="ui-module__head"><?php echo $tab('mod-activity', 'Activité récente', count($recent)); ?></div>
			<?php if (!empty($recent)): ?>
				<ol class="ui-timeline" data-filterable>
					<?php foreach ($recent as $item):
						$kind = $this->Status->kind($item['status']);
						$isHotel = $item['controller'] === 'reservations';
						$label = $isHotel ? $item['detail'] : str_replace('->', '→', $item['detail']);
					?>
						<li data-kind="<?php echo $isHotel ? 'hotel' : 'vol'; ?>">
							<time datetime="<?php echo $this->Ui->iso($item['created']); ?>"><?php echo $this->Ui->ago($item['created']); ?></time>
							<span class="pin is-<?php echo h($kind); ?>" aria-hidden="true"></span>
							<span class="txt">
								<?php echo $this->Html->link($label, array('controller' => $item['controller'], 'action' => 'view', $opaque($item))); ?>
								<span><?php echo h($item['type']); ?> · <?php echo $this->Status->label($item['status']); ?></span>
							</span>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php else: ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('inbox', 'ui-ico--sm'); ?> Aucune activité pour l’instant.</p>
			<?php endif; ?>
		</section>
	</div>
</div>
