<div class="row">
<div class="col-md-2"></div>
<div class="col-md-8">
<div class="card card-info">
	<div class="card-header">
        <h3 class="card-title"><?php echo __('Edit Mail'); ?></h3>
    </div>
	
        
            
                <div class="card-body">
				<?php echo $this->Form->create('Mail'); ?>
	<?php
		echo $this->Form->input('id',array('class'=>'form-control'));
		echo $this->Form->input('users',array('class'=>'form-control'));
		echo $this->Form->input('departements',array('class'=>'form-control'));
		echo $this->Form->input('name',array('class'=>'form-control'));
		echo $this->Form->input('mails',array('class'=>'form-control'));
		echo $this->Form->input('function',array('class'=>'form-control'));
		echo $this->Form->input('heure',array('class'=>'form-control'));
		echo $this->Form->input('jour',array('class'=>'form-control'));
		echo $this->Form->input('variables',array('class'=>'form-control'));
	?>
	
</div>
<div class="box-footer">
<?php echo $this->Form->end(array('label' => 'Envoyer','class'=>'btn btn-outline-info','div' => array('class' => 'well text-center'))); ?>

</div>
</div>
</div>
</div>




