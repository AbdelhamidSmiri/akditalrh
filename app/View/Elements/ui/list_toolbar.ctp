<?php
/**
 * Toolbar for a request list: search + status chips + live count.
 * Params:
 *   items  array of status kinds (progress|ok|danger|muted), one per record, for the chip counts
 *   placeholder  search placeholder
 *   statuses  (optional) subset/order of kinds to offer as chips
 */
$items = isset($items) ? $items : array();
$counts = array_count_values($items);
$labels = array('progress' => 'En cours', 'ok' => 'Validées', 'danger' => 'Annulées / refusées', 'muted' => 'Autres');
$statuses = isset($statuses) ? $statuses : array('progress', 'ok', 'danger');
$total = count($items);
?>
<div class="ui-listbar">
	<label class="ui-search">
		<span class="sr-only">Rechercher</span>
		<?php echo $this->Icon->svg('search'); ?>
		<input type="search" data-list-search placeholder="<?php echo h(isset($placeholder) ? $placeholder : 'Rechercher'); ?>" autocomplete="off" enterkeyhint="search">
	</label>
	<?php if ($total > 0): ?>
		<div class="ui-chips" role="group" aria-label="Filtrer par statut">
			<button type="button" class="ui-chip" data-list-status="all" aria-pressed="true">Toutes <span class="n"><?php echo $total; ?></span></button>
			<?php foreach ($statuses as $s): if (empty($counts[$s])) continue; ?>
				<button type="button" class="ui-chip" data-list-status="<?php echo h($s); ?>" aria-pressed="false"><?php echo h($labels[$s]); ?> <span class="n"><?php echo (int)$counts[$s]; ?></span></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<span class="ui-listbar__count" data-list-count aria-live="polite"><?php echo $total; ?> demande<?php echo $total > 1 ? 's' : ''; ?></span>
</div>
