<?php
/** Rôle (Admin). Data: RolesController::view() ($role with User[]). */
$r = $role['Role'];
$users = (array)($role['User'] ?? array());
usort($users, function ($a, $b) { return strcasecmp((string)$a['nom'], (string)$b['nom']); });
$cap = (float)$r['plafond_hotel'];
$this->assign('title', 'Rôle ' . $r['role']);
$this->set('pageSubtitle', count($users) . ' utilisateur' . (count($users) > 1 ? 's' : '') . ' · plafond hôtel ' . ($cap > 0 ? html_entity_decode(strip_tags($this->Fleet->money($cap))) . ' / nuit' : 'aucun'));
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $r['id']), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
	. $this->Form->postLink($this->Icon->svg('trash-2') . ' Supprimer', array('action' => 'delete', $r['id']), array('class' => 'ui-btn ui-btn--danger-ghost', 'escape' => false, 'confirm' => 'Supprimer le rôle ' . $r['role'] . ' ? Cette action est définitive.'))
);
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux rôles', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>
<div class="ui-detail">
	<div class="ui-detail__main">
		<section class="ui-module" aria-labelledby="m-users">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-users"><span class="ui-module__count"><?php echo count($users); ?></span>Utilisateurs</h2>
				<?php echo $this->Html->link('Ajouter ' . $this->Icon->svg('chevron-right', 'ui-ico--sm'), array('controller' => 'users', 'action' => 'add'), array('class' => 'ui-module__more', 'escape' => false)); ?></div>
			<?php if ($users): ?>
				<ul class="set-people">
					<?php foreach ($users as $u): ?>
						<li><a class="person person--flat" href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'view', $u['id'])); ?>">
							<span class="ui-avatar"><?php echo $this->Ui->initials($u['prenom'] ?? '', $u['nom'] ?? ''); ?></span>
							<span class="person__main"><b><?php echo h(trim(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '')) ?: $u['username']); ?></b><small><?php echo h($u['username']); ?></small></span>
							<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
						</a></li>
					<?php endforeach; ?>
				</ul>
			<?php else: ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('users', 'ui-ico--sm'); ?> Aucun utilisateur n’a ce rôle.</p>
			<?php endif; ?>
		</section>
	</div>
	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-info">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-info"><span class="ui-module__count"><?php echo $this->Icon->svg('shield'); ?></span>Rôle</h2></div>
			<dl class="ui-dl">
				<div><dt>Nom</dt><dd><?php echo h($r['role']); ?></dd></div>
				<div><dt>Plafond hôtel</dt><dd><?php echo $cap > 0 ? $this->Fleet->money($cap) . ' / nuit' : 'Aucun'; ?></dd></div>
			</dl>
		</section>
	</aside>
</div>
