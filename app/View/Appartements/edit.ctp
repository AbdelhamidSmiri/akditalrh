<?php
/** Modifier un appartement. Posts to AppartementsController::edit() (unchanged fields). Form: Elements/forms/appartement.ctp */
$id = $this->Form->value('Appartement.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier l’appartement');
$this->set('pageSubtitle', (string)$this->Form->value('Appartement.nom'));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour à l’appartement', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/appartement', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
