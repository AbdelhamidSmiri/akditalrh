<?php
/** Modifier le badge Jawaz. Posts to TagjawazsController::edit() (unchanged). Form: Elements/forms/tagjawaz.ctp */
$id = $this->Form->value('Tagjawaz.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier le badge Jawaz');
$this->set('pageSubtitle', (string)('Badge ' . $this->Form->value('Tagjawaz.ref_jawaz')));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au badge', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/tagjawaz', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
