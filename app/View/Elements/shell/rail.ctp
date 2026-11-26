<?php
/**
 * Desktop navigation rail (>= 992px). Structure comes from NavHelper::sections().
 */
$create = $this->Nav->createItems();
?>
<aside class="app-rail" aria-label="Navigation principale">
	<?php if (!empty($create)): ?>
		<details class="app-rail__create">
			<summary><?php echo $this->Icon->svg('plus'); ?> Nouvelle demande <?php echo $this->Icon->svg('chevron-down', 'ui-ico--sm chev'); ?></summary>
			<ul>
				<?php foreach ($create as $c): ?>
					<li><?php echo $this->Html->link($this->Icon->svg($c['icon']) . ' ' . h($c['label']), $c['url'], array('escape' => false)); ?></li>
				<?php endforeach; ?>
			</ul>
		</details>
	<?php endif; ?>

	<nav>
		<?php foreach ($this->Nav->sections() as $section): ?>
			<?php if (!empty($section['label'])): ?>
				<div class="ui-nav__label"><?php echo h($section['label']); ?></div>
			<?php endif; ?>
			<ul class="ui-nav">
				<?php foreach ($section['entries'] as $entry): ?>
					<li>
						<?php if (!empty($entry['items'])):
							$open = $this->Nav->groupActive($entry); ?>
							<details<?php echo $open ? ' open' : ''; ?>>
								<summary><?php echo $this->Icon->svg($entry['icon']); ?> <?php echo h($entry['label']); ?> <?php echo $this->Icon->svg('chevron-down', 'ui-ico--sm chev'); ?></summary>
								<ul class="ui-nav__sub">
									<?php foreach ($entry['items'] as $item): ?>
										<li><?php echo $this->Html->link(h($item['label']), $item['url'], array('escape' => false) + ($this->Nav->isActive($item) ? array('aria-current' => 'page') : array())); ?></li>
									<?php endforeach; ?>
								</ul>
							</details>
						<?php else: ?>
							<?php echo $this->Html->link(
								$this->Icon->svg($entry['icon']) . ' ' . h($entry['label']),
								$entry['url'],
								array('escape' => false) + ($this->Nav->isActive($entry) ? array('aria-current' => 'page') : array())
							); ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endforeach; ?>
	</nav>

	<div class="app-rail__foot">
		<?php echo $this->Html->link(
			$this->Icon->svg('log-out') . ' Se déconnecter',
			array('controller' => 'users', 'action' => 'logout'),
			array('escape' => false)
		); ?>
	</div>
</aside>
