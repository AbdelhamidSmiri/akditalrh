<?php
/* Mes billets (Directeur / Agent): boarding-pass cards. Data: VolreservationsController::agent_index() */
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Demander un billet', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
echo $this->element('ui/flight_list', array('volreservations' => $volreservations, 'mode' => 'agent'));
