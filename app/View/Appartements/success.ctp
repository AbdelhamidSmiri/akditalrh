<?php
/**
 * Confirmation after BeneficiairesController::add() (redirects here with the apartment id).
 */
$this->assign('title', 'Affectation enregistrée');
$apptId = isset($this->request->params['pass'][0]) ? (int)$this->request->params['pass'][0] : 0;
?>
<section class="done-card" aria-labelledby="done-title">
	<span class="done-card__ico"><?php echo $this->Icon->svg('circle-check'); ?></span>
	<h2 id="done-title">L’affectation est enregistrée</h2>
	<p>La personne reçoit un e-mail pour accepter les conditions du logement. L’affectation passe à « validée » dès son accord, puis à « logé » à son arrivée.</p>
	<ol class="done-card__steps">
		<li class="is-done"><?php echo $this->Icon->svg('check', 'ui-ico--sm'); ?> Logement réservé</li>
		<li><?php echo $this->Icon->svg('file-text', 'ui-ico--sm'); ?> Conditions acceptées par e-mail</li>
		<li><?php echo $this->Icon->svg('house', 'ui-ico--sm'); ?> Arrivée dans l’appartement</li>
	</ol>
	<div class="done-card__actions">
		<?php if ($apptId): ?>
			<?php echo $this->Html->link($this->Icon->svg('building-2') . ' Voir l’appartement', array('controller' => 'appartements', 'action' => 'view', $apptId), array('class' => 'ui-btn ui-btn--primary', 'escape' => false)); ?>
		<?php endif; ?>
		<?php echo $this->Html->link($this->Icon->svg('list') . ' Toutes les affectations', array('controller' => 'beneficiaires', 'action' => 'index'), array('class' => 'ui-btn ui-btn--secondary', 'escape' => false)); ?>
		<?php echo $this->Html->link($this->Icon->svg('plus') . ' Nouvelle affectation', array('controller' => 'beneficiaires', 'action' => 'add'), array('class' => 'ui-btn ui-btn--ghost', 'escape' => false)); ?>
	</div>
</section>
