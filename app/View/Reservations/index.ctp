<?php
/* Réservations d’hôtels (Admin): table on desktop, cards on phones. Data: ReservationsController::index() */
$this->assign('title', 'Réservations d’hôtels');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Réserver un hôtel', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
echo $this->element('ui/hotel_list', array(
	'reservations' => $reservations, 'hotels' => $hotels,
	'hotelImages' => isset($hotelImages) ? $hotelImages : array(), 'mode' => 'admin',
));
