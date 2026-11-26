<?php
/** Villes (Admin). Data: VillesController::index() (each city with Site[], Hotel[], Appartement[]). */
$this->assign('title', 'Villes');
$this->set('pageSubtitle', 'Les villes où Akdital a des sites, des hôtels conventionnés ou des appartements.');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('plus') . ' Nouvelle ville', array('action' => 'add'), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)));
$name = function ($v) { return mb_convert_case(trim((string)$v), MB_CASE_TITLE, 'UTF-8'); };
usort($villes, function ($a, $b) use ($name) { return strcmp($name($a['Ville']['ville']), $name($b['Ville']['ville'])); });
$counts = isset($counts) ? $counts : array();
$n = function ($row, $k) use ($counts) { $id = $row['Ville']['id']; return isset($counts[$k]) ? (isset($counts[$k][$id]) ? $counts[$k][$id] : 0) : count($row[$k] ?? array()); };
?>
<div class="ui-list" data-list data-noun="ville">
	<div class="ui-listbar">
		<label class="ui-search">
			<span class="sr-only">Rechercher</span>
			<?php echo $this->Icon->svg('search'); ?>
			<input type="search" data-list-search placeholder="Rechercher une ville…" autocomplete="off" enterkeyhint="search">
		</label>
		<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo count($villes); ?> villes</span>
	</div>
	<?php if (empty($villes)): ?>
		<div class="ui-list-empty"><?php echo $this->Icon->svg('map-pin'); ?><b>Aucune ville</b><p>Ajoutez les villes avant de créer des sites, des hôtels ou des appartements.</p></div>
	<?php else: ?>
		<ul class="set-grid">
			<?php foreach ($villes as $row): $v = $row['Ville']; $sites = $n($row, 'Site'); $hotels = $n($row, 'Hotel'); $appts = $n($row, 'Appartement'); ?>
				<li data-item data-status="all" data-search="<?php echo $this->Ui->searchText(array($v['ville'])); ?>">
					<article class="set-card">
						<a class="set-card__link" href="<?php echo $this->Html->url(array('action' => 'view', $v['id'])); ?>">
							<span class="set-card__ico"><?php echo $this->Icon->svg('map-pin'); ?></span>
							<span class="set-card__main"><b><?php echo h($name($v['ville'])); ?></b><small><?php echo ($sites + $hotels + $appts) ? 'Utilisée' : 'Pas encore utilisée'; ?></small></span>
						</a>
						<div class="set-card__stats">
							<span><b><?php echo $sites; ?></b> site<?php echo $sites > 1 ? 's' : ''; ?></span>
							<span><b><?php echo $hotels; ?></b> hôtel<?php echo $hotels > 1 ? 's' : ''; ?></span>
							<span><b><?php echo $appts; ?></b> appart.</span>
						</div>
						<div class="set-card__actions">
							<?php echo $this->Html->link($this->Icon->svg('pencil') . '<span class="sr-only">Modifier</span>', array('action' => 'edit', $v['id']), array('class' => 'ui-act', 'escape' => false, 'title' => 'Modifier')); ?>
							<?php echo $this->Form->postLink($this->Icon->svg('trash-2') . '<span class="sr-only">Supprimer</span>', array('action' => 'delete', $v['id']), array('class' => 'ui-act ui-act--danger', 'escape' => false, 'title' => 'Supprimer', 'confirm' => 'Supprimer la ville ' . $name($v['ville']) . ' ? Cette action est définitive.')); ?>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="ui-list-empty" data-list-noresult hidden><?php echo $this->Icon->svg('search'); ?><b>Aucune ville trouvée</b><p>Aucune ville ne correspond à cette recherche.</p></div>
	<?php endif; ?>
</div>
