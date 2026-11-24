<?php
$title = strip_tags((string)$this->fetch('title'));
$nom = AuthComponent::user('nom');
$prenom = AuthComponent::user('prenom');
$fullName = trim($nom . ' ' . $prenom);
$role = AuthComponent::user('Role.role');
$home = $this->Nav->isAgence()
	? array('controller' => 'volreservations', 'action' => 'agence_index')
	: array('controller' => 'users', 'action' => 'dashboard');
?>
<header class="app-top">
	<a class="app-top__brand" href="<?php echo $this->Html->url($home); ?>" aria-label="MGR Akdital, accueil">
		<img class="logo-full" src="<?php echo $this->request->webroot; ?>img/svg/akdital-logo.svg" alt="Akdital" width="131" height="34">
		<img class="logo-dark" src="<?php echo $this->request->webroot; ?>img/svg/akdital-logo-dark.svg" alt="Akdital" width="131" height="34">
		<img class="logo-mark" src="<?php echo $this->request->webroot; ?>img/svg/akdital-mark.svg" alt="" width="30" height="30">
	</a>
	<div class="app-top__bar">
		<div class="app-top__crumb">
			<span>Moyens généraux</span>
			<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm'); ?>
			<strong><?php echo h($title); ?></strong>
		</div>
		<span class="app-top__title" aria-hidden="true"><?php echo h($title); ?></span>
		<div class="app-top__actions">
			<details class="ui-user">
				<summary aria-label="Compte de <?php echo h($fullName); ?>">
					<span class="ui-avatar"><?php echo $this->Ui->initials($nom, $prenom); ?></span>
					<span class="ui-user__who"><b><?php echo h($fullName); ?></b><small><?php echo h($role); ?></small></span>
					<?php echo $this->Icon->svg('chevron-down', 'ui-ico--sm app-desktop-only'); ?>
				</summary>
				<div class="ui-user__menu" role="menu">
					<div class="ui-menu-head">
						<span class="ui-avatar ui-avatar--lg"><?php echo $this->Ui->initials($nom, $prenom); ?></span>
						<div><b><?php echo h($fullName); ?></b><small><?php echo h($role); ?></small></div>
					</div>
					<div class="ui-menu-sep"></div>
					<div class="ui-nav__label ui-menu-label">Apparence</div>
					<?php echo $this->element('shell/theme_switch'); ?>
					<div class="ui-menu-sep"></div>
					<?php echo $this->Html->link(
						$this->Icon->svg('log-out') . ' Se déconnecter',
						array('controller' => 'users', 'action' => 'logout'),
						array('class' => 'ui-menu-item ui-menu-item--danger', 'escape' => false, 'role' => 'menuitem')
					); ?>
				</div>
			</details>
		</div>
	</div>
</header>
