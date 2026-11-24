<!DOCTYPE html>
<html lang="fr">
<head>
<?php echo $this->element('shell/head', array('legacy' => true)); ?>
	<link rel="stylesheet" href="<?php echo $this->request->webroot; ?>css/sidebar_styles.css">
	<script src="<?php echo $this->request->webroot; ?>js/lucide.min.js" defer></script>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			if (window.lucide && typeof window.lucide.createIcons === 'function') { window.lucide.createIcons(); }
		});
	</script>
</head>
<body>
	<?php echo $this->fetch('content'); ?>
	<?php echo $this->element('shell/flash'); ?>
</body>
</html>
