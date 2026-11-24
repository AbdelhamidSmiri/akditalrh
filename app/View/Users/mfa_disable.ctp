<?php
/**
 * MFA deactivation: confirms with a current code. Posts data[User][code] as before.
 */
?>
<section class="ui-module mfa-card mfa-card--narrow" aria-labelledby="mfa-off-title">
	<div class="ui-module__head">
		<h2 class="ui-module__tab" id="mfa-off-title"><span class="ui-module__count"><?php echo $this->Icon->svg('shield'); ?></span> Désactiver la double authentification</h2>
	</div>
	<div class="ui-panel__body">
		<p class="ui-alert ui-alert--warn"><?php echo $this->Icon->svg('triangle-alert'); ?><span>Sans double authentification, votre compte n’est plus protégé que par le mot de passe.</span></p>
		<?php echo $this->Form->create('User', array('class' => 'mfa-form', 'novalidate' => true)); ?>
			<div class="ui-field">
				<label for="mfa-off-code">Code actuel de votre application</label>
				<?php echo $this->Form->text('code', array('id' => 'mfa-off-code', 'class' => 'otp-input', 'inputmode' => 'numeric', 'pattern' => '[0-9]{6}', 'maxlength' => 6, 'autocomplete' => 'one-time-code', 'placeholder' => '••••••')); ?>
			</div>
			<div class="mfa-actions">
				<button type="submit" class="ui-btn ui-btn--secondary"><?php echo $this->Icon->svg('ban'); ?> Désactiver</button>
				<?php echo $this->Html->link('Annuler', array('action' => 'view'), array('class' => 'ui-btn ui-btn--ghost')); ?>
			</div>
		<?php echo $this->Form->end(); ?>
	</div>
</section>
