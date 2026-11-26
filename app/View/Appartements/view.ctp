<?php
/**
 * Détail d'un appartement. Data: AppartementsController::view() ($appartement with Ville + Beneficiaire[], $sites, $users).
 */
$a = $appartement['Appartement'];
$city = mb_convert_case(trim((string)($appartement['Ville']['ville'] ?? '')), MB_CASE_TITLE, 'UTF-8');
$isWomen = stripos((string)$a['sexe'], 'f') === 0;
$images = json_decode((string)$a['images'], true);
$images = is_array($images) ? array_values(array_filter($images, 'is_string')) : array();
$capa = max(0, (int)$a['capacite']);

$active = array();
$history = array();
$here = 0;
foreach ((array)($appartement['Beneficiaire'] ?? array()) as $b) {
	if (in_array($b['etat'], array('Checkout', 'Annuler'), true)) {
		$history[] = $b;
	} else {
		$active[] = $b;
		if ($b['etat'] === 'Checkin') {
			$here++;
		}
	}
}
$byStart = function ($x, $y) {
	return strcmp((string)$y['date_debut'], (string)$x['date_debut']);
};
usort($active, $byStart);
usort($history, $byStart);
$free = max(0, $capa - $here);
$pct = $capa > 0 ? (int)round(min($capa, $here) / $capa * 100) : 0;

$this->assign('title', $a['nom']);
$this->set('pageSubtitle', 'Appartement ' . ($isWomen ? 'femmes' : 'hommes') . ($city !== '' ? ' à ' . $city : '') . ' · ' . $here . ' / ' . $capa . ' places occupées');
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('users') . ' Affecter un collaborateur', array('controller' => 'beneficiaires', 'action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
	. $this->Html->link($this->Icon->svg('pencil') . ' Modifier', array('action' => 'edit', $a['id']), array('class' => 'ui-btn ui-btn--secondary', 'escape' => false))
);

