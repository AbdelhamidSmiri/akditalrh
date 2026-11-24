<!DOCTYPE html>
<html lang="fr">
<head>
<?php echo $this->element('shell/head', array('legacy' => true)); ?>
</head>
<body>
	<div id="container" class="container-fluid">
		<?php echo $this->fetch('content'); ?>
	</div>
	<?php echo $this->element('shell/flash'); ?>
</body>
</html>
