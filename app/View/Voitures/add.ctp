<?php
/** Nouveau véhicule. Posts to VoituresController::add() (unchanged). Form: Elements/forms/voiture.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouveau véhicule');
$this->set('pageSubtitle', 'Ajoutez une voiture de fonction ou de service au parc.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au parc', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/voiture', array('cancel' => array('action' => 'index'), 'isEdit' => false));
