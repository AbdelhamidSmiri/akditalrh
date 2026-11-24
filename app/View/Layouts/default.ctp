<?php
/**
 * App shell for every authenticated screen.
 * One document, two navigation systems (desktop rail / mobile tab bar + sheets),
 * switched by CSS at 992px. Content renders once.
 * Views may set $pageSubtitle and a 'pageActions' block (desktop header buttons).
 */
$pageTitle = strip_tags((string)$this->fetch('title'));
// Generated screens keep Cake's default title (the controller name): say what the page does
$defaultTitle = Inflector::humanize(Inflector::underscore($this->request->params['controller']));
$verbs = array('add' => 'Ajouter', 'edit' => 'Modifier', 'view' => 'Détail');
if (strcasecmp($pageTitle, $defaultTitle) === 0 && isset($verbs[$this->request->params['action']])) {
	$pageTitle = $verbs[$this->request->params['action']] . ' · ' . $pageTitle;
	$this->assign('title', $pageTitle); // app bar, breadcrumb and <title> read it too
}
$pageSubtitle = isset($pageSubtitle) ? $pageSubtitle : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<?php echo $this->element('shell/head', array('legacy' => true)); ?>
</head>
<body class="app<?php echo $this->fetch('bodyClass') ? ' ' . h($this->fetch('bodyClass')) : ''; ?>" data-role="<?php echo h(strtolower((string)AuthComponent::user('Role.role'))); ?>">
	<a class="ui-skip" href="#main">Aller au contenu</a>

	<?php echo $this->element('shell/topbar'); ?>

	<div class="app-shell">
		<?php echo $this->element('shell/rail'); ?>

		<main class="app-main" id="main" tabindex="-1">
			<div class="app-main__inner">
				<header class="ui-pagehead">
					<div>
						<h1><?php echo h($pageTitle); ?></h1>
						<?php if ($pageSubtitle !== ''): ?>
							<p><?php echo h($pageSubtitle); ?></p>
						<?php endif; ?>
					</div>
					<?php
					$headActions = $this->fetch('pageActions');
					if ($headActions === '') {
						foreach ($this->Nav->pageActions() as $pa) {
							$headActions .= $this->Html->link($this->Icon->svg($pa['icon']) . ' ' . h($pa['label']), $pa['url'], array('class' => 'ui-btn ' . ($pa['primary'] ? 'ui-btn--primary' : 'ui-btn--secondary'), 'escape' => false));
						}
					}
					?>
					<?php if ($headActions !== ''): ?>
						<div class="ui-pagehead__actions"><?php echo $headActions; ?></div>
					<?php endif; ?>
				</header>

				<div id="content">
					<?php echo $this->fetch('content'); ?>
				</div>
			</div>
		</main>
	</div>

	<?php echo $this->element('shell/tabbar'); ?>
	<?php echo $this->element('shell/sheets'); ?>
	<?php echo $this->element('shell/flash'); ?>
</body>
</html>
