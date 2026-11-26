<?php
/**
 * MFA enrolment. The QR code is drawn locally from $otpauth (dist/qr.min.js): the TOTP secret is
 * no longer sent to a third-party QR service. Posts data[User][code] to mfa_enable as before.
 */
?>
<section class="ui-module mfa-card" aria-labelledby="mfa-title">
	<div class="ui-module__head">
		<h2 class="ui-module__tab" id="mfa-title"><span class="ui-module__count"><?php echo $this->Icon->svg('shield'); ?></span> Double authentification</h2>
	</div>
	<div class="mfa-setup">
		<div class="mfa-qr" data-qr="<?php echo h($otpauth); ?>" data-qr-label="QR code d’activation MFA"></div>
		<ol class="mfa-steps">
			<li>
				<div>
					<h3>Installez une application d’authentification</h3>
					<p>Google Authenticator, Microsoft Authenticator ou toute application TOTP sur votre téléphone.</p>
				</div>
			</li>
			<li>
				<div>
					<h3>Scannez le QR code</h3>
					<p>Dans l’application, ajoutez un compte puis scannez le code. Sans appareil photo, saisissez la clé :</p>
					<div class="mfa-key">
						<code id="mfa-secret"><?php echo h($secret); ?></code>
						<button type="button" class="ui-act" data-copy="mfa-secret"><?php echo $this->Icon->svg('file-text'); ?> Copier</button>
					</div>
				</div>
			</li>
			<li>
				<div>
					<h3>Confirmez avec un code</h3>
					<p>Saisissez le code à 6 chiffres affiché par l’application.</p>
					<?php echo $this->Form->create('User', array('url' => array('action' => 'mfa_enable'), 'class' => 'mfa-form', 'novalidate' => true)); ?>
						<div class="ui-field">
							<label for="mfa-enable-code" class="sr-only">Code de confirmation</label>
							<?php echo $this->Form->text('code', array('id' => 'mfa-enable-code', 'class' => 'otp-input', 'inputmode' => 'numeric', 'pattern' => '[0-9]{6}', 'maxlength' => 6, 'autocomplete' => 'one-time-code', 'placeholder' => '••••••')); ?>
						</div>
						<div class="mfa-actions">
							<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('shield'); ?> Activer la double authentification</button>
							<?php echo $this->Html->link('Annuler', array('action' => 'view'), array('class' => 'ui-btn ui-btn--ghost')); ?>
						</div>
					<?php echo $this->Form->end(); ?>
				</div>
			</li>
		</ol>
	</div>
</section>
<script src="<?php echo $this->request->webroot; ?>dist/qr.min.js?v=<?php echo (int)@filemtime(WWW_ROOT . 'dist' . DS . 'qr.min.js'); ?>" defer></script>
<script>
document.addEventListener('click', function (e) {
	var b = e.target.closest('[data-copy]');
	if (!b) return;
	var text = document.getElementById(b.dataset.copy).textContent.trim();
	(navigator.clipboard ? navigator.clipboard.writeText(text) : Promise.reject()).then(function () {
		if (window.mgrToast) window.mgrToast('Clé copiée dans le presse-papiers.', 'success');
	}, function () {
		if (window.mgrToast) window.mgrToast('Copie impossible : sélectionnez la clé manuellement.', 'warning');
	});
});
document.getElementById('mfa-enable-code').addEventListener('input', function () { this.value = this.value.replace(/\D/g, '').slice(0, 6); });
</script>
