<?php
/** Nouvel hôtel conventionné (Admin). Posts to HotelsController::add(). Form: Elements/forms/hotel.ctp */
$this->assign('bodyClass', 'page-form');
$this->assign('title', 'Nouvel hôtel');
$this->set('pageSubtitle', 'Ajoutez un hôtel conventionné ; ses chambres et ses prix se gèrent ensuite sur sa page.');
echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux hôtels', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false));
echo $this->element('forms/hotel', array('cancel' => array('action' => 'index'), 'isEdit' => false));
