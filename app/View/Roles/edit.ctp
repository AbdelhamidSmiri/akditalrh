<?php
/** Modifier le rôle. Posts to RolesController::edit() (unchanged). Form: Elements/forms/role.ctp */
$id = $this->Form->value('Role.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier le rôle');
$this->set('pageSubtitle', (string)($this->Form->value('Role.role')));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au rôle', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/role', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
