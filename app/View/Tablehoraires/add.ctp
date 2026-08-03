<style type="text/css">
	label {
    color: #1981da;
}
.m-b-30{
	margin-bottom: 30px;
}
</style>
<div class="row">
<div class="col-md-2"></div>
<div class="col-md-8">
<div class="card card-info">
	<div class="card-header">
        <h3 class="card-title"><?php echo __('Ajouter une table d\'horaire'); ?></h3>
    </div>
	
        
            
                <div class="card-body">
				<?php echo $this->Form->create('Tablehoraire'); ?>

	<?php
		echo $this->Form->input('name',array('class'=>'form-control','label'=>'Nom', 'div' => array('class' => 'col-md-12 m-b-30')));
	?>
					<div class="col-md-12 m-b-30">
						<label for="UserSupervisor">Lundi</label>
					<select name="data[Tablehoraire][1]" class="form-control">
						<?php foreach ($refplannings as $key => $refplanning) {?>
							<option value="<?php echo $key; ?>"><?php echo $refplanning; ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col-md-12 m-b-30">
				<label for="UserSupervisor">Mardi</label>
					<select name="data[Tablehoraire][2]" class="form-control">

						<?php foreach ($refplannings as $key => $refplanning) {?>
							<option value="<?php echo $key; ?>"><?php echo $refplanning; ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col-md-12 m-b-30">
					<label for="UserSupervisor">Mercredi</label>
					<select name="data[Tablehoraire][3]" class="form-control">
						<?php foreach ($refplannings as $key => $refplanning) {?>
							<option value="<?php echo $key; ?>"><?php echo $refplanning; ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col-md-12 m-b-30">
					<label for="UserSupervisor">Jeudi</label>
					<select name="data[Tablehoraire][4]" class="form-control">
						<?php foreach ($refplannings as $key => $refplanning) {?>
							<option value="<?php echo $key; ?>"><?php echo $refplanning; ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col-md-12 m-b-30">
					<label for="UserSupervisor">Vendredi</label>
					<select name="data[Tablehoraire][5]" class="form-control">
						<?php foreach ($refplannings as $key => $refplanning) {?>
							<option value="<?php echo $key; ?>"><?php echo $refplanning; ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col-md-12 m-b-30">
					<label for="UserSupervisor">Samedi</label>
					<select name="data[Tablehoraire][6]" class="form-control">
						<?php foreach ($refplannings as $key => $refplanning) {?>
							<option value="<?php echo $key; ?>"><?php echo $refplanning; ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col-md-12 m-b-30">
					<label for="UserSupervisor">Dimanche</label>
					<select name="data[Tablehoraire][7]" class="form-control">
						<?php foreach ($refplannings as $key => $refplanning) {?>
							<option value="<?php echo $key; ?>"><?php echo $refplanning; ?></option>
						<?php } ?>
					</select>
				</div>
</div>
<div class="card-footer">
<?php echo $this->Form->end(array('label' => 'Envoyer','class'=>'btn btn-outline-info','div' => array('class' => 'well text-center'))); ?>

</div>
</div>
</div>
</div>




