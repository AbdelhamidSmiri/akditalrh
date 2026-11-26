<?php
/** Nouveau rôle. Posts to RolesController::add() (unchanged). Form: Elements/forms/role.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouveau rôle');
$this->set('pageSubtitle', 'Un rôle regroupe des utilisateurs qui partagent les mêmes droits.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux rôles', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/role', array('cancel' => array('action' => 'index'), 'isEdit' => false));
