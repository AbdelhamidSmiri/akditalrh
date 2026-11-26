<?php
/**
 * Détail d'une requête véhicule (Admin). Data: ParcController::view_requete() ($demande with User).
 * Shows the RH → DGD → Achats validation path from the stored dates and comments (read-only, as before).
 */
$d = $demande['Demandevoiture'];
$u = $demande['User'];
$who = trim(($u['nom'] ?? '') . ' ' . ($u['prenom'] ?? ''));
$status = (string)$d['status_demande'];
$labels = array('0' => array('progress', 'En cours'), '1' => array('info', 'Validée RH'), '2' => array('ok', 'Validée'));
$st = isset($labels[$status]) ? $labels[$status] : array('muted', $status !== '' ? $status : 'Inconnu');
$name = $this->Fleet->name($d['marque'], $d['modele']);
$this->assign('title', 'Requête de ' . ($who ?: 'collaborateur'));
$this->set('pageSubtitle', trim(($name ?: 'Véhicule') . ' · reçue le ' . $this->Ui->date($d['created'], true)));
$steps = array(
	array('RH', $d['date_validation_rh'], $d['commentaire_rh']),
	array('Direction générale déléguée', $d['date_validation_dgd'], $d['commentaire_dgd']),
	array('Achats', $d['date_validation_achat'], $d['commentaire_achat']),
);
$current = false;
?>
<?php echo $this->Html->link($this->Icon->svg('arrow-left') . ' Retour aux requêtes', array('action' => 'requetes_collaborateurs'), array('class' => 'ui-back', 'escape' => false)); ?>
<div class="ui-detail">
	<div class="ui-detail__main">
		<section class="ui-module" aria-labelledby="m-car">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-car"><span class="ui-module__count"><?php echo $this->Icon->svg('car'); ?></span>Véhicule demandé</h2>
				<span class="ui-tag ui-tag--<?php echo $st[0]; ?>"><?php echo h($st[1]); ?></span></div>
			<dl class="ui-dl">
				<div><dt>Modèle</dt><dd><b><?php echo h($name ?: '—'); ?></b></dd></div>
				<div><dt>Catégorie</dt><dd><?php echo h($d['categorie_vr'] ?: '—'); ?></dd></div>
				<div><dt>Durée</dt><dd><?php echo $d['duree_mois'] ? (int)$d['duree_mois'] . ' mois' : '—'; ?></dd></div>
				<div><dt>Kilométrage</dt><dd><?php echo $d['km'] ? $this->Fleet->num($d['km'], 'km') : '—'; ?></dd></div>
				<div><dt>Pneus</dt><dd><?php echo $d['nbr_pneus'] !== null && $d['nbr_pneus'] !== '' ? (int)$d['nbr_pneus'] : '—'; ?></dd></div>
				<div><dt>Service Link</dt><dd><?php echo h($d['service_link'] ?: '—'); ?></dd></div>
				<div><dt>Livraison souhaitée</dt><dd><?php echo $this->Ui->date($d['livraison'], true) ?: '—'; ?></dd></div>
				<div><dt>Nouveau plafond</dt><dd><?php echo (float)$d['nv_plafond'] > 0 ? $this->Fleet->money($d['nv_plafond']) : '—'; ?></dd></div>
			</dl>
			<?php if (!empty($d['description'])): ?><p class="occupant__note" style="margin: 0 16px 16px"><?php echo nl2br(h($d['description'])); ?></p><?php endif; ?>
		</section>
		<?php if (!empty($d['devis'])): ?>
			<section class="ui-module" aria-labelledby="m-quote">
				<div class="ui-module__head"><h2 class="ui-module__tab" id="m-quote"><span class="ui-module__count"><?php echo $this->Icon->svg('receipt'); ?></span>Devis</h2></div>
				<p style="margin: 0; padding: 12px 16px 16px"><?php echo nl2br(h($d['devis'])); ?></p>
			</section>
		<?php endif; ?>
	</div>
	<aside class="ui-detail__aside">
		<section class="ui-module" aria-labelledby="m-who">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-who"><span class="ui-module__count"><?php echo $this->Icon->svg('user'); ?></span>Demandeur</h2></div>
			<?php if (!empty($u['id'])): ?>
				<a class="person person--flat" href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'view', $u['id'])); ?>">
					<span class="ui-avatar ui-avatar--lg"><?php echo $this->Ui->initials($u['nom'] ?? '', $u['prenom'] ?? ''); ?></span>
					<span class="person__main"><b><?php echo h($who); ?></b><small><?php echo h(($u['poste'] ?? '') ?: 'Voir le profil'); ?></small></span>
					<?php echo $this->Icon->svg('chevron-right', 'ui-ico--sm chev'); ?>
				</a>
			<?php endif; ?>
		</section>
		<section class="ui-module" aria-labelledby="m-flow">
			<div class="ui-module__head"><h2 class="ui-module__tab" id="m-flow"><span class="ui-module__count"><?php echo $this->Icon->svg('history'); ?></span>Validation</h2></div>
			<ol class="ui-steps-v">
				<li class="is-done"><span class="dot"><?php echo $this->Icon->svg('check'); ?></span><div><b>Demande envoyée</b><small><?php echo $this->Ui->date($d['created'], true); ?></small></div></li>
				<?php foreach ($steps as $s):
					$done = !empty($s[1]) && strpos((string)$s[1], '0000') !== 0;
					$cls = $done ? 'is-done' : (!$current ? 'is-current' : '');
					if (!$done) $current = true;
				?>
					<li class="<?php echo $cls; ?>"><span class="dot"><?php echo $this->Icon->svg($done ? 'check' : 'clock'); ?></span>
						<div><b><?php echo h($s[0]); ?></b><small><?php echo $done ? 'Validé le ' . $this->Ui->date($s[1], true) : ($cls === 'is-current' ? 'En attente' : 'À venir'); ?></small>
							<?php if (!empty($s[2])): ?><p class="reply"><?php echo nl2br(h($s[2])); ?></p><?php endif; ?></div>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	</aside>
</div>
