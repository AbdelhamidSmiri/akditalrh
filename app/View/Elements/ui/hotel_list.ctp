<?php
/**
 * Hotel reservations list (Directeur/Agent: cards; Admin: table on desktop, cards on phones).
 * Params: reservations, hotels (id => name), hotelImages (id => filename, optional), mode agent|admin
 */
$mode = isset($mode) ? $mode : 'agent';
$rows = isset($reservations) ? $reservations : array();
$hotels = isset($hotels) ? $hotels : array();
$hotelImages = isset($hotelImages) ? $hotelImages : array();
$table = $mode === 'admin';
$showUser = $mode === 'admin';

// Newest stays first: upcoming by arrival, then the rest by request date
usort($rows, function ($a, $b) {
	return strcmp((string)$b['Reservation']['created'], (string)$a['Reservation']['created']);
});

$items = array();
$kinds = array();
foreach ($rows as $r) {
	$res = $r['Reservation'];
	$hotelId = $r['Chambre']['hotel_id'] ?? null;
	$hotelName = ($hotelId !== null && isset($hotels[$hotelId])) ? $hotels[$hotelId] : '';
	$img = ($hotelId !== null && !empty($hotelImages[$hotelId])) ? trim(explode(',', (string)$hotelImages[$hotelId])[0]) : null; // first of a comma-separated list
	$token = $this->SecureId->encode('reservation', $res['id']);
	$kind = $this->Status->kind($res['etat']);
	$kinds[] = $kind;
	$items[] = array(
		'r' => $r,
		'kind' => $kind,
		'token' => $token,
		'url' => $this->Html->url(array('action' => 'view', $token)),
		'hotelName' => $hotelName,
		'image' => $img ? $this->Html->url(array('controller' => 'media', 'action' => 'serve', 'hotels', '?' => array('f' => $img))) : null,
		'search' => $this->Ui->searchText(array(
			$hotelName, $r['Chambre']['nom'] ?? '', $r['Site']['site'] ?? '', $r['User']['nom'] ?? '', $r['User']['prenom'] ?? '',
			$res['num_odm'] ?? '', $this->Status->label($res['etat']),
		)),
	);
}
?>
<div class="ui-list" data-list<?php echo $table ? ' data-present="table"' : ''; ?>>
	<?php echo $this->element('ui/list_toolbar', array(
		'items' => $kinds,
		'placeholder' => $showUser ? 'Rechercher un hôtel, un collaborateur, un ODM…' : 'Rechercher un hôtel, une chambre, un ODM…',
	)); ?>

	<?php if (empty($items)): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('bed-double'); ?>
			<b>Aucune réservation d’hôtel</b>
			<p>Choisissez une ville, vos dates et un hôtel conventionné : la demande part directement à l’hôtel pour validation.</p>
			<?php echo $this->Html->link($this->Icon->svg('plus') . ' Réserver un hôtel', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
		</div>
	<?php else: ?>

		<?php if ($table): ?>
		<div class="ui-table-wrap">
			<table class="ui-table">
				<thead>
					<tr>
						<th>Demandeur</th><th>Hôtel</th><th>Chambre</th><th>Site</th><th>Arrivée</th><th>Départ</th>
						<th>Nuits</th><th>ODM</th><th>Statut</th><th>Demandé le</th><th class="actions"><span class="sr-only">Actions</span></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($items as $it): $r = $it['r']; $res = $r['Reservation']; $cd = $it['kind'] !== 'danger' ? $this->Ui->countdown($res['checkin']) : null; ?>
						<tr data-item data-status="<?php echo h($it['kind']); ?>" data-search="<?php echo $it['search']; ?>">
							<td class="strong"><?php echo h(trim(($r['User']['nom'] ?? '') . ' ' . ($r['User']['prenom'] ?? ''))); ?></td>
							<td><?php echo h($it['hotelName']); ?></td>
							<td class="muted"><?php echo h($r['Chambre']['nom'] ?? ''); ?></td>
							<td><?php echo h($r['Site']['site'] ?? ''); ?></td>
							<td><?php echo $this->Ui->date($res['checkin']); ?><?php if ($cd): ?> <span class="ui-tag ui-tag--muted"><?php echo h($cd); ?></span><?php endif; ?></td>
							<td><?php echo $this->Ui->date($res['checkout']); ?></td>
							<td><?php echo $this->Ui->nights($res['checkin'], $res['checkout']); ?></td>
							<td><?php echo h($res['num_odm'] ?? ''); ?></td>
							<td><?php echo $this->Status->badge($res['etat']); ?></td>
							<td class="muted"><?php echo $this->Ui->date($res['created']); ?></td>
							<td class="actions">
								<a class="ui-act" href="<?php echo $it['url']; ?>">Voir</a>
								<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $it['token']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
								<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $it['token']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer cette réservation d’hôtel ? Cette action est définitive.')); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php endif; ?>

		<ul class="ui-cards">
			<?php foreach ($items as $it) {
				echo $this->element('ui/hotel_card', array(
					'r' => $it['r'], 'url' => $it['url'], 'hotelName' => $it['hotelName'], 'image' => $it['image'],
					'showUser' => $showUser, 'search' => $it['search'],
					'editUrl' => $this->Html->url(array('action' => 'edit', $it['token'])),
				));
			} ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucun résultat</b>
			<p>Aucune réservation ne correspond à cette recherche ou à ce filtre.</p>
		</div>
	<?php endif; ?>
</div>
