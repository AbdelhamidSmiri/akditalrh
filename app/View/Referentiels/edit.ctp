<?php
/** Modifier le prix de référence. Posts to ReferentielsController::edit() (unchanged). Form: Elements/forms/referentiel.ctp */
$id = $this->Form->value('Referentiel.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier le prix de référence');
$this->set('pageSubtitle', (string)($this->Form->value('Referentiel.modele')));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au prix', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/referentiel', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
