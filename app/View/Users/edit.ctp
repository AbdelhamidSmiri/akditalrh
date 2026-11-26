<?php
/** Modifier un utilisateur (Admin). Posts to UsersController::edit() (unchanged). Form: Elements/forms/user.ctp */
$id = $this->Form->value('User.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier l’utilisateur');
$this->set('pageSubtitle', trim($this->Form->value('User.prenom') . ' ' . $this->Form->value('User.nom')));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au profil', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/user', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
