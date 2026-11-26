<?php
/**
 * Mobile bottom tab bar (< 992px). Tabs come from NavHelper::tabs().
 */
$tabs = $this->Nav->tabs();
if (empty($tabs)) {
	return;
}
$anyActive = $this->Nav->anyTabActive();
?>
<nav class="app-tabbar" aria-label="Navigation" style="grid-template-columns: repeat(<?php echo count($tabs); ?>, 1fr)">
	<?php foreach ($tabs as $tab): ?>
		<?php if ($tab['type'] === 'create'): ?>
			<button type="button" class="tab-create" data-sheet-open="<?php echo h($tab['sheet']); ?>" aria-haspopup="dialog">
				<span class="plate"><?php echo $this->Icon->svg($tab['icon']); ?></span>
				<span class="lbl"><?php echo h($tab['label']); ?></span>
			</button>
		<?php elseif ($tab['type'] === 'sheet'): ?>
			<button type="button" data-sheet-open="<?php echo h($tab['sheet']); ?>" aria-haspopup="dialog"<?php echo (!empty($tab['activeWhenOther']) && !$anyActive) ? ' aria-current="page"' : ''; ?>>
				<?php echo $this->Icon->svg($tab['icon']); ?><span><?php echo h($tab['label']); ?></span>
			</button>
		<?php else: ?>
			<?php echo $this->Html->link(
				$this->Icon->svg($tab['icon']) . '<span>' . h($tab['label']) . '</span>',
				$tab['url'],
				array('escape' => false) + ($this->Nav->tabActive($tab) ? array('aria-current' => 'page') : array())
			); ?>
		<?php endif; ?>
	<?php endforeach; ?>
</nav>
