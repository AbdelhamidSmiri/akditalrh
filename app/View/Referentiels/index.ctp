<?php
/**
 * Référentiel de prix (Admin). Data: ReferentielsController::index() (unchanged).
 * ALD and Arval monthly rents side by side; the cheaper offer is marked. Category chips.
 */
$this->assign('title', 'Référentiel de prix');
$this->set('pageSubtitle', 'Loyers de référence par modèle, durée et kilométrage, pour comparer les offres ALD et Arval.');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Nouveau prix', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
$slug = function ($s) { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string)$s)), '-') ?: 'sans'; };
$cats = array();
foreach ($referentiels as $row) {
	$c = trim((string)$row['Referentiel']['categorie']);
	$c = $c === '' ? 'Sans catégorie' : $c;
	$cats[$c] = isset($cats[$c]) ? $cats[$c] + 1 : 1;
}
usort($referentiels, function ($a, $b) {
	return strcasecmp($a['Referentiel']['categorie'] . $a['Referentiel']['modele'], $b['Referentiel']['categorie'] . $b['Referentiel']['modele']);
});
$total = count($referentiels);
$price = function ($v, $best) {
	if ((float)$v <= 0) {
		return '<span class="muted">—</span>';
	}
	return '<span class="' . ($best ? 'price-best' : '') . '">' . $this->Fleet->money($v) . '</span>';
};
$cat = function ($r) { $c = trim((string)$r['categorie']); return $c === '' ? 'Sans catégorie' : $c; };
?>
<div class="ui-list" data-list data-present="table" data-noun="prix">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Modèle, catégorie, durée…" autocomplete="off" enterkeyhint="search">
		</label>
		<?php if (count($cats) > 1): ?>
			<div class="ui-chips" role="group" aria-label="Filtrer par catégorie">
				<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Tous <span class="n"><?php echo $total; ?></span></button>
				<?php foreach ($cats as $c => $n): ?>
					<button type="button" class="ui-chip" data-list-status="<?php echo h($slug($c)); ?>" aria-pressed="false"><?php echo h($c); ?> <span class="n"><?php echo $n; ?></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo $total; ?> prix</span>
	</div>

	<?php if (!$total): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('receipt'); ?>
			<b>Aucun prix de référence</b>
			<p>Ajoutez les loyers proposés par les loueurs pour chaque modèle et chaque formule.</p>
			<?php echo $this->Html->link($this->Icon->svg('plus') . ' Nouveau prix', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
		</div>
	<?php else: ?>
		<div class="ui-table-wrap">
			<table class="ui-table ui-table--fleet">
				<thead><tr><th>Modèle</th><th>Formule</th><th class="num">ALD TTC / mois</th><th class="num">Arval TTC / mois</th><th class="num">Moyenne TTC</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
				<tbody>
					<?php foreach ($referentiels as $row): $r = $row['Referentiel']; $best = $this->Fleet->bestOffer($r);
						$search = $this->Ui->searchText(array($r['modele'], $r['categorie'], $r['duree'], $r['kilometrage']));
					?>
						<tr data-item data-status="<?php echo h($slug($cat($r))); ?>" data-search="<?php echo $search; ?>">
							<td><a class="car-cell" href="<?php echo $this->Html->url(array('action' => 'view', $r['id'])); ?>"><span><b title="<?php echo h($r['modele']); ?>"><?php echo h($this->Fleet->title($r['modele'])); ?></b><small><?php echo h($cat($r)); ?></small></span></a></td>
							<td class="muted"><?php echo h(implode(' · ', array_filter(array(mb_strtolower((string)$r['duree'], 'UTF-8'), mb_strtolower((string)$r['kilometrage'], 'UTF-8'))))) ?: '—'; ?></td>
							<td class="num"><?php echo $price($r['loyer_ttc_ald'], $best === 'ald'); ?></td>
							<td class="num"><?php echo $price($r['loyer_ttc_arval'], $best === 'arval'); ?></td>
							<td class="num"><?php echo (float)$r['moyenne_offres_ttc'] > 0 ? $this->Fleet->money($r['moyenne_offres_ttc']) : '<span class="muted">—</span>'; ?></td>
							<td class="actions">
								<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $r['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
								<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $r['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer ce prix de référence ? Cette action est définitive.')); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<ul class="ui-cards">
			<?php foreach ($referentiels as $row): $r = $row['Referentiel']; $best = $this->Fleet->bestOffer($r);
				$search = $this->Ui->searchText(array($r['modele'], $r['categorie'], $r['duree'], $r['kilometrage']));
			?>
				<li data-item data-status="<?php echo h($slug($cat($r))); ?>" data-search="<?php echo $search; ?>">
					<a class="car" href="<?php echo $this->Html->url(array('action' => 'view', $r['id'])); ?>">
						<b class="car__name"><?php echo h($this->Fleet->title($r['modele'])); ?></b>
						<span class="car__who"><?php echo h($cat($r)); ?> · <?php echo h(mb_strtolower(trim($r['duree'] . ' · ' . $r['kilometrage'], ' ·'), 'UTF-8')); ?></span>
						<span class="car__gauges">
							<span><small>ALD TTC / mois</small><b><?php echo $price($r['loyer_ttc_ald'], $best === 'ald'); ?></b></span>
							<span><small>Arval TTC / mois</small><b><?php echo $price($r['loyer_ttc_arval'], $best === 'arval'); ?></b></span>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucun prix trouvé</b>
			<p>Aucun prix ne correspond à cette recherche ou à cette catégorie.</p>
		</div>
	<?php endif; ?>
</div>
