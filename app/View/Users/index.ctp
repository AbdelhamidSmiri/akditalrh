<?php
/**
 * Utilisateurs (Admin). Table on desktop, person cards on phones; search + role chips.
 * Data: UsersController::index() (unchanged). Same view / edit / delete actions as before.
 */
$isAdmin = AuthComponent::user('Role.role') === 'Admin';
if ($isAdmin) {
	$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Nouvel utilisateur', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
}
$slug = function ($s) {
	return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strtr((string)$s, array('é' => 'e', 'è' => 'e', 'ô' => 'o')))), '-');
};
$roles = array();
foreach ($users as $u) {
	$r = $u['Role']['role'] ?? '';
	if ($r !== '') {
		$roles[$r] = isset($roles[$r]) ? $roles[$r] + 1 : 1;
	}
}
arsort($roles);
$active = function ($etat) {
	return in_array(strtolower(trim((string)$etat)), array('actif', 'active', '1'), true);
};
?>
<div class="ui-list" data-list data-present="table" data-noun="compte">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Rechercher un nom, un e-mail, un rôle…" autocomplete="off" enterkeyhint="search">
		</label>
		<div class="ui-chips" role="group" aria-label="Filtrer par rôle">
			<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Tous <span class="n"><?php echo count($users); ?></span></button>
			<?php foreach ($roles as $r => $n): ?>
				<button type="button" class="ui-chip" data-list-status="<?php echo h($slug($r)); ?>" aria-pressed="false"><?php echo h($r); ?> <span class="n"><?php echo $n; ?></span></button>
			<?php endforeach; ?>
		</div>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo count($users); ?> comptes</span>
	</div>

	<div class="ui-table-wrap">
		<table class="ui-table">
			<thead>
				<tr><th>Utilisateur</th><th>Identifiant</th><th>Rôle</th><th>État</th><th>Créé le</th><th class="actions"><span class="sr-only">Actions</span></th></tr>
			</thead>
			<tbody>
				<?php foreach ($users as $u):
					$x = $u['User'];
					$name = trim($x['prenom'] . ' ' . $x['nom']);
					$search = $this->Ui->searchText(array($x['nom'], $x['prenom'], $x['username'], $u['Role']['role'] ?? '', $x['etat']));
				?>
					<tr data-item data-status="<?php echo h($slug($u['Role']['role'] ?? '')); ?>" data-search="<?php echo $search; ?>">
						<td><span class="person-inline"><span class="ui-avatar"><?php echo $this->Ui->initials($x['prenom'] ?: $x['nom'], $x['prenom'] ? $x['nom'] : ''); ?></span><b><?php echo h($name !== '' ? $name : $x['username']); ?></b></span></td>
						<td class="muted"><?php echo h($x['username']); ?></td>
						<td><span class="ui-tag ui-tag--line"><?php echo h($u['Role']['role'] ?? '—'); ?></span></td>
						<td><?php echo $active($x['etat']) ? '<span class="ui-tag ui-tag--ok">' . h($x['etat']) . '</span>' : '<span class="ui-tag ui-tag--muted">' . h($x['etat'] ?: '—') . '</span>'; ?></td>
						<td class="muted"><?php echo $this->Ui->date($x['created'], true); ?></td>
						<td class="actions">
							<?php echo $this->Html->link('Voir', array('action' => 'view', $x['id']), array('class' => 'ui-act')); ?>
							<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $x['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
							<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $x['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer le compte ' . ($name !== '' ? $name : $x['username']) . ' ? Cette action est définitive.')); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<ul class="ui-cards">
		<?php foreach ($users as $u):
			$x = $u['User'];
			$name = trim($x['prenom'] . ' ' . $x['nom']);
			$search = $this->Ui->searchText(array($x['nom'], $x['prenom'], $x['username'], $u['Role']['role'] ?? '', $x['etat']));
		?>
			<li data-item data-status="<?php echo h($slug($u['Role']['role'] ?? '')); ?>" data-search="<?php echo $search; ?>">
				<a class="person" href="<?php echo $this->Html->url(array('action' => 'view', $x['id'])); ?>">
					<span class="ui-avatar ui-avatar--lg"><?php echo $this->Ui->initials($x['prenom'] ?: $x['nom'], $x['prenom'] ? $x['nom'] : ''); ?></span>
					<span class="person__main">
						<b><?php echo h($name !== '' ? $name : $x['username']); ?></b>
						<small><?php echo h($x['username']); ?></small>
						<span class="person__tags">
							<span class="ui-tag ui-tag--line"><?php echo h($u['Role']['role'] ?? '—'); ?></span>
							<?php echo $active($x['etat']) ? '<span class="ui-tag ui-tag--ok">' . h($x['etat']) . '</span>' : '<span class="ui-tag ui-tag--muted">' . h($x['etat'] ?: '—') . '</span>'; ?>
						</span>
					</span>
					<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<div class="ui-list-empty" data-list-noresult hidden>
		<?php echo $this->Icon->svg('search'); ?>
		<b>Aucun compte trouvé</b>
		<p>Aucun utilisateur ne correspond à cette recherche ou à ce rôle.</p>
	</div>
</div>
