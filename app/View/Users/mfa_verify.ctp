<?php
/**
 * MFA challenge after password sign-in. Posts data[User][code] as before (UsersController::mfa_verify()).
 */
$this->assign('title', 'Vérification en deux étapes');
?>
<div class="auth-shell">
	<?php echo $this->element('shell/auth_visual'); ?>

	<main class="auth-panel" id="main">
		<div class="auth-card">
			<img class="auth-card__logo logo-full" src="<?php echo $this->request->webroot; ?>img/svg/akdital-logo.svg" alt="Akdital, des soins et des liens" width="177" height="46">
			<img class="auth-card__logo logo-dark" src="<?php echo $this->request->webroot; ?>img/svg/akdital-logo-dark.svg" alt="Akdital, des soins et des liens" width="177" height="46">

			<h1>Vérification en deux étapes</h1>
			<p class="auth-card__lead">Ouvrez votre application d’authentification et saisissez le code à 6 chiffres affiché pour MGR Akdital.</p>

			<?php
			foreach (array('error', 'warning', 'info', 'success', 'flash', 'default') as $k) {
				echo $this->Flash->render($k, array('element' => 'Flash/inline'));
			}
			?>

			<?php echo $this->Form->create('User', array('class' => 'auth-form', 'novalidate' => true, 'id' => 'mfa-form')); ?>
				<div class="ui-field">
					<label for="mfa-code" class="sr-only">Code à 6 chiffres</label>
					<?php echo $this->Form->text('code', array(
						'id' => 'mfa-code', 'class' => 'otp-input', 'inputmode' => 'numeric', 'pattern' => '[0-9]{6}',
						'maxlength' => 6, 'autocomplete' => 'one-time-code', 'autofocus' => true, 'placeholder' => '••••••',
						'aria-describedby' => 'mfa-hint',
					)); ?>
					<p class="otp-hint" id="mfa-hint"><?php echo $this->Icon->svg('clock'); ?> Le code change toutes les 30 secondes.</p>
				</div>
				<button type="submit" class="ui-btn ui-btn--primary ui-btn--block"><?php echo $this->Icon->svg('shield'); ?> Vérifier</button>
			<?php echo $this->Form->end(); ?>

			<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Se déconnecter et changer de compte', array('action' => 'logout'), array('class' => 'auth-link', 'escape' => false)); ?>
		</div>
		<p class="auth-foot"><?php echo $this->Icon->svg('shield'); ?> Google Authenticator, Microsoft Authenticator ou toute app TOTP</p>
	</main>
</div>

<script>
(function () {
	var form = document.getElementById('mfa-form');
	var input = document.getElementById('mfa-code');
	var sent = false;
	input.addEventListener('input', function () {
		input.value = input.value.replace(/\D/g, '').slice(0, 6);
		if (input.value.length === 6 && !sent) { sent = true; form.requestSubmit ? form.requestSubmit() : form.submit(); }
	});
	form.addEventListener('submit', function (e) {
		if (input.value.replace(/\D/g, '').length !== 6) { e.preventDefault(); sent = false; input.focus(); return; }
		var btn = form.querySelector('[type="submit"]');
		btn.classList.add('is-loading');
	});
})();
</script>
