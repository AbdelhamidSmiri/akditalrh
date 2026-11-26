<?php
/* Historique des billets (Admin): table on desktop, cards on phones. Data: VolreservationsController::index() */
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Demander un billet', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
echo $this->element('ui/flight_list', array('volreservations' => $volreservations, 'mode' => 'admin'));
