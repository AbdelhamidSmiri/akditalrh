<?php
/**
 * Uploaded files as tiles. Images open in the in-page viewer, PDFs in a new tab.
 * Params: folder (storage folder), groups (label => JSON string or array of stored file names)
 */
$empty = isset($empty) ? $empty : 'Aucun document joint.';
$tiles = array();
foreach ($groups as $label => $raw) {
	$files = is_array($raw) ? $raw : json_decode((string)$raw, true);
	if (!is_array($files)) {
		continue;
	}
	$files = array_values(array_filter($files, 'strlen'));
	foreach ($files as $i => $file) {
		$tiles[] = array('label' => $label . (count($files) > 1 ? ' · ' . ($i + 1) : ''), 'file' => $file);
	}
}
?>
<?php if (empty($tiles)): ?>
	<p class="ui-docs__empty"><?php echo h($empty); ?></p>
<?php else: ?>
	<div class="ui-docs">
		<?php foreach ($tiles as $t):
			$url = $this->File->storageUrl($folder, $t['file']);
			$ext = strtolower(pathinfo($t['file'], PATHINFO_EXTENSION));
			$isImg = in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp'), true);
		?>
			<a class="ui-doc" href="<?php echo h($url); ?>" target="_blank" rel="noopener"<?php echo $isImg ? ' data-viewer data-title="' . h($t['label']) . '"' : ''; ?>>
				<?php if ($isImg): ?>
					<span class="ui-doc__thumb"><img src="<?php echo h($url); ?>" alt="" loading="lazy" decoding="async"></span>
				<?php elseif ($ext === 'pdf'): ?>
					<span class="ui-doc__thumb ui-doc__thumb--pdf">PDF</span>
				<?php else: ?>
					<span class="ui-doc__thumb"><?php echo $this->Icon->svg('file-text'); ?></span>
				<?php endif; ?>
				<span><b><?php echo h($t['label']); ?></b><small><?php echo $isImg ? 'Image · aperçu' : strtoupper(h($ext)) . ' · ouvrir'; ?></small></span>
				<?php echo $this->Icon->svg($isImg ? 'eye' : 'download'); ?>
			</a>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
