<?php
/**
 * Calendrier des contrats (Admin). Data: VoituresController::calendrier() (unchanged).
 * Server-rendered timeline of contract end dates: a 12-month strip to jump between months, then the
 * contracts grouped by month. Replaces FullCalendar + jQuery + moment (CDN) and no longer prints the
 * raw records (user rows included) into the page.
 */
$this->assign('title', 'Calendrier des contrats');
$this->set('pageSubtitle', 'Les fins de contrat de location, mois par mois, pour anticiper les renouvellements et les restitutions.');
$this->assign('pageActions', $this->Html->link($this->Icon->svg('list') . ' Liste des véhicules', array('action' => 'index'), array('class' => 'ui-btn ui-btn--secondary', 'escape' => false)));

$months = array('janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre');
$short = array('janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.');
$thisMonth = date('Y-m');

$groups = array('late' => array());
$undated = 0;
foreach ($voitures as $row) {
	$v = $row['Voiture'];
	if (empty($v['fin_contrat']) || strpos($v['fin_contrat'], '0000') === 0) {
		$undated++;
		continue;
	}
	$c = $this->Fleet->contract($v);
	$key = $c['state'] === 'expired' ? 'late' : substr($v['fin_contrat'], 0, 7);
	$groups[$key][] = array('v' => $v, 'u' => isset($row['User']) ? $row['User'] : array(), 'c' => $c);
}
foreach ($groups as &$g) {
	usort($g, function ($a, $b) { return strcmp($a['v']['fin_contrat'], $b['v']['fin_contrat']); });
}
unset($g);
$late = $groups['late'];
unset($groups['late']);
ksort($groups);

// strip: "En retard" + the next 12 months + "Plus tard"
$strip = array();
$strip[] = array('key' => 'late', 'label' => 'Retard', 'n' => count($late), 'cls' => 'past');
$later = 0;
for ($i = 0; $i < 12; $i++) {
	$k = date('Y-m', strtotime(date('Y-m-01') . " +$i month"));
	$m = (int)substr($k, 5, 2);
	$strip[] = array('key' => $k, 'label' => $short[$m - 1] . ($m === 1 || $i === 0 ? ' ' . substr($k, 2, 2) : ''), 'n' => isset($groups[$k]) ? count($groups[$k]) : 0, 'cls' => $i < 3 ? 'soon' : '');
}
$lastStrip = date('Y-m', strtotime(date('Y-m-01') . ' +11 month'));
foreach ($groups as $k => $g) {
	if ($k > $lastStrip) {
		$later += count($g);
	}
}
$strip[] = array('key' => 'later', 'label' => 'Après', 'n' => $later, 'cls' => '');
// scale on the 12 months; the two catch-all columns are capped at full height
$max = max(1, max(array_map(function ($s) { return in_array($s['key'], array('late', 'later'), true) ? 0 : $s['n']; }, $strip)));
$next90 = 0;
foreach ($groups as $g) {
	foreach ($g as $it) {
		if ($it['c']['state'] === 'soon') {
			$next90++;
		}
	}
}

$item = function ($it) use ($short) {
	$v = $it['v'];
	$u = $it['u'];
	$c = $it['c'];
	$ts = strtotime($v['fin_contrat']);
	$who = trim(($u['nom'] ?? '') . ' ' . ($u['prenom'] ?? ''));
	ob_start(); ?>
	<li>
		<a class="cal-item cal-item--<?php echo $c['state']; ?>" href="<?php echo $this->Html->url(array('action' => 'view', $v['id'])); ?>">
			<span class="cal-day"><b><?php echo date('j', $ts); ?></b><small><?php echo $short[(int)date('n', $ts) - 1] . (date('Y', $ts) !== date('Y') ? ' ' . date('y', $ts) : ''); ?></small></span>
			<span class="cal-item__main">
				<span><span class="plate"><?php echo $this->Fleet->plate($v['immatriculation']); ?></span><b><?php echo h($this->Fleet->name($v['marque'], $v['modele'])); ?></b></span>
				<small><?php echo h(implode(' · ', array_filter(array($who ?: 'Non attribué', strtoupper(trim((string)$v['ste_location'])), $v['valeur_locative_ht'] ? html_entity_decode(strip_tags($this->Fleet->money($v['valeur_locative_ht']))) . ' HT / mois' : '')))); ?></small>
			</span>
			<span class="ui-tag ui-tag--<?php echo $c['kind']; ?>"><?php echo h($c['label']); ?></span>
		</a>
	</li>
	<?php return ob_get_clean();
};
?>
<section class="ui-module appt-figs" aria-label="Synthèse">
	<div class="ui-figs">
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--danger"></span>En retard</span><span class="ui-fig__num"><?php echo count($late); ?></span><span class="ui-fig__note">contrats terminés</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--warn"></span>Sous 90 jours</span><span class="ui-fig__num"><?php echo $next90; ?></span><span class="ui-fig__note">à préparer</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--ok"></span>Sur 12 mois</span><span class="ui-fig__num"><?php echo array_sum(array_map(function ($s) { return in_array($s['key'], array('late', 'later'), true) ? 0 : $s['n']; }, $strip)); ?></span><span class="ui-fig__note">fins de contrat</span></div>
		<div class="ui-fig"><span class="ui-fig__label"><span class="dot dot--muted"></span>Sans date</span><span class="ui-fig__num"><?php echo $undated; ?></span><span class="ui-fig__note">à compléter</span></div>
	</div>
