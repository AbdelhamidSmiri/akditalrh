<?php
/**
 * Connexion. Same form as before (data[User][username], data[User][password], CSRF token);
 * UsersController::login() is untouched. The old "Se souvenir de moi" checkbox had no name and
 * did nothing, so it is not shown.
 */
$this->assign('title', 'Connexion');
$this->assign('bodyClass', 'auth');
App::uses('GoogleSignIn', 'Lib');
$google = GoogleSignIn::enabled();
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

			<?php if ($google): ?>
				<div class="auth-or" role="separator"><span>ou</span></div>
				<a class="auth-google" href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'google_login')); ?>" data-google>
					<svg class="auth-google__g" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
					<span>Se connecter avec Google</span>
				</a>
			<?php endif; ?>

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
	var g = document.querySelector('[data-google]');
	if (g) g.addEventListener('click', function () { g.classList.add('is-loading'); g.setAttribute('aria-busy', 'true'); });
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
