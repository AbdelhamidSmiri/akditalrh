<?php
/** Nouveau site. Posts to SitesController::add() (unchanged). Form: Elements/forms/site.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouveau site');
$this->set('pageSubtitle', 'Ajoutez une clinique ou un bureau Akdital.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux sites', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/site', array('cancel' => array('action' => 'index'), 'isEdit' => false));
