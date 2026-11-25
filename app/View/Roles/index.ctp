<?php
/** Rôles (Admin). Data: RolesController::index() (each role with its User[]). Same view / edit / delete actions. */
$this->assign('title', 'Rôles');
$this->set('pageSubtitle', 'Les rôles décident des menus de chaque utilisateur et de son plafond hôtel.');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Nouveau rôle', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
$userCounts = isset($userCounts) ? $userCounts : array();
$cnt = function ($row) use ($userCounts) { return isset($userCounts[$row['Role']['id']]) ? $userCounts[$row['Role']['id']] : count($row['User'] ?? array()); };
usort($roles, function ($a, $b) use ($cnt) { return $cnt($b) - $cnt($a); });
?>
<div class="ui-list" data-list data-noun="rôle">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Rechercher un rôle…" autocomplete="off" enterkeyhint="search">
		</label>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo count($roles); ?> rôles</span>
	</div>
	<?php if (empty($roles)): ?>
		<div class="ui-list-empty"><?php echo $this->Icon->svg('shield'); ?><b>Aucun rôle</b><p>Créez les rôles avant d’ajouter des utilisateurs.</p></div>
	<?php else: ?>
		<ul class="set-grid">
			<?php foreach ($roles as $row): $r = $row['Role']; $n = $cnt($row); $cap = (float)$r['plafond_hotel']; ?>
				<li data-item data-status="all" data-search="<?php echo $this->Ui->searchText(array($r['role'])); ?>">
					<article class="set-card">
						<a class="set-card__link" href="<?php echo $this->Html->url(array('action' => 'view', $r['id'])); ?>">
							<span class="set-card__ico"><?php echo $this->Icon->svg('shield'); ?></span>
							<span class="set-card__main"><b><?php echo h($r['role']); ?></b><small><?php echo $n; ?> utilisateur<?php echo $n > 1 ? 's' : ''; ?></small></span>
						</a>
						<dl class="set-card__facts">
							<div><dt>Plafond hôtel</dt><dd><?php echo $cap > 0 ? $this->Fleet->money($cap) . ' / nuit' : 'Pas d’hôtel'; ?></dd></div>
						</dl>
						<div class="set-card__actions">
							<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $r['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
							<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $r['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer le rôle ' . $r['role'] . ($n ? ' ? ' . $n . ' utilisateur(s) l’ont encore.' : ' ?') . ' Cette action est définitive.')); ?>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden><?php echo $this->Icon->svg('search'); ?><b>Aucun rôle trouvé</b><p>Aucun rôle ne correspond à cette recherche.</p></div>
	<?php endif; ?>
</div>
