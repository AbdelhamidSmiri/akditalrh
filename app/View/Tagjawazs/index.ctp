<?php
/** Badges Jawaz (Admin). Data: TagjawazsController::index() (unchanged). Table on desktop, cards on phones. */
$this->assign('title', 'Badges Jawaz');
$this->set('pageSubtitle', 'Les badges de télépéage autoroutier remis aux collaborateurs.');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Nouveau badge', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
$slug = function ($s) { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string)$s)), '-'); };
$sites = array();
foreach ($tagjawazs as $row) {
	$s = trim((string)($row['Site']['site'] ?? ''));
	if ($s !== '') {
		$sites[$s] = isset($sites[$s]) ? $sites[$s] + 1 : 1;
	}
}
arsort($sites);
usort($tagjawazs, function ($a, $b) { return strcasecmp((string)($a['User']['nom'] ?? ''), (string)($b['User']['nom'] ?? '')); });
$total = count($tagjawazs);
$mini = '<span class="mini-card mini-card--tag">' . $this->Icon->svg('ticket') . '</span>';
?>
<div class="ui-list" data-list data-present="table" data-noun="badge">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Collaborateur, site, référence…" autocomplete="off" enterkeyhint="search">
		</label>
		<?php if (count($sites) > 1): ?>
			<div class="ui-chips" role="group" aria-label="Filtrer par site">
				<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Tous <span class="n"><?php echo $total; ?></span></button>
				<?php foreach ($sites as $s => $n): ?>
					<button type="button" class="ui-chip" data-list-status="<?php echo h($slug($s)); ?>" aria-pressed="false"><?php echo h($s); ?> <span class="n"><?php echo $n; ?></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo $total; ?> badges</span>
	</div>

	<?php if (!$total): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('ticket'); ?>
			<b>Aucun badge Jawaz</b>
			<p>Enregistrez les badges de télépéage remis aux collaborateurs.</p>
			<?php echo $this->Html->link($this->Icon->svg('plus') . ' Nouveau badge', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
		</div>
	<?php else: ?>
		<div class="ui-table-wrap">
			<table class="ui-table ui-table--fleet">
				<thead><tr><th>Badge</th><th>Collaborateur</th><th>Site</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
				<tbody>
					<?php foreach ($tagjawazs as $row): $t = $row['Tagjawaz']; $u = $row['User']; $s = $row['Site'];
						$search = $this->Ui->searchText(array($t['ref_jawaz'], $u['nom'] ?? '', $s['site'] ?? ''));
					?>
						<tr data-item data-status="<?php echo h($slug($s['site'] ?? '')); ?>" data-search="<?php echo $search; ?>">
							<td><a class="car-cell" href="<?php echo $this->Html->url(array('action' => 'view', $t['id'])); ?>"><?php echo $mini; ?><span><b class="tnum"><?php echo $this->Fleet->cardNumber($t['ref_jawaz']); ?></b><small>Badge de télépéage</small></span></a></td>
							<td><?php echo !empty($u['id']) ? '<span class="person-inline"><span class="ui-avatar">' . $this->Ui->initials($u['nom'], '') . '</span>' . h($u['nom']) . '</span>' : '—'; ?></td>
							<td><?php echo h($s['site'] ?? '—'); ?></td>
							<td class="actions">
								<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $t['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
								<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $t['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer le badge ' . $t['ref_jawaz'] . ' ? Cette action est définitive.')); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<ul class="ui-cards">
			<?php foreach ($tagjawazs as $row): $t = $row['Tagjawaz']; $u = $row['User']; $s = $row['Site'];
				$search = $this->Ui->searchText(array($t['ref_jawaz'], $u['nom'] ?? '', $s['site'] ?? ''));
			?>
				<li data-item data-status="<?php echo h($slug($s['site'] ?? '')); ?>" data-search="<?php echo $search; ?>">
					<a class="person" href="<?php echo $this->Html->url(array('action' => 'view', $t['id'])); ?>">
						<?php echo $mini; ?>
						<span class="person__main"><b><?php echo h($u['nom'] ?? '—'); ?></b><small class="tnum"><?php echo $this->Fleet->cardNumber($t['ref_jawaz']); ?><?php echo !empty($s['site']) ? ' · ' . h($s['site']) : ''; ?></small></span>
						<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucun badge trouvé</b>
			<p>Aucun badge ne correspond à cette recherche.</p>
		</div>
	<?php endif; ?>
</div>
