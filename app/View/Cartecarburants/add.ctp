<?php
/** Nouvelle carte carburant. Posts to CartecarburantsController::add() (unchanged). Form: Elements/forms/cartecarburant.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouvelle carte carburant');
$this->set('pageSubtitle', 'Enregistrez une carte remise à un collaborateur.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux cartes', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/cartecarburant', array('cancel' => array('action' => 'index'), 'isEdit' => false));
