<?php
/** Modifier un véhicule. Posts to VoituresController::edit() (unchanged). Form: Elements/forms/voiture.ctp */
$id = $this->Form->value('Voiture.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier le véhicule');
$this->set('pageSubtitle', trim($this->Form->value('Voiture.marque') . ' ' . $this->Form->value('Voiture.modele') . ' · ' . $this->Form->value('Voiture.immatriculation'), ' ·'));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au véhicule', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/voiture', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
