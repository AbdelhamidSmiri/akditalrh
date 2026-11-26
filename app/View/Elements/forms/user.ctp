<?php
/**
 * User account form, shared by Users/add and Users/edit. Same fields as before (role_id, username,
 * password, nom, prenom), posted to the unchanged controller actions. On edit an empty password keeps
 * the current one (User::beforeValidate). The password field never carries a value back to the page.
 * Vars: $roles (list), $cancel (url array), $isEdit.
 */
$isEdit = !empty($isEdit);
$f = function ($name, $label, array $o = array()) {
	return $this->element('ui/field', array('name' => $name, 'label' => $label) + $o);
};
$alert = $this->Icon->svg('circle-alert');
$pwError = $this->Form->isFieldError('password');
?>
<div class="ui-flow">
	<div class="ui-flow__main">
		<?php echo $this->Form->create('User', array('id' => 'user-form', 'data-flow' => '', 'novalidate' => true)); ?>
		<?php if ($isEdit) echo $this->Form->hidden('id'); ?>
		<section class="ui-panel" data-step aria-labelledby="us-s1">
			<div class="ui-panel__head">
				<h2 id="us-s1">Identité</h2>
				<p>Le nom affiché dans les demandes, les listes et les e-mails.</p>
			</div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('prenom', 'Prénom', array('required' => true, 'error' => 'Saisissez le prénom.', 'attrs' => array('autocomplete' => 'off'))); ?>
					<?php echo $f('nom', 'Nom', array('required' => true, 'error' => 'Saisissez le nom.', 'attrs' => array('autocomplete' => 'off'))); ?>
				</div>
			</div>

			<div class="ui-panel__head"><h2>Compte</h2><p>L’identifiant de connexion et le rôle, qui décide des menus et des droits.</p></div>
			<div class="ui-panel__body">
				<div class="ui-grid-2">
					<?php echo $f('username', 'Identifiant de connexion', array('icon' => 'user', 'required' => true, 'error' => 'Saisissez l’identifiant.', 'help' => 'En général l’adresse e-mail professionnelle.', 'attrs' => array('autocomplete' => 'off', 'autocapitalize' => 'none', 'spellcheck' => 'false'))); ?>
					<?php echo $f('role_id', 'Rôle', array('type' => 'select', 'icon' => 'shield', 'options' => $roles, 'empty' => 'Choisissez un rôle', 'required' => true, 'error' => 'Choisissez un rôle.')); ?>
				</div>
				<div class="ui-field<?php echo $pwError ? ' is-invalid' : ''; ?>"<?php echo $isEdit ? '' : ' data-required'; ?>>
					<label for="us-pw">Mot de passe<?php if ($isEdit): ?> <span class="opt">(laisser vide pour le conserver)</span><?php endif; ?></label>
					<div class="ui-input-ico ui-pw">
						<?php echo $this->Icon->svg('key-round'); ?>
						<?php echo $this->Form->password('password', array('id' => 'us-pw', 'value' => '', 'autocomplete' => 'new-password')); ?>
						<button type="button" class="ui-pw__toggle" aria-label="Afficher le mot de passe" aria-pressed="false"><?php echo $this->Icon->svg('eye'); ?></button>
					</div>
					<ul class="pw-rules" id="us-rules" aria-live="polite">
						<li data-rule="length">8 caractères minimum</li>
						<li data-rule="letter">Au moins une lettre</li>
						<li data-rule="digit">Au moins un chiffre</li>
					</ul>
					<p class="ui-field__error"><?php echo $alert; ?><span><?php echo $pwError ? h(strip_tags($this->Form->error('password', null, array('wrap' => false)))) : 'Choisissez un mot de passe.'; ?></span></p>
				</div>
			</div>

			<div class="ui-panel__foot">
				<?php echo $this->Html->link('Annuler', $cancel, array('class' => 'ui-btn ui-btn--ghost')); ?>
				<span class="hint">Communiquez le mot de passe à la personne par un canal sûr.</span>
				<button type="submit" class="ui-btn ui-btn--primary"><?php echo $this->Icon->svg('check'); ?> <?php echo $isEdit ? 'Enregistrer' : 'Créer le compte'; ?></button>
			</div>
		</section>
		<?php echo $this->Form->end(); ?>
	</div>
	<aside class="ui-flow__aside" aria-label="Rôles">
		<div class="ui-summary">
			<div class="ui-summary__head"><span class="ui-module__count"><?php echo $this->Icon->svg('shield'); ?></span> Ce que voit chaque rôle</div>
			<dl>
				<div><dt>Admin</dt><dd>Tout le menu, Paramètres compris.</dd></div>
				<div><dt>Agence</dt><dd>Les billets à émettre et leur suivi.</dd></div>
				<div><dt>Autres</dt><dd>Leurs demandes de billets et d’hôtels.</dd></div>
			</dl>
			<p class="ui-summary__note"><?php echo $this->Icon->svg('info'); ?> Pour les rôles sensibles, la double authentification est demandée à la première connexion.</p>
		</div>
	</aside>
</div>
<script>
(function () {
	var form = document.getElementById('user-form'), pw = document.getElementById('us-pw'), rules = document.getElementById('us-rules');
	var field = pw.closest('.ui-field'), required = <?php echo $isEdit ? 'false' : 'true'; ?>;
	var test = { length: function (v) { return v.length >= 8; }, letter: function (v) { return /[A-Za-z]/.test(v); }, digit: function (v) { return /[0-9]/.test(v); } };
	function check() {
		var v = pw.value, ok = true;
		rules.querySelectorAll('[data-rule]').forEach(function (li) {
			var pass = test[li.dataset.rule](v);
			li.classList.toggle('is-ok', v !== '' && pass);
			li.classList.toggle('is-bad', v !== '' && !pass);
			ok = ok && pass;
		});
		return v === '' ? !required : ok;
	}
	pw.addEventListener('input', function () { check(); field.classList.remove('is-invalid'); });
	form.querySelector('.ui-pw__toggle').addEventListener('click', function () {
		var show = pw.type === 'password';
		pw.type = show ? 'text' : 'password';
		this.setAttribute('aria-pressed', String(show));
		this.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
	});
	form.addEventListener('submit', function (e) {
		if (pw.value !== '' && !check()) {
			e.preventDefault(); e.stopImmediatePropagation();
			field.querySelector('.ui-field__error span').textContent = 'Le mot de passe doit faire 8 caractères et contenir une lettre et un chiffre.';
			field.classList.add('is-invalid'); pw.focus();
		}
	}, true);
	check();
})();
</script>
