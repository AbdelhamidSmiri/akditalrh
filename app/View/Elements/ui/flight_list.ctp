<?php
/**
 * Flight requests list for every role. Desktop back-office (admin, agence) gets a dense table;
 * the Directeur/Agent and every phone get boarding-pass cards. Same records, same links as before.
 * Params:
 *   volreservations  find('all') rows
 *   mode  agent | admin | agence | agence_done | agence_cancel
 */
$mode = isset($mode) ? $mode : 'agent';
$rows = isset($volreservations) ? $volreservations : array();
$table = $mode !== 'agent';
$showUser = $mode !== 'agent';
$showPrice = $mode === 'agence_done';

$items = array();
$kinds = array();
foreach ($rows as $v) {
	$f = $v['Volreservation'];
	$token = $this->SecureId->encode('volreservation', $f['id']);
	$kind = $this->Status->kind($f['etat']);
	$kinds[] = $kind;
	$items[] = array(
		'v' => $v,
		'f' => $f,
		'kind' => $kind,
		'url' => $this->Html->url(array('action' => 'view', $token)),
		'token' => $token,
		'search' => $this->Ui->searchText(array(
			$f['depart'], $f['destination'], $v['Site']['site'] ?? '', $v['User']['nom'] ?? '', $v['User']['prenom'] ?? '',
			$f['num_odm'] ?? '', $f['message'] ?? '', $f['num_vol'] ?? '', $this->Status->label($f['etat']),
		)),
	);
}
?>
<div class="ui-list" data-list<?php echo $table ? ' data-present="table"' : ''; ?>>
	<?php echo $this->element('ui/list_toolbar', array(
		'items' => $kinds,
		'placeholder' => $showUser ? 'Rechercher un collaborateur, une ville, un ODM…' : 'Rechercher une ville, un ODM…',
		'statuses' => in_array($mode, array('agence_done', 'agence_cancel'), true) ? array() : array('progress', 'ok', 'danger'),
	)); ?>

	<?php if (empty($items)): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('plane-takeoff'); ?>
			<?php if ($mode === 'agent'): ?>
				<b>Aucune demande de billet</b>
				<p>Vos demandes de billets d’avion apparaîtront ici, avec leur statut et le billet une fois émis.</p>
				<?php echo $this->Html->link($this->Icon->svg('plus') . ' Demander un billet', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
			<?php elseif ($mode === 'agence'): ?>
				<b>Aucune demande à traiter</b>
				<p>Les nouvelles demandes de billets apparaîtront ici dès leur envoi.</p>
			<?php else: ?>
				<b>Aucune demande</b>
				<p>Aucun billet d’avion dans cette liste pour le moment.</p>
			<?php endif; ?>
		</div>
	<?php else: ?>

		<?php if ($table): ?>
		<div class="ui-table-wrap">
			<table class="ui-table">
				<thead>
					<tr>
						<th>Demandeur</th>
						<th>Site</th>
						<th>Trajet</th>
						<th>Aller</th>
						<th>Retour</th>
						<?php if ($mode === 'admin'): ?><th>ODM</th><th>N° de vol</th><?php endif; ?>
						<?php if ($mode === 'agence'): ?><th>Motif</th><?php endif; ?>
						<?php if ($showPrice): ?><th>Prix vol</th><th>Prix transfert</th><?php endif; ?>
						<th>Transfert</th>
						<?php if (!in_array($mode, array('agence_done', 'agence_cancel'), true)): ?><th>Statut</th><?php endif; ?>
						<th>Demandé le</th>
						<th class="actions"><span class="sr-only">Actions</span></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($items as $it): $f = $it['f']; $v = $it['v']; ?>
						<tr data-item data-status="<?php echo h($it['kind']); ?>" data-search="<?php echo $it['search']; ?>">
							<td class="strong"><?php echo h(trim(($v['User']['nom'] ?? '') . ' ' . ($v['User']['prenom'] ?? ''))); ?></td>
							<td><?php echo h($v['Site']['site'] ?? ''); ?></td>
							<td><span class="route"><?php echo h($f['depart']); ?> <?php echo $this->Icon->svg('arrow-right'); ?> <?php echo h($f['destination']); ?></span></td>
							<td><?php echo $this->Ui->date($f['date_aller']); ?></td>
							<td class="muted"><?php echo $this->Ui->date($f['date_retour']) ?: '—'; ?></td>
							<?php if ($mode === 'admin'): ?>
								<td><?php echo h($f['num_odm'] ?? ''); ?></td>
								<td><?php echo h($f['num_vol'] ?? '') ?: '<span class="muted">—</span>'; ?></td>
							<?php endif; ?>
							<?php if ($mode === 'agence'): ?><td><div class="clip" title="<?php echo h($f['message']); ?>"><?php echo h($f['message']); ?></div></td><?php endif; ?>
							<?php if ($showPrice): ?>
								<td><?php echo $f['prix_vol'] !== '' && $f['prix_vol'] !== null ? h($f['prix_vol']) . ' DH' : '—'; ?></td>
								<td><?php echo $f['prix_transfert'] !== '' && $f['prix_transfert'] !== null ? h($f['prix_transfert']) . ' DH' : '—'; ?></td>
							<?php endif; ?>
							<td><?php echo (string)$f['transfer'] === '1' ? '<span class="ui-tag ui-tag--outline">Oui</span>' : '<span class="muted">Non</span>'; ?></td>
							<?php if (!in_array($mode, array('agence_done', 'agence_cancel'), true)): ?><td><?php echo $this->Status->badge($f['etat']); ?></td><?php endif; ?>
							<td class="muted"><?php echo $this->Ui->date($f['created']); ?></td>
							<td class="actions">
								<a class="ui-act<?php echo $mode === 'agence' ? ' ui-act--primary' : ''; ?>" href="<?php echo $it['url']; ?>"><?php echo $mode === 'agence' ? 'Traiter' : 'Voir'; ?></a>
								<?php if ($mode === 'admin'): ?>
									<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $it['token']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
									<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $it['token']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer cette demande de billet ? Cette action est définitive.')); ?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php endif; ?>

		<ul class="ui-cards">
			<?php foreach ($items as $it) {
				echo $this->element('ui/flight_card', array(
					'v' => $it['v'], 'url' => $it['url'], 'search' => $it['search'],
					'showUser' => $showUser, 'showPrice' => $showPrice,
				));
			} ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucun résultat</b>
			<p>Aucune demande ne correspond à cette recherche ou à ce filtre.</p>
		</div>
	<?php endif; ?>
</div>
