<?php
/**
 * Requêtes véhicule des collaborateurs (Admin). Data: ParcController::requetes_collaborateurs() (unchanged).
 * status_demande: 0 en cours, 1 validée RH, 2 validée.
 */
$this->assign('title', 'Requêtes collaborateurs');
$labels = array('0' => array('progress', 'clock', 'En cours'), '1' => array('info', 'circle-check', 'Validée RH'), '2' => array('ok', 'circle-check', 'Validée'));
$state = function ($s) use ($labels) {
	$s = (string)$s;
	return isset($labels[$s]) ? $labels[$s] : array('muted', 'circle-help', $s !== '' ? $s : 'Inconnu');
};
$count = array();
foreach ($demandes as $row) {
	$k = (string)$row['Demandevoiture']['status_demande'];
	$count[$k] = isset($count[$k]) ? $count[$k] + 1 : 1;
}
$total = count($demandes);
?>
<div class="ui-list" data-list data-present="table" data-noun="requête">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Demandeur, marque, modèle…" autocomplete="off" enterkeyhint="search">
		</label>
		<?php if ($total): ?>
			<div class="ui-chips" role="group" aria-label="Filtrer par statut">
				<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Toutes <span class="n"><?php echo $total; ?></span></button>
				<?php foreach ($labels as $k => $l): if (empty($count[$k])) continue; ?>
					<button type="button" class="ui-chip" data-list-status="s<?php echo h($k); ?>" aria-pressed="false"><?php echo $l[2]; ?> <span class="n"><?php echo (int)$count[$k]; ?></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo $total; ?> requêtes</span>
	</div>

	<?php if (!$total): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('inbox'); ?>
			<b>Aucune requête</b>
			<p>Les demandes de véhicule envoyées par les collaborateurs apparaîtront ici, avec leur avancement RH, DGD et Achats.</p>
		</div>
	<?php else: ?>
		<div class="ui-table-wrap">
			<table class="ui-table">
				<thead><tr><th>Demandeur</th><th>Véhicule demandé</th><th>Durée</th><th>Livraison</th><th>Statut</th><th>Reçue le</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
				<tbody>
					<?php foreach ($demandes as $row): $d = $row['Demandevoiture']; $who = trim(($row['User']['nom'] ?? '') . ' ' . ($row['User']['prenom'] ?? '')); $st = $state($d['status_demande']);
						$search = $this->Ui->searchText(array($who, $d['marque'], $d['modele'], $d['categorie_vr']));
					?>
						<tr data-item data-status="s<?php echo h((string)$d['status_demande']); ?>" data-search="<?php echo $search; ?>">
							<td><span class="person-inline"><span class="ui-avatar"><?php echo $this->Ui->initials($row['User']['nom'] ?? '', $row['User']['prenom'] ?? ''); ?></span><b><?php echo h($who ?: '—'); ?></b></span></td>
							<td><b><?php echo h($this->Fleet->name($d['marque'], $d['modele']) ?: '—'); ?></b><br><span class="muted"><?php echo h($d['categorie_vr'] ?: ''); ?></span></td>
							<td><?php echo $d['duree_mois'] ? (int)$d['duree_mois'] . ' mois' : '—'; ?></td>
							<td><?php echo $this->Ui->date($d['livraison'], true) ?: '—'; ?></td>
							<td><span class="ui-tag ui-tag--<?php echo $st[0]; ?>"><?php echo $this->Icon->svg($st[1]) . h($st[2]); ?></span></td>
							<td class="muted"><?php echo $this->Ui->date($d['created'], true) ?: '—'; ?></td>
							<td class="actions"><?php echo $this->Html->link('Voir', array('action' => 'view_requete', $d['id']), array('class' => 'ui-act')); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<ul class="ui-cards">
			<?php foreach ($demandes as $row): $d = $row['Demandevoiture']; $who = trim(($row['User']['nom'] ?? '') . ' ' . ($row['User']['prenom'] ?? '')); $st = $state($d['status_demande']);
				$search = $this->Ui->searchText(array($who, $d['marque'], $d['modele'], $d['categorie_vr']));
			?>
				<li data-item data-status="s<?php echo h((string)$d['status_demande']); ?>" data-search="<?php echo $search; ?>">
					<a class="person" href="<?php echo $this->Html->url(array('action' => 'view_requete', $d['id'])); ?>">
						<span class="ui-avatar ui-avatar--lg"><?php echo $this->Ui->initials($row['User']['nom'] ?? '', $row['User']['prenom'] ?? ''); ?></span>
						<span class="person__main">
							<b><?php echo h($who ?: '—'); ?></b>
							<small><?php echo h($this->Fleet->name($d['marque'], $d['modele']) ?: 'Véhicule non précisé'); ?> · <?php echo $this->Ui->date($d['created'], true); ?></small>
							<span class="person__tags"><span class="ui-tag ui-tag--<?php echo $st[0]; ?>"><?php echo $this->Icon->svg($st[1]) . h($st[2]); ?></span></span>
						</span>
						<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucune requête trouvée</b>
			<p>Aucune requête ne correspond à cette recherche ou à ce statut.</p>
		</div>
	<?php endif; ?>
</div>
