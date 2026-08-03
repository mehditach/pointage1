<div class="row">
<div class="col-md-2"></div>
<div class="col-md-8">
<div class="card card-info">
	<div class="card-header">
        <h3 class="card-title"><?php echo __('Edit Tablehoraire'); ?></h3>
    </div>
	
        
            
                <div class="card-body">
				<?php echo $this->Form->create('Tablehoraire'); ?>
	<?php
		echo $this->Form->input('id',array('class'=>'form-control'));
		echo $this->Form->input('name',array('class'=>'form-control'));
		echo $this->Form->input('1',array('class'=>'form-control'));
		echo $this->Form->input('2',array('class'=>'form-control'));
		echo $this->Form->input('3',array('class'=>'form-control'));
		echo $this->Form->input('4',array('class'=>'form-control'));
		echo $this->Form->input('5',array('class'=>'form-control'));
		echo $this->Form->input('6',array('class'=>'form-control'));
		echo $this->Form->input('7',array('class'=>'form-control'));
	?>
	
</div>
<div class="box-footer">
<?php echo $this->Form->end(array('label' => 'Envoyer','class'=>'btn btn-outline-info','div' => array('class' => 'well text-center'))); ?>

</div>
</div>
</div>
</div>




