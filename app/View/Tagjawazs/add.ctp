<?php
/** Nouveau badge Jawaz. Posts to TagjawazsController::add() (unchanged). Form: Elements/forms/tagjawaz.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouveau badge Jawaz');
$this->set('pageSubtitle', 'Enregistrez un badge de télépéage remis à un collaborateur.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux badges', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/tagjawaz', array('cancel' => array('action' => 'index'), 'isEdit' => false));
