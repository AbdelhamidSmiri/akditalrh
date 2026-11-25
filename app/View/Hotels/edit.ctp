<?php
/** Modifier un hôtel (Admin). Posts to HotelsController::edit(). Form: Elements/forms/hotel.ctp */
$id = $this->Form->value('Hotel.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier l’hôtel');
$this->set('pageSubtitle', (string)$this->Form->value('Hotel.hotel'));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour à l’hôtel', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/hotel', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
