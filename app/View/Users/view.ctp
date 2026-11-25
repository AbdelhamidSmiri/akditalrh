<?php
/**
 * Fiche utilisateur / mon profil. Data: UsersController::view() ($user with Role, Site, Reservation[],
 * Volreservation[]; $mfaRequired). Non-admins only ever see their own profile (controller rule).
 */
$u = $user['User'];
$isAdmin = AuthComponent::user('Role.role') === 'Admin';
$isMe = (int)$u['id'] === (int)AuthComponent::user('id');
$name = trim(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? ''));
$role = $user['Role']['role'] ?? '';
$etat = trim((string)$u['etat']);
$active = in_array(strtolower($etat), array('actif', 'active', '1'), true);
$flights = (array)($user['Volreservation'] ?? array());
$stays = (array)($user['Reservation'] ?? array());
$this->assign('title', $isMe ? 'Mon profil' : ($name ?: 'Utilisateur'));
$this->set('pageSubtitle', $isMe ? 'Votre compte, votre rôle et la sécurité de connexion.' : trim($role . ($u['username'] ? ' · ' . $u['username'] : ''), ' ·'));
if ($isAdmin) {
	$this->assign('pageActions', $this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $u['id']), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
}
$lastOf = function (array $rows) {
	$d = null;
	foreach ($rows as $r) {
		if (!empty($r['created']) && ($d === null || $r['created'] > $d)) {
			$d = $r['created'];
		}
	}
	return $d;
};
?>
<?php if ($isAdmin && !$isMe): ?>
	<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux utilisateurs', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>
<?php endif; ?>

<div class="ui-detail">
	<div class="ui-detail__main">
		<article class="profile-hero" aria-label="Utilisateur">
			<span class="profile-hero__avatar"><?php echo $this->Ui->initials($u['prenom'] ?? '', $u['nom'] ?? ''); ?></span>
			<div class="profile-hero__main">
				<h2><?php echo h($name ?: $u['username']); ?></h2>
				<p><?php echo h($u['username']); ?></p>
				<div class="profile-hero__tags">
					<?php if ($role !== ''): ?><span class="ui-tag ui-tag--ink"><?php echo $this->Icon->svg('shield'); ?><?php echo h($role); ?></span><?php endif; ?>
					<?php if ($etat !== ''): ?><span class="ui-tag ui-tag--<?php echo $active ? 'ok' : 'muted'; ?>"><?php echo h($this->Fleet->title($etat)); ?></span><?php endif; ?>
					<span class="ui-tag ui-tag--<?php echo !empty($u['totp_enabled']) ? 'ok' : (!empty($mfaRequired) ? 'danger' : 'muted'); ?>"><?php echo $this->Icon->svg(!empty($u['totp_enabled']) ? 'shield' : 'circle-alert'); ?>MFA <?php echo !empty($u['totp_enabled']) ? 'activée' : 'désactivée'; ?></span>
				</div>
			</div>
		</article>

		<section class="ui-module" aria-labelledby="m-sec">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-sec"><span class="ui-module__count"><?php echo $this->Icon->svg('key-round'); ?></span>Double authentification</h2></div>
			<div class="carstat__body">
				<?php if (!empty($u['totp_enabled'])): ?>
					<p class="carstat__note carstat__note--ok"><?php echo $this->Icon->svg('circle-check', 'ui-ico--sm'); ?> Activée : un code de l’application d’authentification est demandé à chaque connexion.</p>
				<?php elseif (!empty($mfaRequired)): ?>
					<p class="carstat__note carstat__note--danger"><?php echo $this->Icon->svg('circle-alert', 'ui-ico--sm'); ?> Obligatoire pour le rôle <?php echo h($role); ?>, mais pas encore activée<?php echo $isMe ? '' : ' : elle sera demandée à la prochaine connexion'; ?>.</p>
				<?php else: ?>
					<p class="carstat__note"><?php echo $this->Icon->svg('info', 'ui-ico--sm'); ?> Désactivée. Elle ajoute un code à 6 chiffres à la connexion, depuis une application comme Google Authenticator.</p>
				<?php endif; ?>
				<?php if ($isMe): ?>
					<div class="profile-actions">
						<?php if (empty($u['totp_enabled'])): ?>
							<?php echo $this->Html->link($this->Icon->svg('shield') . ' Activer la double authentification', array('action' => 'mfa_setup'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
						<?php elseif (empty($mfaRequired)): ?>
							<?php echo $this->Html->link('Désactiver la double authentification', array('action' => 'mfa_disable'), array('class' => 'ui-btn ui-btn--danger-ghost')); ?>
						<?php else: ?>
							<span class="muted">Obligatoire pour votre rôle : elle ne peut pas être désactivée.</span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<section class="ui-module" aria-labelledby="m-act">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-act"><span class="ui-module__count"><?php echo $this->Icon->svg('history'); ?></span>Activité</h2></div>
			<div class="ui-figs profile-figs">
				<div class="ui-fig"><span class="ui-fig__label"><span class="dot"></span>Billets d’avion</span><span class="ui-fig__num"><?php echo count($flights); ?></span><span class="ui-fig__note"><?php $d = $lastOf($flights); echo $d ? 'dernière demande le ' . $this->Ui->date($d, true) : 'aucune demande'; ?></span></div>
				<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--ok"></span>Réservations d’hôtel</span><span class="ui-fig__num"><?php echo count($stays); ?></span><span class="ui-fig__note"><?php $d = $lastOf($stays); echo $d ? 'dernière demande le ' . $this->Ui->date($d, true) : 'aucune demande'; ?></span></div>
			</div>
		</section>
	</div>

	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-info">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-info"><span class="ui-module__count"><?php echo $this->Icon->svg('user'); ?></span>Informations</h2></div>
			<dl class="ui-dl">
				<div><dt>Prénom</dt><dd><?php echo h($u['prenom'] ?: '—'); ?></dd></div>
				<div><dt>Nom</dt><dd><?php echo h($u['nom'] ?: '—'); ?></dd></div>
				<div><dt>Identifiant</dt><dd><?php echo h($u['username'] ?: '—'); ?></dd></div>
				<div><dt>Rôle</dt><dd><?php echo h($role ?: '—'); ?></dd></div>
				<?php if (!empty($u['poste'])): ?><div><dt>Poste</dt><dd><?php echo h($u['poste']); ?></dd></div><?php endif; ?>
				<?php if (!empty($u['direction'])): ?><div><dt>Direction</dt><dd><?php echo h($u['direction']); ?></dd></div><?php endif; ?>
				<?php if (!empty($user['Site']['site'])): ?><div><dt>Site</dt><dd><?php echo h($user['Site']['site']); ?></dd></div><?php endif; ?>
				<?php if (!empty($u['tel'])): ?><div><dt>Téléphone</dt><dd><a href="tel:<?php echo h(preg_replace('/[^0-9+]/', '', $u['tel'])); ?>"><?php echo h($u['tel']); ?></a></dd></div><?php endif; ?>
				<div><dt>Créé le</dt><dd><?php echo $this->Ui->date($u['created'], true) ?: '—'; ?></dd></div>
			</dl>
		</section>
	</aside>
</div>
