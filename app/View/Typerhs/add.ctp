<div class="row">
	<div class="col-md-2"></div>
	<div class="col-md-8">
		<div class="card card-info">
			<div class="card-header">
				<h3 class="card-title">Ajouter un type de RH</h3>
			</div>



			<div class="card-body">
				<?php echo $this->Form->create('Typerh'); ?>
				<?php
				echo $this->Form->input('code', array('class' => 'form-control'));
				echo $this->Form->input('name', array('class' => 'form-control'));
				echo $this->Form->input('color', array('class' => 'form-control'));
				$type = array("1" => "Afficher dans le rapport", "0" => "Ne pas afficher dans le rapport");
				echo $this->Form->input('rapport', array("options" => $type, 'class' => 'form-control'));
				$type = array("1" => "Soustraction du jour de travail", "0" => "Ne pas Soustracté du jour de travail");
				echo $this->Form->input('rapport_reduction', array("options" => $type, 'class' => 'form-control'));
				$type = array("1" => "Ajouter dans la declaration de la CNSS", "0" => "Ne pas Ajouter dans la declaration de la CNSS");
				echo $this->Form->input('rapport_cnss', array("options" => $type, 'class' => 'form-control'));
				?>

			</div>
			<div class="box-footer">
				<?php echo $this->Form->end(array('label' => 'Envoyer', 'class' => 'btn btn-outline-info', 'div' => array('class' => 'well text-center'))); ?>

			</div>
		</div>
	</div>
</div>