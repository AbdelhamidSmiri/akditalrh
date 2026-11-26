<?php
/**
 * Sign-in layout (login, MFA challenge). No Bootstrap, no legacy CSS.
 * Views render their own flash inline; anything left over shows as a toast.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<?php echo $this->element('shell/head', array('legacy' => false)); ?>
</head>
<body class="auth">
	<?php echo $this->fetch('content'); ?>
	<?php echo $this->element('shell/flash'); ?>
</body>
</html>