$person = function ($b, $compact = false) use ($sites, $users) {
	$start = $this->Ui->ts($b['date_debut']);
	$end = $this->Ui->ts($b['date_fin']);
	$total = ($start && $end && $end > $start) ? (int)round(($end - $start) / 86400) : 0;
	$done = ($start && $total) ? max(0, min($total, (int)floor((strtotime('today') - $start) / 86400))) : 0;
	$pct = $total ? (int)round($done / $total * 100) : 0;
	$left = $total - $done;
	ob_start(); ?>
	<li class="occupant">
		<span class="ui-avatar ui-avatar--lg"><?php echo $this->Ui->initials($b['nom'], ''); ?></span>
		<div class="occupant__main">
			<div class="occupant__top">
				<b><?php echo h($b['nom']); ?></b>
				<?php echo $this->Status->badge($b['etat']); ?>
			</div>
			<div class="occupant__meta">
				<span><?php echo $this->Icon->svg('calendar', 'ui-ico--sm'); ?><?php echo $this->Ui->dateRange($b['date_debut'], $b['date_fin']) ?: '—'; ?></span>
				<?php if (!empty($b['status'])): ?><span><?php echo h($b['status']); ?></span><?php endif; ?>
				<?php if (!empty($b['site_id']) && isset($sites[$b['site_id']])): ?><span><?php echo h($sites[$b['site_id']]); ?></span><?php endif; ?>
				<?php if (!$compact && !empty($b['telephone'])): ?><a href="tel:<?php echo h(preg_replace('/[^0-9+]/', '', $b['telephone'])); ?>"><?php echo h($b['telephone']); ?></a><?php endif; ?>
			</div>
			<?php if (!$compact && $b['etat'] === 'Checkin' && $total): ?>
				<div class="occupant__progress">
					<div class="occ__bar"><span style="width: <?php echo $pct; ?>%"></span></div>
					<small><?php echo $left > 0 ? $left . ' jour' . ($left > 1 ? 's' : '') . ' restant' . ($left > 1 ? 's' : '') : 'Départ prévu aujourd’hui'; ?></small>
				</div>
			<?php endif; ?>
			<?php if (!$compact && !empty($b['note'])): ?><p class="occupant__note"><?php echo h($b['note']); ?></p><?php endif; ?>
		</div>
		<div class="occupant__actions">
			<?php echo $this->Html->link($this->Icon->svg('eye') . '<span class="sr-only">Voir</span>', array('controller' => 'beneficiaires', 'action' => 'view', $b['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Voir')); ?>
			<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('controller' => 'beneficiaires', 'action' => 'edit', $b['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
			<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('controller' => 'beneficiaires', 'action' => 'delete', $b['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer l’affectation de ' . $b['nom'] . ' ? Cette action est définitive.')); ?>
		</div>
	</li>
	<?php return ob_get_clean();
};
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux logements', array('action' => 'index'), array('class' => 'ui-back', 'escape' => false)); ?>

<div class="ui-detail">
	<div class="ui-detail__main">
		<article class="stayhero" aria-label="Appartement">
			<div class="stayhero__media<?php echo empty($images) ? ' stayhero__media--empty' : ''; ?>">
				<?php if (!empty($images)): ?>
					<a href="<?php echo h($this->File->storageUrl('appartements', $images[0])); ?>" data-viewer data-title="<?php echo h($a['nom']); ?>"><img src="<?php echo h($this->File->storageUrl('appartements', $images[0])); ?>" alt="" decoding="async"></a>
				<?php else: ?>
					<?php echo $this->Icon->svg('building-2'); ?>
				<?php endif; ?>
				<div class="stayhero__badges">
					<span class="ui-tag <?php echo $free > 0 ? 'ui-tag--ok' : 'ui-tag--danger'; ?>"><?php echo $free > 0 ? $free . ' place' . ($free > 1 ? 's' : '') . ' libre' . ($free > 1 ? 's' : '') : 'Complet'; ?></span>
					<span class="ui-tag ui-tag--ink"><?php echo $isWomen ? 'Femmes' : 'Hommes'; ?></span>
				</div>
				<div class="stayhero__title">
					<h2><?php echo h($a['nom']); ?></h2>
					<p><?php if ($city !== ''): ?><span><?php echo h($city); ?></span><?php endif; ?><?php if (!empty($a['adresse'])): ?><span>· <?php echo h($a['adresse']); ?></span><?php endif; ?></p>
				</div>
			</div>
			<?php if (count($images) > 1): ?>
				<div class="appt-thumbs">
					<?php foreach (array_slice($images, 1, 6) as $i => $img): ?>
						<a href="<?php echo h($this->File->storageUrl('appartements', $img)); ?>" data-viewer data-title="<?php echo h($a['nom'] . ' · photo ' . ($i + 2)); ?>"><img src="<?php echo h($this->File->storageUrl('appartements', $img)); ?>" alt="" loading="lazy"></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="occ occ--hero">
				<div class="occ__head">
					<span><b><?php echo $here; ?></b> / <?php echo $capa; ?> places occupées</span>
					<span class="occ__rate"><?php echo $pct; ?> %</span>
				</div>
				<div class="occ__beds" aria-hidden="true">
					<?php for ($i = 0; $i < min($capa, 16); $i++): ?><span class="bed<?php echo $i < $here ? ' is-taken' : ''; ?>"><?php echo $this->Icon->svg('bed-double', 'ui-ico--sm'); ?></span><?php endfor; ?>
				</div>
				<div class="occ__bar" role="img" aria-label="Occupation <?php echo $pct; ?> %"><span style="width: <?php echo $pct; ?>%"></span></div>
			</div>
		</article>

		<section class="ui-module" aria-labelledby="m-active">
			<div class="ui-module__head">
				<h2 class="ui-module__tab" id="m-active"><span class="ui-module__count<?php echo empty($active) ? ' ui-module__count--quiet' : ''; ?>"><?php echo count($active); ?></span>Occupants et arrivées prévues</h2>
				<?php echo $this->Html->link('Affecter ' . $this->Icon->svg('chevron-right', 'ui-ico--sm'), array('controller' => 'beneficiaires', 'action' => 'add'), array('class' => 'ui-module__more', 'escape' => false)); ?>
			</div>
			<?php if (!empty($active)): ?>
				<ul class="occupants"><?php foreach ($active as $b) { echo $person($b); } ?></ul>
			<?php else: ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('bed-double', 'ui-ico--sm'); ?> Personne n’occupe ce logement pour le moment.
					<?php echo $this->Html->link('Affecter un collaborateur', array('controller' => 'beneficiaires', 'action' => 'add')); ?></p>
			<?php endif; ?>
		</section>

		<section class="ui-module" aria-labelledby="m-history">
			<div class="ui-module__head">
				<h2 class="ui-module__tab" id="m-history"><span class="ui-module__count ui-module__count--quiet"><?php echo count($history); ?></span>Historique</h2>
			</div>
			<?php if (!empty($history)): ?>
				<ul class="occupants occupants--compact"><?php foreach ($history as $b) { echo $person($b, true); } ?></ul>
			<?php else: ?>
				<p class="ui-empty-line"><?php echo $this->Icon->svg('history', 'ui-ico--sm'); ?> Aucun séjour terminé pour l’instant.</p>
			<?php endif; ?>
		</section>
	</div>

	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-info">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-info"><span class="ui-module__count"><?php echo $this->Icon->svg('info'); ?></span>Informations</h2></div>
			<dl class="ui-dl">
				<div><dt>Ville</dt><dd><?php echo h($city ?: '—'); ?></dd></div>
				<div><dt>Adresse</dt><dd><?php echo h($a['adresse'] ?: '—'); ?></dd></div>
				<div><dt>Réservé aux</dt><dd><?php echo $isWomen ? 'Femmes' : 'Hommes'; ?></dd></div>
				<div><dt>Capacité</dt><dd><?php echo $capa; ?> place<?php echo $capa > 1 ? 's' : ''; ?></dd></div>
				<div><dt>Séjours</dt><dd><?php echo count($active) + count($history); ?> au total</dd></div>
				<?php if (!empty($a['created'])): ?><div><dt>Ajouté le</dt><dd><?php echo $this->Ui->date($a['created'], true); ?></dd></div><?php endif; ?>
			</dl>
		</section>
	</aside>
</div>
