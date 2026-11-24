<?php
/**
 * Shared <head> assets for every layout. Params: legacy (bool, load Bootstrap + old CSS).
 * All assets are local; versions bust on rebuild via filemtime.
 */
$legacy = isset($legacy) ? $legacy : true;
$asset = function ($path) {
	$file = WWW_ROOT . str_replace('/', DS, $path);
	$v = is_file($file) ? filemtime($file) : '1';
	return h($this->request->webroot . $path . '?v=' . $v);
};
?>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="#FFFFFF">
	<meta name="color-scheme" content="light dark">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="default">
	<meta name="apple-mobile-web-app-title" content="MGR Akdital">
	<title><?php echo h(strip_tags((string)$this->fetch('title'))); ?> · MGR Akdital</title>
	<link rel="icon" type="image/png" href="<?php echo $this->request->webroot; ?>img/favicon.png">
	<link rel="apple-touch-icon" href="<?php echo $this->request->webroot; ?>img/favicon.png">
	<link rel="preload" href="<?php echo $this->request->webroot; ?>dist/fonts/figtree-latin.woff2" as="font" type="font/woff2" crossorigin>
	<script>
		/* Apply a pinned theme before first paint (no flash). */
		try { var t = localStorage.getItem('mgr-theme'); if (t === 'dark' || t === 'light') document.documentElement.setAttribute('data-theme', t); } catch (e) {}
	</script>
<?php if ($legacy): ?>
	<link rel="stylesheet" href="<?php echo $asset('css/fontawesome.css'); ?>">
	<link rel="stylesheet" href="<?php echo $asset('css/bootstrap.css'); ?>">
	<link rel="stylesheet" href="<?php echo $asset('css/akdital_style.css'); ?>">
<?php endif; ?>
	<link rel="stylesheet" href="<?php echo $asset('dist/mgr.min.css'); ?>">
	<script src="<?php echo $asset('dist/mgr.min.js'); ?>" defer></script>
<?php if ($legacy): ?>
	<script src="<?php echo $asset('dist/vendor/bootstrap.bundle.min.js'); ?>" defer></script>
	<script src="<?php echo $asset('js/search_table.js'); ?>" defer></script>
<?php endif; ?>
