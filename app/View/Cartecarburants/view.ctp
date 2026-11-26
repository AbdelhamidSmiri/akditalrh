<?php
/** Carte carburant (Admin). Data: CartecarburantsController::view() ($cartecarburant with User, Site). */
$k = $cartecarburant['Cartecarburant'];
$u = $cartecarburant['User'];
$s = $cartecarburant['Site'];
$st = $this->Fleet->cardState($k['status']);
$provider = strtoupper(trim((string)$k['prestataire']));
$this->assign('title', $k['carte_labelle'] ?: 'Carte carburant');
$this->set('pageSubtitle', trim($provider . ' · ' . $st[2], ' ·'));
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $k['id']), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
	. $this->Form->postLink($this->Icon->svg('trash-2') . ' Supprimer', array('action' => 'delete', $k['id']), array('class' => 'ui-btn ui-btn--danger-ghost', 'escape' => false, 'confirm' => 'Supprimer la carte ' . $k['carte_labelle'] . ' ? Cette action est définitive.'))
);
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux cartes', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>

<div class="ui-detail">
	<div class="ui-detail__main">
		<section class="ui-module" aria-label="Carte">
			<div class="carstat__body" style="padding-top: 18px">
				<div class="fuelcard<?php echo $st[0] === 'blocked' ? ' is-blocked' : ''; ?>">
					<div class="fuelcard__top"><span class="fuelcard__brand"><?php echo h($provider ?: 'Carte carburant'); ?></span><span class="fuelcard__chip" aria-hidden="true"></span></div>
					<div class="fuelcard__num"><?php echo $this->Fleet->cardNumber($k['identifiant']); ?></div>
					<div class="fuelcard__bottom">
						<span><small>Titulaire</small><?php echo h($k['utilisateur'] ?: ($u['nom'] ?? '—')); ?></span>
						<span style="text-align:right"><small>Plafond</small><?php echo $this->Fleet->money($k['nv_plafond']); ?></span>
					</div>
				</div>
				<p class="carstat__note carstat__note--<?php echo $st[1]; ?>"><?php echo $this->Icon->svg($st[0] === 'blocked' ? 'ban' : 'circle-check', 'ui-ico--sm'); ?>
					<?php echo $st[0] === 'active' ? 'Carte active : utilisable dans les stations ' . h($provider ?: 'du prestataire') . '.' : ($st[0] === 'blocked' ? 'Carte bloquée : elle ne peut plus être utilisée.' : 'Statut : ' . h($st[2]) . '.'); ?>
				</p>
			</div>
		</section>
	</div>
	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-info">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-info"><span class="ui-module__count"><?php echo $this->Icon->svg('info'); ?></span>Informations</h2></div>
			<dl class="ui-dl">
				<div><dt>Collaborateur</dt><dd><?php echo !empty($u['id']) ? $this->Html->link($u['nom'], array('controller' => 'users', 'action' => 'view', $u['id'])) : '—'; ?></dd></div>
				<div><dt>Utilisateur</dt><dd><?php echo h($k['utilisateur'] ?: '—'); ?></dd></div>
				<div><dt>Site</dt><dd><?php echo h($s['site'] ?? '—'); ?></dd></div>
				<div><dt>Prestataire</dt><dd><?php echo h($provider ?: '—'); ?></dd></div>
				<div><dt>Type</dt><dd><?php echo h($this->Fleet->title($k['type_mt']) ?: '—'); ?></dd></div>
				<div><dt>Statut</dt><dd><span class="ui-tag ui-tag--<?php echo $st[1]; ?>"><?php echo h($st[2]); ?></span></dd></div>
				<div><dt>Ajoutée le</dt><dd><?php echo $this->Ui->date($k['created'], true) ?: '—'; ?></dd></div>
			</dl>
		</section>
	</aside>
</div>
