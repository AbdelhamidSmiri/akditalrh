<?php
/** Nouvelle ville. Posts to VillesController::add() (unchanged). Form: Elements/forms/ville.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouvelle ville');
$this->set('pageSubtitle', 'Ajoutez une ville pour y rattacher des sites, des hôtels et des appartements.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux villes', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/ville', array('cancel' => array('action' => 'index'), 'isEdit' => false));
