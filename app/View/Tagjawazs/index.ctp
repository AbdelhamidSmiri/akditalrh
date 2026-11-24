<div class="tagjawazs index"></div>
<div class="page-header">
	<h1 class="title-page">Tagjawazs</h1>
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
																				<th>Réf. Jawaz</th>
													<th class="actions">Actions</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($tagjawazs as $tagjawaz): ?>
	<tr>
		<td>
			<?php echo $this->Html->link($tagjawaz['User']['nom'], array('controller' => 'users', 'action' => 'view', $tagjawaz['User']['id'])); ?>
		</td>
		<td>
			<?php echo $this->Html->link($tagjawaz['Site']['site'], array('controller' => 'sites', 'action' => 'view', $tagjawaz['Site']['id'])); ?>
		</td>
		<td><?php echo $tagjawaz['Tagjawaz']['ref_jawaz']; ?></td>
		<td class="actions">
			<?php echo $this->Html->link(__('Voir'), array('action' => 'view', $tagjawaz['Tagjawaz']['id'])); ?> / 
			<?php echo $this->Html->link(__('Modifier'), array('action' => 'edit', $tagjawaz['Tagjawaz']['id'])); ?> /
			<?php echo $this->Form->postLink(__('Supprimer'), array('action' => 'delete', $tagjawaz['Tagjawaz']['id']), array('confirm' => __('Supprimer cet élément (#%s) ? Cette action est définitive.', $tagjawaz['Tagjawaz']['id']))); ?>
		</td>
	</tr>
<?php endforeach; ?>
			<?php if (empty($tagjawazs)): ?>
				<?php echo $this->element('empty_table', array('colspan' => 4)); ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>

</div>