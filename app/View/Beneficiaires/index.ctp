<?php
/**
 * Affectations des logements (historique). Data: BeneficiairesController::index() (unchanged).
 * Table on desktop, person cards on phones; search + state chips. Same view / edit / delete actions.
 */
$this->assign('title', 'Affectations des logements');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('users') . ' Affecter un collaborateur', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
$order = array('En cours' => 'En attente', 'Valider' => 'Validées', 'Checkin' => 'Logés', 'Checkout' => 'Partis', 'Annuler' => 'Annulées');
$counts = array();
foreach ($beneficiaires as $b) {
	$e = $b['Beneficiaire']['etat'];
	$counts[$e] = isset($counts[$e]) ? $counts[$e] + 1 : 1;
}
usort($beneficiaires, function ($x, $y) {
	return strcmp((string)$y['Beneficiaire']['date_debut'], (string)$x['Beneficiaire']['date_debut']);
});
$slug = function ($s) { return strtolower(preg_replace('/[^a-z0-9]+/i', '-', (string)$s)); };
?>
<div class="ui-list" data-list data-present="table" data-noun="affectation">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Rechercher une personne, un appartement, un site…" autocomplete="off" enterkeyhint="search">
		</label>
		<?php if (!empty($beneficiaires)): ?>
			<div class="ui-chips" role="group" aria-label="Filtrer par état">
				<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Toutes <span class="n"><?php echo count($beneficiaires); ?></span></button>
				<?php foreach ($order as $etat => $label): if (empty($counts[$etat])) continue; ?>
					<button type="button" class="ui-chip" data-list-status="<?php echo h($slug($etat)); ?>" aria-pressed="false"><?php echo h($label); ?> <span class="n"><?php echo (int)$counts[$etat]; ?></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo count($beneficiaires); ?> affectations</span>
	</div>

	<?php if (empty($beneficiaires)): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('building-2'); ?>
			<b>Aucune affectation</b>
			<p>Affectez un collaborateur à un appartement libre : il reçoit les conditions par e-mail et apparaît ici.</p>
			<?php echo $this->Html->link($this->Icon->svg('users') . ' Affecter un collaborateur', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
		</div>
	<?php else: ?>
		<div class="ui-table-wrap">
			<table class="ui-table">
				<thead>
					<tr><th>Personne</th><th>Appartement</th><th>Séjour</th><th>Profil</th><th>Site</th><th>État</th><th>Affecté par</th><th class="actions"><span class="sr-only">Actions</span></th></tr>
				</thead>
				<tbody>
					<?php foreach ($beneficiaires as $row): $b = $row['Beneficiaire'];
						$search = $this->Ui->searchText(array($b['nom'], $b['mail'], $b['telephone'], $row['Appartement']['nom'] ?? '', $row['Site']['site'] ?? '', $b['status']));
					?>
						<tr data-item data-status="<?php echo h($slug($b['etat'])); ?>" data-search="<?php echo $search; ?>">
							<td><span class="person-inline"><span class="ui-avatar"><?php echo $this->Ui->initials($b['nom'], ''); ?></span><span><b><?php echo h($b['nom']); ?></b><br><span class="muted"><?php echo h($b['mail']); ?></span></span></span></td>
							<td><?php echo !empty($row['Appartement']['id']) ? $this->Html->link($row['Appartement']['nom'], array('controller' => 'appartements', 'action' => 'view', $row['Appartement']['id'])) : '—'; ?></td>
							<td><?php echo $this->Ui->dateRange($b['date_debut'], $b['date_fin']) ?: '—'; ?><br><span class="muted"><?php $n = $this->Ui->nights($b['date_debut'], $b['date_fin']); echo $n ? $n . ' nuit' . ($n > 1 ? 's' : '') : ''; ?></span></td>
							<td><?php echo h($b['status'] ?: '—'); ?></td>
							<td><?php echo h($row['Site']['site'] ?? '—'); ?></td>
							<td><?php echo $this->Status->badge($b['etat']); ?></td>
							<td class="muted"><?php echo h($row['User']['nom'] ?? '—'); ?></td>
							<td class="actions">
								<?php echo $this->Html->link('Voir', array('action' => 'view', $b['id']), array('class' => 'ui-act')); ?>
								<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $b['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
								<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $b['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer l’affectation de ' . $b['nom'] . ' ? Cette action est définitive.')); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<ul class="ui-cards">
			<?php foreach ($beneficiaires as $row): $b = $row['Beneficiaire'];
				$search = $this->Ui->searchText(array($b['nom'], $b['mail'], $b['telephone'], $row['Appartement']['nom'] ?? '', $row['Site']['site'] ?? '', $b['status']));
			?>
				<li data-item data-status="<?php echo h($slug($b['etat'])); ?>" data-search="<?php echo $search; ?>">
					<a class="person" href="<?php echo $this->Html->url(array('action' => 'view', $b['id'])); ?>">
						<span class="ui-avatar ui-avatar--lg"><?php echo $this->Ui->initials($b['nom'], ''); ?></span>
						<span class="person__main">
							<b><?php echo h($b['nom']); ?></b>
							<small><?php echo h($row['Appartement']['nom'] ?? '—'); ?> · <?php echo $this->Ui->dateRange($b['date_debut'], $b['date_fin']); ?></small>
							<span class="person__tags">
								<?php echo $this->Status->badge($b['etat']); ?>
								<?php if (!empty($b['status'])): ?><span class="ui-tag ui-tag--line"><?php echo h($b['status']); ?></span><?php endif; ?>
							</span>
						</span>
						<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucune affectation trouvée</b>
			<p>Aucune affectation ne correspond à cette recherche ou à cet état.</p>
		</div>
	<?php endif; ?>
</div>
