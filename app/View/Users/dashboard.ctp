<?php
/**
 * Dashboard: reference screen of the redesign.
 * Data from UsersController::dashboard() (unchanged): $data, $statistique, $isAdmin.
 * Everything below is presentation only.
 */
$isAdmin = !empty($isAdmin);
$data = isset($data) ? $data : array();

$billetsList = array('controller' => 'volreservations', 'action' => $isAdmin ? 'index' : 'agent_index');
$hotelsList = array('controller' => 'reservations', 'action' => $isAdmin ? 'index' : 'agent_index');

$today = strtotime('today');
$pending = array();
$upcoming = array();
$stays = array();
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
	}
}
$byStart = function ($a, $b) {
	return $a['_start'] - $b['_start'];
};
usort($upcoming, $byStart);
usort($stays, $byStart);
$upcoming = array_slice($upcoming, 0, 6);
$stays = array_slice($stays, 0, 6);
$recent = array_slice($data, 0, 8);
$pendingShown = array_slice($pending, 0, 8);

$this->assign('title', 'Tableau de bord');
$this->assign('bodyClass', 'page-dash');

/* Module tab: the filled blue cell carries a live count (or the module icon when there is no count). */
$tab = function ($id, $label, $count = null, $icon = null) {
	$cell = $count !== null
		? '<span class="ui-module__count' . ($count === 0 ? ' ui-module__count--quiet' : '') . '">' . (int)$count . '</span>'
		: '<span class="ui-module__count">' . $this->Icon->svg($icon) . '</span>';
	return '<h2 class="ui-module__tab" id="' . $id . '">' . $cell . h($label) . '</h2>';
};
?>
<div class="dash">

	<section class="ui-module dash__figs" aria-label="Synthèse">
		<div class="ui-figs">
			<a class="ui-fig" href="<?php echo $this->Html->url($billetsList); ?>">
				<span class="ui-fig__label"><span class="dot dot--warn"></span>Demandes en cours</span>
				<span class="ui-fig__num"><?php echo (int)$statistique['en_cours']; ?></span>
				<span class="ui-fig__note"><?php echo $pendingCounts['vol']; ?> billets · <?php echo $pendingCounts['hotel']; ?> hôtels</span>
			</a>
			<a class="ui-fig" href="<?php echo $this->Html->url($billetsList); ?>">
				<span class="ui-fig__label"><span class="dot dot--ok"></span>Billets validés</span>
				<span class="ui-fig__num"><?php echo (int)$statistique['vols']; ?></span>
				<span class="ui-fig__note">sur <?php echo $counts['vol']; ?> demandes</span>
			</a>
			<a class="ui-fig" href="<?php echo $this->Html->url($hotelsList); ?>">
				<span class="ui-fig__label"><span class="dot dot--ok"></span>Hôtels confirmés</span>
				<span class="ui-fig__num"><?php echo (int)$statistique['hotels']; ?></span>
				<span class="ui-fig__note">sur <?php echo $counts['hotel']; ?> demandes</span>
			</a>
			<div class="ui-fig ui-fig--total">
				<span class="ui-fig__label"><span class="dot dot--muted"></span><?php echo $isAdmin ? 'Demandes au total' : 'Mes demandes'; ?></span>
				<span class="ui-fig__num"><?php echo count($data); ?></span>
				<span class="ui-fig__note"><?php echo $isAdmin ? 'Tous collaborateurs' : 'Billets et hôtels'; ?></span>
			</div>
		</div>
		<div class="dash__toolbar">
			<div class="ui-chips" data-filter-scope=".dash [data-filterable]" role="group" aria-label="Filtrer par type de demande">
				<button type="button" class="ui-chip" data-filter="all" aria-pressed="true">Tout <span class="n"><?php echo count($data); ?></span></button>
				<button type="button" class="ui-chip" data-filter="vol" aria-pressed="false"><?php echo $this->Icon->svg('plane', 'ui-ico--sm'); ?>Billets <span class="n"><?php echo $counts['vol']; ?></span></button>
				<button type="button" class="ui-chip" data-filter="hotel" aria-pressed="false"><?php echo $this->Icon->svg('bed-double', 'ui-ico--sm'); ?>Hôtels <span class="n"><?php echo $counts['hotel']; ?></span></button>
			</div>
		</div>
	</section>

	<div class="dash__col dash__col--main">

		<section class="ui-module dash__pending" aria-labelledby="mod-pending">
			<div class="ui-module__head">
				<?php echo $tab('mod-pending', 'À traiter', count($pending)); ?>
				<?php echo $this->Html->link('Tout voir ' . $this->Icon->svg('chevron-right', 'ui-ico--sm'), $billetsList, array('class' => 'ui-module__more', 'escape' => false)); ?>
			</div>
			<?php if (!empty($pending)): ?>
				<ul class="ui-rows ui-enter" data-filterable>
					<?php foreach ($pendingShown as $item) {
						echo $this->element('ui/request_row', array('item' => $item));
					} ?>
					<li data-filter-empty hidden><p class="ui-empty-line">Aucune demande de ce type en attente.</p></li>
				</ul>
			<?php else: ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('list-checks', 'ui-ico--sm'); ?> Rien en attente : toutes vos demandes ont reçu une réponse.</p>
			<?php endif; ?>
		</section>

		<section class="ui-module dash__upcoming" aria-labelledby="mod-upcoming">
			<div class="ui-module__head">
				<?php echo $tab('mod-upcoming', 'Prochains vols', count($upcoming)); ?>
				<?php echo $this->Html->link('Mes billets ' . $this->Icon->svg('chevron-right', 'ui-ico--sm'), $billetsList, array('class' => 'ui-module__more', 'escape' => false)); ?>
			</div>
			<?php if (!empty($upcoming)): ?>
				<ul class="ui-rows" data-filterable>
					<?php foreach ($upcoming as $item) {
						echo $this->element('ui/request_row', array('item' => $item));
					} ?>
				</ul>
			<?php else: ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('plane-takeoff', 'ui-ico--sm'); ?> Aucun vol prévu.
					<?php echo $this->Html->link('Demander un billet', array('controller' => 'volreservations', 'action' => 'add')); ?></p>
			<?php endif; ?>
		</section>

		<section class="ui-module dash__stays" aria-labelledby="mod-stays">
			<div class="ui-module__head">
				<?php echo $tab('mod-stays', 'Hébergements', count($stays)); ?>
				<?php echo $this->Html->link('Mes hôtels ' . $this->Icon->svg('chevron-right', 'ui-ico--sm'), $hotelsList, array('class' => 'ui-module__more', 'escape' => false)); ?>
			</div>
			<?php if (!empty($stays)): ?>
				<ul class="ui-rows" data-filterable>
					<?php foreach ($stays as $item) {
						echo $this->element('ui/request_row', array('item' => $item));
					} ?>
				</ul>
			<?php else: ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('bed-double', 'ui-ico--sm'); ?> Aucun séjour à venir.
					<?php echo $this->Html->link('Réserver un hôtel', array('controller' => 'reservations', 'action' => 'add')); ?></p>
			<?php endif; ?>
		</section>
	</div>

	<div class="dash__col dash__col--side">

		<section class="ui-module dash__quick" aria-labelledby="mod-quick">
			<div class="ui-module__head">
				<?php echo $tab('mod-quick', 'Raccourcis', null, 'arrow-right'); ?>
			</div>
			<ul class="ui-links">
				<li><a href="<?php echo $this->Html->url(array('controller' => 'volreservations', 'action' => 'add')); ?>"><?php echo $this->Icon->svg('plane'); ?> Demander un billet <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?></a></li>
				<li><a href="<?php echo $this->Html->url(array('controller' => 'reservations', 'action' => 'add')); ?>"><?php echo $this->Icon->svg('bed-double'); ?> Réserver un hôtel <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?></a></li>
				<li><a href="<?php echo $this->Html->url($billetsList); ?>"><?php echo $this->Icon->svg('ticket'); ?> <?php echo $isAdmin ? 'Historique des billets' : 'Mes billets'; ?> <span class="n"><?php echo $counts['vol']; ?></span></a></li>
				<li><a href="<?php echo $this->Html->url($hotelsList); ?>"><?php echo $this->Icon->svg('hotel'); ?> <?php echo $isAdmin ? 'Réservations d’hôtels' : 'Mes hôtels'; ?> <span class="n"><?php echo $counts['hotel']; ?></span></a></li>
				<?php if ($isAdmin): ?>
					<li><a href="<?php echo $this->Html->url(array('controller' => 'voitures', 'action' => 'index')); ?>"><?php echo $this->Icon->svg('car'); ?> Parc automobile <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?></a></li>
					<li><a href="<?php echo $this->Html->url(array('controller' => 'appartements', 'action' => 'index')); ?>"><?php echo $this->Icon->svg('building-2'); ?> Appartements <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?></a></li>
				<?php endif; ?>
			</ul>
		</section>

		<section class="ui-module dash__activity" aria-labelledby="mod-activity">
			<div class="ui-module__head">
				<?php echo $tab('mod-activity', 'Activité récente', count($recent)); ?>
			</div>
			<?php if (!empty($recent)): ?>
				<ol class="ui-timeline" data-filterable>
					<?php foreach ($recent as $item):
						$kind = $this->Status->kind($item['status']);
						$isHotel = $item['controller'] === 'reservations';
						$opaqueId = $isHotel
							? $this->SecureId->encode('reservation', $item['id'])
							: $this->SecureId->encode('volreservation', $item['id']);
						$label = $isHotel ? $item['detail'] : str_replace('->', '→', $item['detail']);
					?>
						<li data-kind="<?php echo $isHotel ? 'hotel' : 'vol'; ?>">
							<time datetime="<?php echo $this->Ui->iso($item['created']); ?>"><?php echo $this->Ui->ago($item['created']); ?></time>
							<span class="pin is-<?php echo h($kind); ?>" aria-hidden="true"></span>
							<span class="txt">
								<?php echo $this->Html->link($label, array('controller' => $item['controller'], 'action' => 'view', $opaqueId)); ?>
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
