<?php
/** Modifier le site. Posts to SitesController::edit() (unchanged). Form: Elements/forms/site.ctp */
$id = $this->Form->value('Site.id');
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Modifier le site');
$this->set('pageSubtitle', (string)($this->Form->value('Site.site')));
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au site', array('action' => 'view', $id), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/site', array('cancel' => array('action' => 'view', $id), 'isEdit' => true));
