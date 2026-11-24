<?php
/** Nouveau prix de référence. Posts to ReferentielsController::add() (unchanged). Form: Elements/forms/referentiel.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouveau prix de référence');
$this->set('pageSubtitle', 'Ajoutez les loyers ALD et Arval d’un modèle pour une formule donnée.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au référentiel', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/referentiel', array('cancel' => array('action' => 'index'), 'isEdit' => false));
