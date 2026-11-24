<?php
/** Badge Jawaz (Admin). Data: TagjawazsController::view() ($tagjawaz with User, Site). */
$t = $tagjawaz['Tagjawaz'];
$u = $tagjawaz['User'];
$s = $tagjawaz['Site'];
$this->assign('title', 'Badge ' . $t['ref_jawaz']);
$this->set('pageSubtitle', trim(($u['nom'] ?? '') . (!empty($s['site']) ? ' · ' . $s['site'] : ''), ' ·'));
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $t['id']), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
	. $this->Form->postLink($this->Icon->svg('trash-2') . ' Supprimer', array('action' => 'delete', $t['id']), array('class' => 'ui-btn ui-btn--danger-ghost', 'escape' => false, 'confirm' => 'Supprimer le badge ' . $t['ref_jawaz'] . ' ? Cette action est définitive.'))
);
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux badges', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>
<div class="ui-detail">
	<div class="ui-detail__main">
		<section class="ui-module" aria-labelledby="m-info">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-info"><span class="ui-module__count"><?php echo $this->Icon->svg('ticket'); ?></span>Badge de télépéage</h2></div>
			<dl class="ui-dl">
				<div><dt>Référence</dt><dd class="tnum"><b><?php echo $this->Fleet->cardNumber($t['ref_jawaz']); ?></b></dd></div>
				<div><dt>Collaborateur</dt><dd><?php echo !empty($u['id']) ? $this->Html->link($u['nom'], array('controller' => 'users', 'action' => 'view', $u['id'])) : '—'; ?></dd></div>
				<div><dt>Site</dt><dd><?php echo h($s['site'] ?? '—'); ?></dd></div>
			</dl>
		</section>
	</div>
</div>
