<?php
/* Flash rendered inline next to a form (sign-in screens). The kind comes from the flash key. */
$message = isset($params['message']) ? $params['message'] : $message;
$kind = isset($key) && in_array($key, array('error', 'success', 'warning', 'info'), true) ? $key : 'info';
$icons = array('error' => 'circle-alert', 'success' => 'circle-check', 'warning' => 'triangle-alert', 'info' => 'info');
?>
<div class="auth-alert auth-alert--<?php echo $kind; ?>" role="<?php echo $kind === 'error' ? 'alert' : 'status'; ?>">
	<?php echo $this->Icon->svg($icons[$kind]); ?>
	<span><?php echo h((string)$message); ?></span>
</div>
