<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card ">
            <div class="card-header"><strong><?php echo 'Edit Parm'; ?></strong>
            </div>

            <div class="card-body">

                    <?php echo $this->Form->create('Parm');?>
                    <div class='row form-group'>
                    		 <?php echo $this->Form->input('id',array('label' => false,'class'=>'form-control','placeholder'=>'id','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('in_avant',array('label' => false,'class'=>'form-control','placeholder'=>'In before','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('in_apres',array('label' => false,'class'=>'form-control','placeholder'=>'In after','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('out_avant',array('label' => false,'class'=>'form-control','placeholder'=>'Out before','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('out_apres',array('label' => false,'class'=>'form-control','placeholder'=>'Out after','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('in_retard',array('label' => false,'class'=>'form-control','placeholder'=>'In retard','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('absent',array('label' => false,'class'=>'form-control','placeholder'=>'Absent','div' => array('class' => 'col-md-6 m-b-25'))); ?>
                </div>                                  

            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(array('label' => 'Envoyer')); ?>
 

            </div>
        </div>

    </div>
    <div class="col"></div>
</div>
