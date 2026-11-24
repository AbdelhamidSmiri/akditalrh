<?php
/** Modifier la carte carburant. Posts to CartecarburantsController::edit() (unchanged). Form: Elements/forms/cartecarburant.ctp */
$id = $this->Form->value('Cartecarburant.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier la carte carburant');
$this->set('pageSubtitle', (string)($this->Form->value('Cartecarburant.carte_labelle')));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour à la carte', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/cartecarburant', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
