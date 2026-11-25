<?php
/** Nouvel utilisateur (Admin). Posts to UsersController::add() (unchanged). Form: Elements/forms/user.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouvel utilisateur');
$this->set('pageSubtitle', 'Créez un compte pour un collaborateur, une agence ou un service.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux utilisateurs', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/user', array('cancel' => array('action' => 'index'), 'isEdit' => false));
