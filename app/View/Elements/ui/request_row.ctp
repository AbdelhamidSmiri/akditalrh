<?php
/**
 * One request (flight or hotel) as a list row. Same markup on desktop and mobile.
 * Params: item = array(category, type, detail, dates "a -> b", status, controller, id, created)
 *         show (optional) = 'dates' (default) | 'created'
 */
$isHotel = $item['controller'] === 'reservations';
$opaqueId = $item['id'];
if ($item['controller'] === 'reservations') {
	$opaqueId = $this->SecureId->encode('reservation', $item['id']);
} elseif ($item['controller'] === 'volreservations') {
	$opaqueId = $this->SecureId->encode('volreservation', $item['id']);
}
list($start, $end) = $this->Ui->range($item['dates']);
$title = $isHotel ? $item['detail'] : str_replace('->', '→', $item['detail']);
$url = $this->Html->url(array('controller' => $item['controller'], 'action' => 'view', $opaqueId));
?>
<li data-kind="<?php echo $isHotel ? 'hotel' : 'vol'; ?>">
	<a class="ui-row" href="<?php echo $url; ?>">
		<span class="ui-row__ico<?php echo $isHotel ? ' ui-row__ico--hotel' : ''; ?>"><?php echo $this->Icon->svg($isHotel ? 'bed-double' : 'plane'); ?></span>
		<span class="ui-row__main">
			<span class="ui-row__title"><?php echo h($title); ?></span>
			<span class="ui-row__meta">
				<span><?php echo h($item['type']); ?></span>
				<?php $range = $this->Ui->dateRange($start, $end); if ($range !== ''): ?>
					<time datetime="<?php echo $this->Ui->iso($start); ?>"><?php echo $range; ?></time>
				<?php endif; ?>
			</span>
		</span>
		<span class="ui-row__aside">
			<?php echo $this->Status->badge($item['status']); ?>
			<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
		</span>
	</a>
</li>
