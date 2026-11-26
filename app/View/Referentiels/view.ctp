<?php
/** Prix de référence (Admin). Data: ReferentielsController::view() ($referentiel). ALD vs Arval side by side. */
$r = $referentiel['Referentiel'];
$best = $this->Fleet->bestOffer($r);
$this->assign('title', $this->Fleet->title($r['modele']) ?: 'Prix de référence');
$this->set('pageSubtitle', trim(implode(' · ', array_filter(array($r['categorie'], mb_strtolower((string)$r['duree'], 'UTF-8'), mb_strtolower((string)$r['kilometrage'], 'UTF-8'))))));
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $r['id']), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
	. $this->Form->postLink($this->Icon->svg('trash-2') . ' Supprimer', array('action' => 'delete', $r['id']), array('class' => 'ui-btn ui-btn--danger-ghost', 'escape' => false, 'confirm' => 'Supprimer ce prix de référence ? Cette action est définitive.'))
);
$offer = function ($key, $name) use ($r, $best) {
	$ttc = (float)$r['loyer_ttc_' . $key];
	ob_start(); ?>
	<div class="price-cmp__col<?php echo $best === $key ? ' is-best' : ''; ?>">
		<h3><?php echo $name; ?><?php if ($best === $key): ?><span class="ui-tag ui-tag--ok">Moins cher</span><?php endif; ?></h3>
		<?php if ($ttc > 0): ?>
			<div class="price-cmp__big"><?php echo $this->Fleet->money($ttc); ?> <small>TTC / mois</small></div>
		<?php else: ?>
			<div class="price-cmp__big"><small>Pas d’offre</small></div>
		<?php endif; ?>
		<dl>
			<div><dt>Loyer HT</dt><dd><?php echo (float)$r['loyer_ht_' . $key] > 0 ? $this->Fleet->money($r['loyer_ht_' . $key]) : '—'; ?></dd></div>
			<div><dt>Km suppl. HT</dt><dd><?php echo (float)$r['km_supp_ht_' . $key] > 0 ? $this->Fleet->money($r['km_supp_ht_' . $key]) : '—'; ?></dd></div>
			<div><dt>Pneus inclus</dt><dd><?php echo (int)$r['nb_pneus_' . $key] > 0 ? (int)$r['nb_pneus_' . $key] : '—'; ?></dd></div>
			<div><dt>Véhicule de remplacement</dt><dd><?php echo h(preg_replace('/\s+/', ' ', (string)$r['cat_remplacement_' . $key]) ?: '—'); ?></dd></div>
		</dl>
	</div>
	<?php return ob_get_clean();
};
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour au référentiel', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>
<div class="ui-detail">
	<div class="ui-detail__main">
		<section class="ui-module" aria-labelledby="m-cmp">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-cmp"><span class="ui-module__count"><?php echo $this->Icon->svg('arrow-left-right'); ?></span>Offres des loueurs</h2></div>
			<div class="price-cmp"><?php echo $offer('ald', 'ALD'); ?><?php echo $offer('arval', 'Arval'); ?></div>
		</section>
	</div>
	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-info">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-info"><span class="ui-module__count"><?php echo $this->Icon->svg('info'); ?></span>Formule</h2></div>
			<dl class="ui-dl">
				<div><dt>Catégorie</dt><dd><?php echo h($r['categorie'] ?: '—'); ?></dd></div>
				<div><dt>Durée</dt><dd><?php echo h(mb_strtolower((string)$r['duree'], 'UTF-8') ?: '—'); ?></dd></div>
				<div><dt>Kilométrage</dt><dd><?php echo h(mb_strtolower((string)$r['kilometrage'], 'UTF-8') ?: '—'); ?></dd></div>
				<div><dt>Moyenne des offres</dt><dd><?php echo (float)$r['moyenne_offres_ttc'] > 0 ? $this->Fleet->money($r['moyenne_offres_ttc']) . ' TTC' : '—'; ?></dd></div>
				<div><dt>Valeur actuelle moy.</dt><dd><?php echo (float)$r['valeur_actuelle_moy_ttc'] > 0 ? $this->Fleet->money($r['valeur_actuelle_moy_ttc']) . ' TTC' : '—'; ?></dd></div>
				<div><dt>Augmentation</dt><dd><?php echo $this->Fleet->percent($r['augmentation_pourcent']); ?></dd></div>
			</dl>
		</section>
	</aside>
</div>
