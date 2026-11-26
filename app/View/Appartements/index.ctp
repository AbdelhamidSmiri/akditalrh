<?php
/**
 * Logements (Admin): availability at a glance. Data: AppartementsController::index()
 * ($global, $stats, $appart_info with adresse + first image). Same view/edit/delete actions.
 */
$this->assign('title', 'Logements');
$this->assign('pageActions',
	$this->Html->link($this->Icon->svg('users') . ' Affecter un collaborateur', array('controller' => 'beneficiaires', 'action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false))
	. $this->Html->link($this->Icon->svg('plus') . ' Nouvel appartement', array('action' => 'add'), array('class' => 'ui-btn ui-btn--secondary', 'escape' => false))
);
$slug = function ($s) {
	return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strtr((string)$s, array('é' => 'e', 'è' => 'e', 'ê' => 'e', 'ô' => 'o', 'â' => 'a')))), '-');
};
$cap = 0;
$occ = 0;
$cities = array();
foreach ($appart_info as $a) {
	$cap += (int)$a['capacite'];
	$occ += (int)$a['ocupants'];
	$c = mb_convert_case(trim((string)$a['ville']), MB_CASE_TITLE, 'UTF-8');
	$cities[$c] = isset($cities[$c]) ? $cities[$c] + 1 : 1;
}
arsort($cities);
$rate = $cap > 0 ? (int)round($occ / $cap * 100) : 0;
?>
<section class="ui-module appt-figs" aria-label="Synthèse">
	<div class="ui-figs">
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--muted"></span>Appartements</span><span class="ui-fig__num"><?php echo (int)$global['total_appartements']; ?></span><span class="ui-fig__note"><?php echo $cap; ?> places au total</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--ok"></span>Places libres</span><span class="ui-fig__num"><?php echo (int)$global['total_places_dispo']; ?></span><span class="ui-fig__note">aujourd’hui</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--warn"></span>Taux d’occupation</span><span class="ui-fig__num"><?php echo $rate; ?>%</span><span class="ui-fig__note"><?php echo $occ; ?> personne<?php echo $occ > 1 ? 's' : ''; ?> logée<?php echo $occ > 1 ? 's' : ''; ?></span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--warn"></span>Complets</span><span class="ui-fig__num"><?php echo (int)$global['total_ocupes']; ?></span><span class="ui-fig__note">sans place libre</span></div>
	</div>
</section>

<div class="ui-list" data-list data-noun="logement">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Rechercher un appartement, une ville, une adresse…" autocomplete="off" enterkeyhint="search">
		</label>
		<div class="ui-chips" role="group" aria-label="Filtrer">
			<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Tous <span class="n"><?php echo count($appart_info); ?></span></button>
			<button type="button" class="ui-chip" data-list-status="libre" aria-pressed="false">Places libres <span class="n"><?php echo count(array_filter($appart_info, function ($a) { return $a['places_dispo'] > 0; })); ?></span></button>
			<?php foreach ($cities as $c => $k): if (count($cities) < 2) break; ?>
				<button type="button" class="ui-chip" data-list-status="<?php echo h($slug($c)); ?>" aria-pressed="false"><?php echo h($c); ?> <span class="n"><?php echo $k; ?></span></button>
			<?php endforeach; ?>
		</div>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo count($appart_info); ?> logements</span>
	</div>

	<?php if (empty($appart_info)): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('building-2'); ?>
			<b>Aucun appartement</b>
			<p>Ajoutez les appartements de fonction pour suivre leur occupation et y affecter des collaborateurs.</p>
			<?php echo $this->Html->link($this->Icon->svg('plus') . ' Nouvel appartement', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
		</div>
	<?php else: ?>
		<ul class="hgrid">
			<?php foreach ($appart_info as $a):
				$city = mb_convert_case(trim((string)$a['ville']), MB_CASE_TITLE, 'UTF-8');
				$capa = max(0, (int)$a['capacite']);
				$taken = min($capa, max(0, (int)$a['ocupants']));
				$free = (int)$a['places_dispo'];
				$pct = $capa > 0 ? (int)round($taken / $capa * 100) : 0;
				$isWomen = stripos((string)$a['sexe'], 'f') === 0;
				// status filter: a card matches "libre", its city, or "all"; data-status holds the city, data-tags the extras
				$search = $this->Ui->searchText(array($a['nom'], $city, $a['adresse'] ?? '', $a['sexe']));
			?>
				<li data-item data-status="<?php echo h($slug($city)); ?>" data-tags="<?php echo $free > 0 ? 'libre' : 'complet'; ?>" data-search="<?php echo $search; ?>">
					<article class="hcard">
						<a class="hcard__link" href="<?php echo $this->Html->url(array('action' => 'view', $a['id'])); ?>" aria-label="<?php echo h($a['nom']); ?>">
							<span class="hcard__media<?php echo empty($a['image']) ? ' hcard__media--empty' : ''; ?>">
								<?php if (!empty($a['image'])): ?>
									<img src="<?php echo h($this->File->storageUrl('appartements', $a['image'])); ?>" alt="" loading="lazy" decoding="async">
								<?php else: ?>
									<?php echo $this->Icon->svg('building-2'); ?>
								<?php endif; ?>
								<span class="hcard__badges">
									<span class="hcard__city"><?php echo $this->Icon->svg('map-pin', 'ui-ico--sm'); ?><?php echo h($city); ?></span>
									<span class="hcard__city appt-sex appt-sex--<?php echo $isWomen ? 'f' : 'h'; ?>"><?php echo $isWomen ? 'Femmes' : 'Hommes'; ?></span>
								</span>
							</span>
							<span class="hcard__body">
								<span class="hcard__name"><?php echo h($a['nom']); ?></span>
								<?php if (!empty($a['adresse'])): ?><span class="hcard__addr"><?php echo h($a['adresse']); ?></span><?php endif; ?>
							</span>
						</a>
						<div class="occ">
							<div class="occ__head">
								<span><b><?php echo $taken; ?></b> / <?php echo $capa; ?> place<?php echo $capa > 1 ? 's' : ''; ?> occupée<?php echo $taken > 1 ? 's' : ''; ?></span>
								<?php if ($free > 0): ?><span class="ui-tag ui-tag--ok"><?php echo $free; ?> libre<?php echo $free > 1 ? 's' : ''; ?></span><?php else: ?><span class="ui-tag ui-tag--danger">Complet</span><?php endif; ?>
							</div>
							<div class="occ__beds" aria-hidden="true">
								<?php for ($i = 0; $i < min($capa, 12); $i++): ?><span class="bed<?php echo $i < $taken ? ' is-taken' : ''; ?>"><?php echo $this->Icon->svg('bed-double', 'ui-ico--sm'); ?></span><?php endfor; ?>
								<?php if ($capa > 12): ?><span class="more">+<?php echo $capa - 12; ?></span><?php endif; ?>
							</div>
							<div class="occ__bar" role="img" aria-label="Occupation <?php echo $pct; ?> %"><span style="width: <?php echo $pct; ?>%"></span></div>
						</div>
						<div class="hcard__actions">
							<a class="ui-act" href="<?php echo $this->Html->url(array('action' => 'view', $a['id'])); ?>"><?php echo $this->Icon->svg('eye'); ?> Occupants</a>
							<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $a['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
							<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $a['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer l’appartement ' . $a['nom'] . ' ? Cette action est définitive.')); ?>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucun logement trouvé</b>
			<p>Aucun appartement ne correspond à cette recherche ou à ce filtre.</p>
		</div>
	<?php endif; ?>
</div>
