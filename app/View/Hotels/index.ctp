<?php
/**
 * Hôtels conventionnés (Admin): photo-first directory with search and city filter.
 * Data: HotelsController::index() (unchanged). Same view / edit / delete actions as before.
 */
$this->assign('title', 'Hôtels conventionnés');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Nouvel hôtel', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
$slug = function ($s) {
	return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strtr((string)$s, array('é' => 'e', 'è' => 'e', 'ê' => 'e', 'ô' => 'o', 'â' => 'a')))), '-');
};
$cities = array();
foreach ($hotels as $h) {
	$c = trim((string)($h['Ville']['ville'] ?? ''));
	if ($c !== '') {
		$cities[$c] = isset($cities[$c]) ? $cities[$c] + 1 : 1;
	}
}
arsort($cities);
$n = count($hotels);
$this->set('pageSubtitle', $n . ' hôtel' . ($n > 1 ? 's' : '') . ' partenaire' . ($n > 1 ? 's' : '') . ' dans ' . count($cities) . ' ville' . (count($cities) > 1 ? 's' : '') . '.');
?>
<div class="ui-list" data-list data-noun="hôtel">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Rechercher un hôtel, une ville, un contact…" autocomplete="off" enterkeyhint="search">
		</label>
		<?php if (count($cities) > 1): ?>
			<div class="ui-chips" role="group" aria-label="Filtrer par ville">
				<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Toutes <span class="n"><?php echo $n; ?></span></button>
				<?php foreach ($cities as $c => $k): ?>
					<button type="button" class="ui-chip" data-list-status="<?php echo h($slug($c)); ?>" aria-pressed="false"><?php echo h(mb_convert_case($c, MB_CASE_TITLE, 'UTF-8')); ?> <span class="n"><?php echo $k; ?></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo $n; ?> hôtels</span>
	</div>

	<?php if (empty($hotels)): ?>
		<div class="ui-list-empty">
			<?php echo $this->Icon->svg('hotel'); ?>
			<b>Aucun hôtel conventionné</b>
			<p>Ajoutez les hôtels partenaires : les collaborateurs pourront y réserver leurs séjours.</p>
			<?php echo $this->Html->link($this->Icon->svg('plus') . ' Nouvel hôtel', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
		</div>
	<?php else: ?>
		<ul class="hgrid">
			<?php foreach ($hotels as $h):
				$x = $h['Hotel'];
				$city = trim((string)($h['Ville']['ville'] ?? ''));
				$stars = max(0, min(5, (int)$x['etoile']));
				$emails = array_values(array_filter(array_map('trim', explode(';', (string)$x['mail']))));
				$rules = trim(preg_replace('/\s+/', ' ', strip_tags((string)$x['reglement'])));
				$search = $this->Ui->searchText(array($x['hotel'], $city, $x['adresse'], $x['nom_responsable'], $x['telephone'], implode(' ', $emails)));
				$viewUrl = $this->Html->url(array('action' => 'view', $x['id']));
				$cover = trim(explode(',', (string)$x['images'])[0]); // images is a comma-separated list
			?>
				<li data-item data-status="<?php echo h($slug($city)); ?>" data-search="<?php echo $search; ?>">
					<article class="hcard">
						<a class="hcard__link" href="<?php echo $viewUrl; ?>" aria-label="<?php echo h($x['hotel']); ?>">
							<span class="hcard__media<?php echo $cover === '' ? ' hcard__media--empty' : ''; ?>">
								<?php if ($cover !== ''): ?>
									<img src="<?php echo h($this->File->storageUrl('hotels', $cover)); ?>" alt="" loading="lazy" decoding="async">
								<?php else: ?>
									<?php echo $this->Icon->svg('hotel'); ?>
								<?php endif; ?>
								<span class="hcard__badges">
									<?php if ($city !== ''): ?><span class="hcard__city"><?php echo $this->Icon->svg('map-pin', 'ui-ico--sm'); ?><?php echo h(mb_convert_case($city, MB_CASE_TITLE, 'UTF-8')); ?></span><?php endif; ?>
									<?php if ($stars): ?><span class="hcard__stars" aria-label="<?php echo $stars; ?> étoiles"><?php echo str_repeat('★', $stars); ?></span><?php endif; ?>
								</span>
							</span>
							<span class="hcard__body">
								<span class="hcard__name"><?php echo h($x['hotel']); ?></span>
								<?php if (!empty($x['adresse'])): ?><span class="hcard__addr"><?php echo h($x['adresse']); ?></span><?php endif; ?>
								<?php if ($rules !== ''): ?><span class="hcard__rules"><?php echo h($rules); ?></span><?php endif; ?>
							</span>
						</a>
						<dl class="hcard__contact">
							<?php if (!empty($x['nom_responsable'])): ?><div><dt><?php echo $this->Icon->svg('user', 'ui-ico--sm'); ?><span class="sr-only">Responsable</span></dt><dd><?php echo h($x['nom_responsable']); ?></dd></div><?php endif; ?>
							<?php if (!empty($x['telephone'])): ?><div><dt><?php echo $this->Icon->svg('bell', 'ui-ico--sm'); ?><span class="sr-only">Téléphone</span></dt><dd><a href="tel:<?php echo h(preg_replace('/[^0-9+]/', '', $x['telephone'])); ?>"><?php echo h($x['telephone']); ?></a></dd></div><?php endif; ?>
							<?php if (!empty($emails)): ?><div><dt><?php echo $this->Icon->svg('file-text', 'ui-ico--sm'); ?><span class="sr-only">E-mail</span></dt><dd><a href="mailto:<?php echo h($emails[0]); ?>"><?php echo h($emails[0]); ?></a><?php if (count($emails) > 1): ?> <span class="more">+<?php echo count($emails) - 1; ?></span><?php endif; ?></dd></div><?php endif; ?>
						</dl>
						<div class="hcard__actions">
							<a class="ui-act" href="<?php echo $viewUrl; ?>"><?php echo $this->Icon->svg('eye'); ?> Chambres et tarifs</a>
							<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $x['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
							<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $x['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer l’hôtel ' . $x['hotel'] . ' ? Cette action est définitive.')); ?>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden>
			<?php echo $this->Icon->svg('search'); ?>
			<b>Aucun hôtel trouvé</b>
			<p>Aucun hôtel ne correspond à cette recherche ou à cette ville.</p>
		</div>
	<?php endif; ?>
</div>
