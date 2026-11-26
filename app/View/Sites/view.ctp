<?php
/** Site (Admin). Data: SitesController::view() ($site with Ville, Reservation[], Volreservation[], Beneficiaire[]). */
$s = $site['Site'];
$city = mb_convert_case(trim((string)($site['Ville']['ville'] ?? '')), MB_CASE_TITLE, 'UTF-8');
$flights = count($site['Volreservation'] ?? array());
$stays = count($site['Reservation'] ?? array());
$housing = count($site['Beneficiaire'] ?? array());
$this->assign('title', $s['site']);
$this->set('pageSubtitle', trim(implode(' · ', array_filter(array($city, $s['adresse'])))));
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $s['id']), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
	. $this->Form->postLink($this->Icon->svg('trash-2') . ' Supprimer', array('action' => 'delete', $s['id']), array('class' => 'ui-btn ui-btn--danger-ghost', 'escape' => false, 'confirm' => 'Supprimer le site ' . $s['site'] . ' ? Cette action est définitive.'))
);
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux sites', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>
<div class="ui-detail">
	<div class="ui-detail__main">
		<section class="ui-module" aria-labelledby="m-act">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-act"><span class="ui-module__count"><?php echo $this->Icon->svg('history'); ?></span>Demandes rattachées</h2></div>
			<div class="ui-figs profile-figs">
				<div class="ui-fig"><span class="ui-fig__label"><span class="dot"></span>Billets d’avion</span><span class="ui-fig__num"><?php echo $flights; ?></span><span class="ui-fig__note">depuis la création</span></div>
				<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--ok"></span>Hôtels</span><span class="ui-fig__num"><?php echo $stays; ?></span><span class="ui-fig__note">réservations</span></div>
				<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--warn"></span>Logements</span><span class="ui-fig__num"><?php echo $housing; ?></span><span class="ui-fig__note">affectations</span></div>
			</div>
		</section>
	</div>
	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-info">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-info"><span class="ui-module__count"><?php echo $this->Icon->svg('building-2'); ?></span>Coordonnées</h2></div>
			<dl class="ui-dl">
				<div><dt>Ville</dt><dd><?php echo h($city ?: '—'); ?></dd></div>
				<div><dt>Adresse</dt><dd><?php echo h($s['adresse'] ?: '—'); ?></dd></div>
				<div><dt>Téléphone</dt><dd><?php echo $s['telephone'] ? '<a href="tel:' . h(preg_replace('/[^0-9+]/', '', $s['telephone'])) . '">' . h($s['telephone']) . '</a>' : '—'; ?></dd></div>
				<div><dt>E-mail</dt><dd><?php echo $s['mail'] ? '<a href="mailto:' . h($s['mail']) . '">' . h($s['mail']) . '</a>' : '—'; ?></dd></div>
				<div><dt>Créé le</dt><dd><?php echo $this->Ui->date($s['created'], true) ?: '—'; ?></dd></div>
			</dl>
		</section>
	</aside>
</div>
