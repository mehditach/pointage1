<?php
echo $this->Html->css('date-picker');
echo $this->Html->css('styleview');
?>
<div class="row">
	<div class="col-4 col-sm-12 col-md-4">
		<div class="info-box mb-3">
		<span class="info-box-icon bg-danger elevation-1"><i data-feather="clock"></i></span>

		<div class="info-box-content">
			<span class="info-box-text">Planing</span>
			<span class="info-box-number">
				<span><?php echo h($planing['Planing']['id']); ?></span>
				<span><?php echo $this->Html->link('Editer', array('action' => 'edit',$planing['Planing']['id']), array('class'=>'btn bg-purple btn-flat'));?></span>
			</span>
			
		</div>
		<!-- /.info-box-content -->
		</div>
		<!-- /.info-box -->
	</div>
	<div class="col-4 col-sm-12 col-md-4">
		<div class="info-box mb-3">
		<span class="info-box-icon bg-info elevation-1"><i data-feather="user"></i></span>

		<div class="info-box-content">
			<span class="info-box-text">Employée</span>
			<span class="info-box-number"><?php echo $this->Html->link($planing['User']['name'], array('controller' => 'users', 'action' => 'view', $planing['User']['id'])); ?></span>
		</div>
		<!-- /.info-box-content -->
		</div>
	</div>
	<div class="col-4 col-sm-12 col-md-4">
		<div class="info-box mb-3">
		<span class="info-box-icon bg-warning elevation-1"><i data-feather="type"></i></span>

		<div class="info-box-content">
			<span class="info-box-text">Type</span>
			<span class="info-box-number"><?php echo h($planing['Planing']['type']); ?></span>
		</div>
		<!-- /.info-box-content -->
		</div>
	</div>
	<div class="col-4 col-sm-12 col-md-4">
		<div class="info-box mb-3">
		<span class="info-box-icon bg-success elevation-1"><i data-feather="clock"></i></span>

		<div class="info-box-content">
			<span class="info-box-text">Heure Debut</span>
			<span class="info-box-number"><?php echo h($planing['Planing']['heure_debut1']); ?></span>
		</div>
		<!-- /.info-box-content -->
		</div>
	</div>
	<div class="col-4 col-sm-12 col-md-4">
		<div class="info-box mb-3">
		<span class="info-box-icon bg-danger elevation-1" style="background:red!important"><i data-feather="clock"></i></span>

		<div class="info-box-content">
			<span class="info-box-text">Heure Fin</span>
			<span class="info-box-number"><?php echo h($planing['Planing']['heure_fin1']); ?></span>
		</div>
		<!-- /.info-box-content -->
		</div>
		<!-- /.info-box -->
	</div>

	<div class="col-4 col-sm-12 col-md-4">
		<div class="info-box mb-3">
		<span class="info-box-icon bg-danger elevation-1"><i data-feather="clock"></i></span>

		<div class="info-box-content">
			<span class="info-box-text">Date</span>
			<span class="info-box-number"><?php echo h($planing['Planing']['date']); ?></span>
		</div>
		<!-- /.info-box-content -->
		</div>
		<!-- /.info-box -->
	</div>
</div>
<script src="https://unpkg.com/feather-icons"></script>
<script>
    feather.replace()
</script>