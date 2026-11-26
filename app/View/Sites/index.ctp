<?php
/**
 * Sites (Admin). Data: SitesController::index() (each site with Ville and its Reservation[], Volreservation[],
 * Beneficiaire[]). Table on desktop, cards on phones; search and city chips. Every field is escaped
 * (the baked view printed address, phone and e-mail raw).
 */
$this->assign('title', 'Sites');
$this->set('pageSubtitle', 'Les cliniques et bureaux Akdital rattachés aux demandes.');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Nouveau site', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
$slug = function ($s) { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string)$s)), '-'); };
$cityOf = function ($row) { return mb_convert_case(trim((string)($row['Ville']['ville'] ?? '')), MB_CASE_TITLE, 'UTF-8'); };
$cities = array();
foreach ($sites as $row) {
	$c = $cityOf($row);
	if ($c !== '') {
		$cities[$c] = isset($cities[$c]) ? $cities[$c] + 1 : 1;
	}
}
arsort($cities);
usort($sites, function ($a, $b) use ($cityOf) { return strcmp($cityOf($a) . $a['Site']['site'], $cityOf($b) . $b['Site']['site']); });
$requestCounts = isset($requestCounts) ? $requestCounts : array();
$requests = function ($row) use ($requestCounts) { return isset($requestCounts[$row['Site']['id']]) ? $requestCounts[$row['Site']['id']] : 0; };
$total = count($sites);
?>
<div class="ui-list" data-list data-present="table" data-noun="site">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Site, ville, adresse…" autocomplete="off" enterkeyhint="search">
		</label>
		<?php if (count($cities) > 1): ?>
			<div class="ui-chips" role="group" aria-label="Filtrer par ville">
				<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Tous <span class="n"><?php echo $total; ?></span></button>
				<?php foreach ($cities as $c => $n): ?>
					<button type="button" class="ui-chip" data-list-status="<?php echo h($slug($c)); ?>" aria-pressed="false"><?php echo h($c); ?> <span class="n"><?php echo $n; ?></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo $total; ?> sites</span>
	</div>
	<?php if (!$total): ?>
		<div class="ui-list-empty"><?php echo $this->Icon->svg('building-2'); ?><b>Aucun site</b><p>Ajoutez les cliniques et bureaux pour les rattacher aux demandes.</p></div>
	<?php else: ?>
		<div class="ui-table-wrap">
			<table class="ui-table ui-table--fleet">
				<thead><tr><th>Site</th><th>Contact</th><th class="num">Demandes</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
				<tbody>
					<?php foreach ($sites as $row): $s = $row['Site']; $c = $cityOf($row);
						$search = $this->Ui->searchText(array($s['site'], $c, $s['adresse'], $s['telephone'], $s['mail']));
					?>
						<tr data-item data-status="<?php echo h($slug($c)); ?>" data-search="<?php echo $search; ?>">
							<td><a class="car-cell" href="<?php echo $this->Html->url(array('action' => 'view', $s['id'])); ?>"><span class="mini-card mini-card--plain"><?php echo $this->Icon->svg('building-2'); ?></span><span><b><?php echo h($s['site']); ?></b><small><?php echo h(implode(' · ', array_filter(array($c, $s['adresse'])))) ?: '—'; ?></small></span></a></td>
							<td class="muted"><?php echo h(implode(' · ', array_filter(array($s['telephone'], $s['mail'])))) ?: '—'; ?></td>
							<td class="num"><?php echo $requests($row); ?></td>
							<td class="actions">
								<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $s['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
								<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $s['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer le site ' . $s['site'] . ' ? Cette action est définitive.')); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<ul class="ui-cards">
			<?php foreach ($sites as $row): $s = $row['Site']; $c = $cityOf($row);
				$search = $this->Ui->searchText(array($s['site'], $c, $s['adresse'], $s['telephone'], $s['mail']));
			?>
				<li data-item data-status="<?php echo h($slug($c)); ?>" data-search="<?php echo $search; ?>">
					<a class="person" href="<?php echo $this->Html->url(array('action' => 'view', $s['id'])); ?>">
						<span class="mini-card mini-card--plain"><?php echo $this->Icon->svg('building-2'); ?></span>
						<span class="person__main"><b><?php echo h($s['site']); ?></b><small><?php echo h(implode(' · ', array_filter(array($c, $s['adresse'])))) ?: '—'; ?></small></span>
						<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden><?php echo $this->Icon->svg('search'); ?><b>Aucun site trouvé</b><p>Aucun site ne correspond à cette recherche ou à cette ville.</p></div>
	<?php endif; ?>
</div>
