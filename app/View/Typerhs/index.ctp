<!-- cc -->
<div class="row">
	<div class="col"></div>
	<div class="col-lg-11 m-t-25">
		<h2 class="title-1 mb-25"><?php echo 'Type Rh'; ?>

			<div class="float-right">

				<button class="au-btn au-btn-icon btn btn-success" data-toggle="modal" data-target="#popup_add">
					<i class="fas fa-plus"></i> Ajouter
				</button>
				<div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title" id="exampleModalLongTitle">Ajouter</h5>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<?php echo $this->Form->create('Typerh', array('url' => array('action' => 'add'))); ?>

								<div class='row form-group'>
									<?php
									echo $this->Form->input('code', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Code', 'div' => array('class' => 'col-md-6 m-b-25')));
									echo $this->Form->input('name', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Nom', 'div' => array('class' => 'col-md-6 m-b-25')));
									echo $this->Form->input('color', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Couleur', 'type' => 'color', 'div' => array('class' => 'col-md-6 m-b-25')));
									$type = array("1" => "Afficher dans le rapport", "0" => "Ne pas afficher dans le rapport");
									echo $this->Form->input('rapport', array("options" => $type, 'label' => false, 'class' => 'form-control', 'placeholder' => 'Rapport', 'div' => array('class' => 'col-md-6 m-b-25')));

									?>
								</div>

							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
								<?php echo $this->Form->end(array('label' => 'Ajouter', 'class' => 'btn btn-success')); ?>

							</div>
						</div>
					</div>
				</div>
			</div>
		</h2>
		<div class="table-responsive table--no-card ">
			<table class="table table-borderless table-striped table-earning" id="example">
				<thead class="thead-dark">
					<tr>
						<th>Code</th>
						<th>Nom</th>
						<th>Couleur</th>
						<th>Rapport</th>
						<th>#</th>
					</tr>
				</thead>
				<tbody>
					<?php
					foreach ($typerhs as $typerh) : ?>
						<tr>
							<td><?php echo h($typerh['Typerh']['code']); ?>&nbsp;</td>
							<td><?php echo h($typerh['Typerh']['name']); ?>&nbsp;</td>
							<td>
								<div style="width: 120px; height: 20px; background-color: <?php echo h($typerh['Typerh']['color']); ?>;"></div>
								&nbsp;
							</td>
							<td><?php
								$type = array("1" => "Afficher dans le rapport", "0" => "Ne pas afficher dans le rapport");
								echo $type[$typerh['Typerh']['rapport']]; ?>&nbsp;</td>


							<td>
								<div class="table-data-feature">
									<?php echo $this->Html->link('', array('action' => 'edit', $typerh['Typerh']['id']), array('class' => 'item item-edit fas fa-pencil-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Éditer')); ?>
									<?php echo $this->Form->postLink('', array('action' => 'delete', $typerh['Typerh']['id']), array('class' => 'item item-remove far fa-trash-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Supprimer'), __('Etes-vous sur de vouloir supprimer ?')); ?>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>

				</tbody>
			</table>
		</div>
	</div>
	<div class="col"></div>
</div>
<!-- cc -->
<script>
	$(function() {
		$('#example1').DataTable({
			"paging": false,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": false,
			"autoWidth": true,
			"bSort": false,
			"iDisplayLength": 250,
			"aaSorting": [],
			dom: 'Bfrtip',
			buttons: [
				'excel'
			]
		});
	});
</script>