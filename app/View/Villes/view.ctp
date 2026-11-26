<?php
/** Ville (Admin). Data: VillesController::view() ($ville with Site[], Hotel[], Appartement[]). */
$v = $ville['Ville'];
$city = mb_convert_case(trim((string)$v['ville']), MB_CASE_TITLE, 'UTF-8');
$sites = (array)($ville['Site'] ?? array());
$hotels = (array)($ville['Hotel'] ?? array());
$appts = (array)($ville['Appartement'] ?? array());
$this->assign('title', $city);
$this->set('pageSubtitle', count($sites) . ' site(s) · ' . count($hotels) . ' hôtel(s) · ' . count($appts) . ' appartement(s)');
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $v['id']), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
	. $this->Form->postLink($this->Icon->svg('trash-2') . ' Supprimer', array('action' => 'delete', $v['id']), array('class' => 'ui-btn ui-btn--danger-ghost', 'escape' => false, 'confirm' => 'Supprimer la ville ' . $city . ' ? Cette action est définitive.'))
);
$block = function ($id, $icon, $title, $rows, $ctrl, $label, $sub, $empty) {
	ob_start(); ?>
	<section class="ui-module" aria-labelledby="<?php echo $id; ?>">
		<div class="ui-module__head"><h2 class="ui-module__tab" id="<?php echo $id; ?>"><span class="ui-module__count<?php echo $rows ? '' : ' ui-module__count--quiet'; ?>"><?php echo count($rows); ?></span><?php echo $title; ?></h2></div>
		<?php if ($rows): ?>
			<ul class="set-people">
				<?php foreach ($rows as $r): ?>
					<li><a class="person person--flat" href="<?php echo $this->Html->url(array('controller' => $ctrl, 'action' => 'view', $r['id'])); ?>">
						<span class="mini-card mini-card--plain"><?php echo $this->Icon->svg($icon); ?></span>
						<span class="person__main"><b><?php echo h($r[$label] ?: '—'); ?></b><small><?php echo h($sub ? ($r[$sub] ?? '') : ''); ?></small></span>
						<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
					</a></li>
				<?php endforeach; ?>
			</ul>
		<?php else: ?>
			<p class="ui-empty-line"><?php echo $this->Icon->svg($icon, 'ui-ico--sm'); ?> <?php echo $empty; ?></p>
		<?php endif; ?>
	</section>
	<?php return ob_get_clean();
};
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux villes', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>
<div class="ui-detail ui-detail--wide">
	<div class="ui-detail__main">
		<?php echo $block('m-sites', 'building-2', 'Sites', $sites, 'sites', 'site', 'adresse', 'Aucun site dans cette ville.'); ?>
		<?php echo $block('m-hotels', 'hotel', 'Hôtels conventionnés', $hotels, 'hotels', 'hotel', 'adresse', 'Aucun hôtel conventionné dans cette ville.'); ?>
		<?php echo $block('m-appts', 'bed-double', 'Appartements', $appts, 'appartements', 'nom', 'adresse', 'Aucun appartement dans cette ville.'); ?>
	</div>
</div>
