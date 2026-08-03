<div class="row">
	<div class="col-md-2"></div>
	<div class="col-md-8">
		<div class="card card-info">
			<div class="card-header">
				<h3 class="card-title">Editer Type de RH</h3>
			</div>
			<div class="card-body">
				<?php echo $this->Form->create('Typerh'); ?>
				<?php
				echo $this->Form->input('id', array('class' => 'form-control'));
				echo $this->Form->input('code', array('class' => 'form-control'));
				echo $this->Form->input('name', array('class' => 'form-control'));
				// Utilisation de type 'color' pour le champ de couleur
				echo $this->Form->input('color', array(
					'type' => 'color',
					'class' => 'form-control',
					'oninput' => 'updateColorPreview(this.value)',

				));
				$type = array("1" => "Afficher dans le rapport", "0" => "Ne pas afficher dans le rapport");
				echo $this->Form->input('rapport', array("options" => $type, 'class' => 'form-control'));
				?>
			</div>
			<div class="box-footer">
				<?php echo $this->Form->end(array('label' => 'Envoyer', 'class' => 'btn btn-outline-info', 'div' => array('class' => 'well text-center'))); ?>
			</div>
		</div>
	</div>
</div>

<div id="colorPreview" style="width: 20px; height: 20px; margin-top: 5px;"></div>

<script type="text/javascript">
	function updateColorPreview(color) {
		document.getElementById('colorPreview').style.backgroundColor = color;
	}
</script>