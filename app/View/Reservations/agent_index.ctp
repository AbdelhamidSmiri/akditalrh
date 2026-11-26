<?php
/* Mes hôtels (Directeur / Agent): photo cards. Data: ReservationsController::agent_index() */
$this->assign('title', 'Mes réservations d’hôtel');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Réserver un hôtel', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
echo $this->element('ui/hotel_list', array(
	'reservations' => $reservations, 'hotels' => $hotels,
	'hotelImages' => isset($hotelImages) ? $hotelImages : array(), 'mode' => 'agent',
));