</section>

<section class="ui-module" aria-labelledby="cal-title" id="cal">
	<div class="ui-module__head">
		<h2 class="ui-module__tab" id="cal-title"><span class="ui-module__count"><?php echo $this->Icon->svg('calendar-days'); ?></span>Échéances</h2>
		<button type="button" class="ui-module__more" data-cal-all hidden>Tout afficher</button>
	</div>
	<div class="cal-strip" style="--n: <?php echo count($strip); ?>" role="group" aria-label="Choisir un mois">
		<?php foreach ($strip as $s): ?>
			<button type="button" class="cal-month<?php echo $s['cls'] ? ' cal-month--' . $s['cls'] : ''; ?><?php echo !$s['n'] ? ' cal-month--empty' : ''; ?>" data-cal-month="<?php echo h($s['key']); ?>" aria-pressed="false"<?php echo !$s['n'] ? ' disabled' : ''; ?>
				aria-label="<?php echo h($s['label']); ?> : <?php echo $s['n']; ?> fin<?php echo $s['n'] > 1 ? 's' : ''; ?> de contrat">
				<span class="cal-month__bar"><span style="height: <?php echo $s['n'] ? max(8, min(100, (int)round($s['n'] / $max * 100))) : 0; ?>%"></span><b><?php echo $s['n']; ?></b></span>
				<small><?php echo h($s['label']); ?></small>
			</button>
		<?php endforeach; ?>
	</div>

	<div class="cal-list-wrap">
		<?php if (!empty($late)): ?>
			<div class="cal-group" data-cal-group="late">
				<div class="cal-group__head"><h3 class="is-plain">Contrats terminés</h3><span><?php echo count($late); ?> à renouveler ou restituer</span></div>
				<ul class="cal-list"><?php foreach ($late as $it) echo $item($it); ?></ul>
			</div>
		<?php endif; ?>
		<?php foreach ($groups as $k => $g):
			$m = (int)substr($k, 5, 2);
			$label = $months[$m - 1] . ' ' . substr($k, 0, 4);
		?>
			<div class="cal-group" data-cal-group="<?php echo h($k > $lastStrip ? 'later' : $k); ?>">
				<div class="cal-group__head"><h3><?php echo h($label); ?><?php echo $k === $thisMonth ? ' · ce mois-ci' : ''; ?></h3><span><?php echo count($g); ?> fin<?php echo count($g) > 1 ? 's' : ''; ?> de contrat</span></div>
				<ul class="cal-list"><?php foreach ($g as $it) echo $item($it); ?></ul>
			</div>
		<?php endforeach; ?>
		<?php if (empty($late) && empty($groups)): ?>
			<div class="ui-list-empty">
				<?php echo $this->Icon->svg('calendar-days'); ?>
				<b>Aucune échéance</b>
				<p>Les fins de contrat apparaîtront ici dès que les véhicules auront une date de fin.</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<script>
(function () {
	var root = document.getElementById('cal');
	var all = root.querySelector('[data-cal-all]');
	var buttons = root.querySelectorAll('[data-cal-month]');
	var groups = root.querySelectorAll('[data-cal-group]');
	function show(key) {
		buttons.forEach(function (b) { b.setAttribute('aria-pressed', String(b.dataset.calMonth === key)); });
		groups.forEach(function (g) { g.hidden = !!key && g.dataset.calGroup !== key; });
		all.hidden = !key;
	}
	buttons.forEach(function (b) {
		b.addEventListener('click', function () { show(b.getAttribute('aria-pressed') === 'true' ? null : b.dataset.calMonth); });
	});
	all.addEventListener('click', function () { show(null); });
})();
</script>
