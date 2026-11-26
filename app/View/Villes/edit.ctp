<?php
/** Modifier la ville. Posts to VillesController::edit() (unchanged). Form: Elements/forms/ville.ctp */
$id = $this->Form->value('Ville.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier la ville');
$this->set('pageSubtitle', (string)($this->Form->value('Ville.ville')));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour à la ville', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/ville', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
