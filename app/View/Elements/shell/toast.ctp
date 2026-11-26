<?php
/**
 * One toast. Params: kind (success|error|warning|info), icon, message.
 */
$kind = isset($kind) ? $kind : 'info';
?>
<div class="ui-toast ui-toast--<?php echo h($kind); ?>" role="<?php echo $kind === 'error' ? 'alert' : 'status'; ?>">
	<?php echo $this->Icon->svg(isset($icon) ? $icon : 'info'); ?>
	<div><?php echo h((string)$message); ?></div>
	<button type="button" data-toast-close aria-label="Fermer"><?php echo $this->Icon->svg('x', 'ui-ico--sm'); ?></button>
</div>
