<div class="cartecarburants index"></div>
<div class="page-header">
	<h1 class="title-page">Cartecarburants</h1>
	<span class="slogan"></span>
</div>
<div class="col-md-5">
	<div class="search-section">
		<div class="input-group mb-3">
			<span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
			<input type="text" class="form-control" id="search_input" placeholder="Rechercher" aria-label="Search">
			<button class="btn btn-primary-rounded" type="button"><i class="fa-solid fa-magnifying-glass"></i> Rechercher</button>
		</div>
	</div>
</div>
<div class="col-md-12 filter-section"></div>
<div class="content-table">
	<table class="table table-akdital">
		<thead>
			<tr>
																								<th>Collaborateur</th>
																				<th>Site</th>
																				<th>Prestataire</th>
																				<th>Identifiant</th>
																				<th>Libellé de la carte</th>
																				<th>Utilisateur</th>
																				<th>Nouveau plafond</th>
																				<th>Type MT</th>
																				<th>Statut</th>
																				<th>Créé le</th>
																						<th class="actions">Actions</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($cartecarburants as $cartecarburant): ?>
	<tr>
		<td>
			<?php echo $this->Html->link($cartecarburant['User']['nom'], array('controller' => 'users', 'action' => 'view', $cartecarburant['User']['id'])); ?>
		</td>
		<td>
			<?php echo $this->Html->link($cartecarburant['Site']['site'], array('controller' => 'sites', 'action' => 'view', $cartecarburant['Site']['id'])); ?>
		</td>
		<td><?php echo $cartecarburant['Cartecarburant']['prestataire']; ?></td>
		<td><?php echo $cartecarburant['Cartecarburant']['identifiant']; ?></td>
		<td><?php echo $cartecarburant['Cartecarburant']['carte_labelle']; ?></td>
		<td><?php echo $cartecarburant['Cartecarburant']['utilisateur']; ?></td>
		<td><?php echo $cartecarburant['Cartecarburant']['nv_plafond']; ?></td>
		<td><?php echo $cartecarburant['Cartecarburant']['type_mt']; ?></td>
		<td><?php echo $cartecarburant['Cartecarburant']['status']; ?></td>
		<td><?php echo $cartecarburant['Cartecarburant']['created']; ?></td>
		<td class="actions">
			<?php echo $this->Html->link(__('Voir'), array('action' => 'view', $cartecarburant['Cartecarburant']['id'])); ?> / 
			<?php echo $this->Html->link(__('Modifier'), array('action' => 'edit', $cartecarburant['Cartecarburant']['id'])); ?> /
			<?php echo $this->Form->postLink(__('Supprimer'), array('action' => 'delete', $cartecarburant['Cartecarburant']['id']), array('confirm' => __('Supprimer cet élément (#%s) ? Cette action est définitive.', $cartecarburant['Cartecarburant']['id']))); ?>
		</td>
	</tr>
<?php endforeach; ?>
			<?php if (empty($cartecarburants)): ?>
				<?php echo $this->element('empty_table', array('colspan' => 11)); ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>

</div>