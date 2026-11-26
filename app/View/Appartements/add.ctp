<?php
/** Nouvel appartement. Posts to AppartementsController::add() (unchanged fields). Form: Elements/forms/appartement.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouvel appartement');
$this->set('pageSubtitle', 'Ajoutez un logement de fonction pour pouvoir y affecter des collaborateurs.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux logements', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/appartement', array('cancel' => array('action' => 'index'), 'isEdit' => false));
