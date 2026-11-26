<?php
/**
 * Sheets: "Nouvelle demande" (create) and "Plus / Compte" (more).
 * Native <dialog>; opened by any [data-sheet-open="id"], closed by Esc, backdrop tap, drag down.
 */
$create = $this->Nav->createItems();
$nom = AuthComponent::user('nom');
$prenom = AuthComponent::user('prenom');
?>
<?php if (!empty($create)): ?>
<dialog class="ui-sheet" id="sheet-create" aria-labelledby="sheet-create-title">
	<div class="ui-sheet__panel">
		<div class="ui-sheet__grab" aria-hidden="true"></div>
		<div class="ui-sheet__head">
			<h2 id="sheet-create-title">Nouvelle demande</h2>
			<button type="button" class="ui-btn ui-btn--ghost ui-btn--icon" data-sheet-close aria-label="Fermer"><?php echo $this->Icon->svg('x'); ?></button>
		</div>
		<div class="ui-sheet__create">
			<?php foreach ($create as $c): ?>
				<a href="<?php echo $this->Html->url($c['url']); ?>">
					<span class="ui-row__ico<?php echo $c['icon'] === 'bed-double' ? ' ui-row__ico--hotel' : ''; ?>"><?php echo $this->Icon->svg($c['icon'], 'ui-ico--lg'); ?></span>
					<b><?php echo h($c['label']); ?></b>
					<small><?php echo h($c['hint']); ?></small>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</dialog>
<?php endif; ?>

<dialog class="ui-sheet" id="sheet-more" aria-labelledby="sheet-more-title">
	<div class="ui-sheet__panel">
		<div class="ui-sheet__grab" aria-hidden="true"></div>
		<div class="ui-sheet__head">
			<h2 id="sheet-more-title"><?php echo $this->Nav->isAdmin() ? 'Plus' : 'Compte'; ?></h2>
			<button type="button" class="ui-btn ui-btn--ghost ui-btn--icon" data-sheet-close aria-label="Fermer"><?php echo $this->Icon->svg('x'); ?></button>
		</div>

		<?php foreach ($this->Nav->moreSections() as $section): ?>
			<div class="ui-sheet__group">
				<div class="ui-sheet__label"><?php echo h($section['label']); ?></div>
				<?php foreach ($section['items'] as $item): ?>
					<a class="ui-sheet__item" href="<?php echo $this->Html->url($item['url']); ?>"<?php echo $this->Nav->isActive($item) ? ' aria-current="page"' : ''; ?>>
						<?php echo $this->Icon->svg($section['icon']); ?> <?php echo h($item['label']); ?> <?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>

		<div class="ui-sheet__group">
			<div class="ui-sheet__profile">
				<span class="ui-avatar ui-avatar--lg"><?php echo $this->Ui->initials($nom, $prenom); ?></span>
				<div><b><?php echo h(trim($nom . ' ' . $prenom)); ?></b><small><?php echo h(AuthComponent::user('Role.role')); ?></small></div>
			</div>
			<div class="ui-sheet__label">Apparence</div>
			<?php echo $this->element('shell/theme_switch'); ?>
			<a class="ui-sheet__item ui-sheet__item--danger" href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'logout')); ?>">
				<?php echo $this->Icon->svg('log-out'); ?> Se déconnecter
			</a>
		</div>
	</div>
</dialog>
