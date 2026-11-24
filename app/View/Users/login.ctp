<?php
/**
 * Connexion. Same form as before (data[User][username], data[User][password], CSRF token);
 * UsersController::login() is untouched. The old "Se souvenir de moi" checkbox had no name and
 * did nothing, so it is not shown.
 */
$this->assign('title', 'Connexion');
$this->assign('bodyClass', 'auth');
?>
<div class="auth-shell">
	<?php echo $this->element('shell/auth_visual'); ?>

	<main class="auth-panel" id="main">
		<div class="auth-card">
			<img class="auth-card__logo logo-full" src="<?php echo $this->request->webroot; ?>img/svg/akdital-logo.svg" alt="Akdital, des soins et des liens" width="177" height="46">
			<img class="auth-card__logo logo-dark" src="<?php echo $this->request->webroot; ?>img/svg/akdital-logo-dark.svg" alt="Akdital, des soins et des liens" width="177" height="46">

			<h1>Connexion</h1>
			<p class="auth-card__lead">Accédez à vos demandes de billets et d’hôtels, et à la logistique des moyens généraux.</p>

			<?php
			foreach (array('error', 'warning', 'info', 'success', 'flash', 'default') as $k) {
				echo $this->Flash->render($k, array('element' => 'Flash/inline'));
			}
			?>

			<?php echo $this->Form->create('User', array('class' => 'auth-form', 'novalidate' => true, 'id' => 'login-form')); ?>
				<div class="ui-field">
					<label for="lg-user">E-mail ou identifiant</label>
					<?php echo $this->Form->text('username', array(
						'id' => 'lg-user', 'autocomplete' => 'username', 'autocapitalize' => 'none', 'spellcheck' => 'false',
						'autocorrect' => 'off', 'inputmode' => 'email', 'required' => true, 'autofocus' => true,
						'placeholder' => 'prenom.nom@akdital.ma',
					)); ?>
				</div>
				<div class="ui-field">
					<label for="lg-pass">Mot de passe</label>
					<div class="auth-pass">
						<?php echo $this->Form->password('password', array('id' => 'lg-pass', 'autocomplete' => 'current-password', 'required' => true, 'value' => '')); ?>
						<button type="button" class="auth-pass__toggle" data-pass-toggle aria-label="Afficher le mot de passe" aria-pressed="false"><?php echo $this->Icon->svg('eye'); ?></button>
					</div>
					<p class="auth-caps" data-caps><?php echo $this->Icon->svg('triangle-alert'); ?> Verrouillage majuscules activé</p>
				</div>
				<button type="submit" class="ui-btn ui-btn--primary ui-btn--block">Se connecter <?php echo $this->Icon->svg('arrow-right'); ?></button>
			<?php echo $this->Form->end(); ?>

			<p class="auth-help">Mot de passe oublié ou compte bloqué ? Contactez l’équipe des moyens généraux.</p>
		</div>
		<p class="auth-foot"><?php echo $this->Icon->svg('shield'); ?> Connexion chiffrée · double authentification pour les administrateurs</p>
	</main>
</div>

<script>
(function () {
	var form = document.getElementById('login-form');
	var pass = document.getElementById('lg-pass');
	var toggle = document.querySelector('[data-pass-toggle]');
	toggle.addEventListener('click', function () {
		var show = pass.type === 'password';
		pass.type = show ? 'text' : 'password';
		toggle.setAttribute('aria-pressed', String(show));
		toggle.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
		pass.focus();
	});
	var caps = document.querySelector('[data-caps]');
	pass.addEventListener('keyup', function (e) {
		if (e.getModifierState) caps.classList.toggle('is-on', e.getModifierState('CapsLock'));
	});
	form.addEventListener('submit', function (e) {
		var user = document.getElementById('lg-user');
		if (!user.value.trim()) { e.preventDefault(); user.focus(); return; }
		if (!pass.value) { e.preventDefault(); pass.focus(); return; }
		var btn = form.querySelector('[type="submit"]');
		btn.classList.add('is-loading');
		btn.setAttribute('aria-busy', 'true');
	});
})();
</script>
