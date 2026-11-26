<?php
/**
 * Cartes carburant (Admin). Data: CartecarburantsController::index() (unchanged).
 * Table on desktop, cards on phones; search, status and provider chips.
 */
$this->assign('title', 'Cartes carburant');
$this->set('pageSubtitle', 'Les cartes carburant des collaborateurs, leur plafond mensuel et leur statut.');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Nouvelle carte', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
$slug = function ($s) { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string)$s)), '-'); };

$count = array('active' => 0, 'blocked' => 0, 'other' => 0);
$providers = array();
$ceiling = 0.0;
$rows = array();
foreach ($cartecarburants as $row) {
	$k = $row['Cartecarburant'];
	$st = $this->Fleet->cardState($k['status']);
	$count[$st[0]]++;
	$p = strtoupper(trim((string)$k['prestataire']));
	if ($p !== '') {
		$providers[$p] = isset($providers[$p]) ? $providers[$p] + 1 : 1;
	}
	if ($st[0] === 'active') {
		$ceiling += (float)$k['nv_plafond'];
	}
	$rows[] = array('row' => $row, 'st' => $st, 'p' => $p);
}
arsort($providers);
usort($rows, function ($a, $b) { return strcasecmp((string)$a['row']['Cartecarburant']['carte_labelle'], (string)$b['row']['Cartecarburant']['carte_labelle']); });
$total = count($rows);
$mini = function ($blocked) { return '<span class="mini-card' . ($blocked ? ' is-blocked' : '') . '">' . $this->Icon->svg('fuel') . '</span>'; };
?>
<section class="ui-module appt-figs" aria-label="Synthèse">
	<div class="ui-figs">
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--muted"></span>Cartes</span><span class="ui-fig__num"><?php echo $total; ?></span><span class="ui-fig__note"><?php echo count($providers); ?> prestataire<?php echo count($providers) > 1 ? 's' : ''; ?></span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--ok"></span>Actives</span><span class="ui-fig__num"><?php echo $count['active']; ?></span><span class="ui-fig__note">utilisables</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--danger"></span>Bloquées</span><span class="ui-fig__num"><?php echo $count['blocked']; ?></span><span class="ui-fig__note">hors service</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--warn"></span>Plafonds cumulés</span><span class="ui-fig__num ui-fig__num--money"><?php echo $this->Fleet->money(round($ceiling), ''); ?></span><span class="ui-fig__note">MAD par mois, cartes actives</span></div>
	</div>
</section>

<div class="ui-list" data-list data-present="table" data-noun="carte">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Collaborateur, libellé, numéro…" autocomplete="off" enterkeyhint="search">
		</label>
		<?php if ($total): ?>
			<div class="ui-chips" role="group" aria-label="Filtrer">
				<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Toutes <span class="n"><?php echo $total; ?></span></button>
				<?php foreach (array('active' => 'Actives', 'blocked' => 'Bloquées', 'other' => 'Autres') as $k => $label): if (!$count[$k]) continue; ?>
					<button type="button" class="ui-chip" data-list-status="<?php echo $k; ?>" aria-pressed="false"><?php echo $label; ?> <span class="n"><?php echo $count[$k]; ?></span></button>
				<?php endforeach; ?>
				<?php if (count($providers) > 1) foreach ($providers as $p => $n): ?>
					<button type="button" class="ui-chip" data-list-status="<?php echo h($slug($p)); ?>" aria-pressed="false"><?php echo h($p); ?> <span class="n"><?php echo $n; ?></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo $total; ?> cartes</span>
	</div>

	<?php if (!$total): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('fuel'); ?>
			<b>Aucune carte carburant</b>
			<p>Enregistrez les cartes remises aux collaborateurs pour suivre leurs plafonds.</p>
			<?php echo $this->Html->link($this->Icon->svg('plus') . ' Nouvelle carte', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
		</div>
	<?php else: ?>
		<div class="ui-table-wrap">
			<table class="ui-table ui-table--fleet">
				<thead><tr><th>Carte</th><th>Collaborateur</th><th>Site</th><th>Type</th><th class="num">Plafond</th><th>Statut</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
				<tbody>
					<?php foreach ($rows as $r): $k = $r['row']['Cartecarburant']; $u = $r['row']['User']; $s = $r['row']['Site']; $st = $r['st'];
						$search = $this->Ui->searchText(array($k['carte_labelle'], $k['identifiant'], $k['utilisateur'], $u['nom'] ?? '', $s['site'] ?? '', $k['type_mt'], $r['p']));
					?>
						<tr data-item data-status="<?php echo $st[0]; ?>" data-tags="<?php echo h($slug($r['p'])); ?>" data-search="<?php echo $search; ?>">
							<td><a class="car-cell" href="<?php echo $this->Html->url(array('action' => 'view', $k['id'])); ?>"><?php echo $mini($st[0] === 'blocked'); ?><span><b><?php echo h($k['carte_labelle'] ?: '—'); ?></b><small><?php echo h($r['p']); ?> · <?php echo $this->Fleet->cardNumber($k['identifiant']); ?></small></span></a></td>
							<td><?php echo h($k['utilisateur'] ?: ($u['nom'] ?? '—')); ?></td>
							<td><?php echo h($s['site'] ?? '—'); ?></td>
							<td class="muted"><?php echo h($this->Fleet->title($k['type_mt']) ?: '—'); ?></td>
							<td class="num"><?php echo $this->Fleet->money($k['nv_plafond']); ?></td>
							<td><span class="ui-tag ui-tag--<?php echo $st[1]; ?>"><?php echo h($st[2]); ?></span></td>
							<td class="actions">
								<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $k['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
								<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $k['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer la carte ' . $k['carte_labelle'] . ' ? Cette action est définitive.')); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<ul class="ui-cards">
			<?php foreach ($rows as $r): $k = $r['row']['Cartecarburant']; $u = $r['row']['User']; $s = $r['row']['Site']; $st = $r['st'];
				$search = $this->Ui->searchText(array($k['carte_labelle'], $k['identifiant'], $k['utilisateur'], $u['nom'] ?? '', $s['site'] ?? '', $k['type_mt'], $r['p']));
			?>
				<li data-item data-status="<?php echo $st[0]; ?>" data-tags="<?php echo h($slug($r['p'])); ?>" data-search="<?php echo $search; ?>">
					<a class="car" href="<?php echo $this->Html->url(array('action' => 'view', $k['id'])); ?>">
						<span class="car__top"><span class="person-inline"><?php echo $mini($st[0] === 'blocked'); ?><b><?php echo h($k['carte_labelle'] ?: '—'); ?></b></span><span class="ui-tag ui-tag--<?php echo $st[1]; ?>"><?php echo h($st[2]); ?></span></span>
						<span class="car__who"><?php echo $this->Icon->svg('user', 'ui-ico--sm'); ?><?php echo h($k['utilisateur'] ?: ($u['nom'] ?? '—')); ?><?php echo !empty($s['site']) ? ' · ' . h($s['site']) : ''; ?></span>
						<span class="car__gauges"><span><small>Plafond mensuel</small><b><?php echo $this->Fleet->money($k['nv_plafond']); ?></b></span><span><small>Numéro</small><b class="tnum"><?php echo $this->Fleet->cardNumber($k['identifiant']); ?></b></span></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucune carte trouvée</b>
			<p>Aucune carte ne correspond à cette recherche ou à ce filtre.</p>
		</div>
	<?php endif; ?>
</div>
