<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card ">
            <div class="card-header"><strong><?php echo 'Edit Pointeus'; ?></strong>
            </div>

            <div class="card-body">

                    <?php echo $this->Form->create('Pointeus');?>
                    <div class='row form-group'>
                    	<?php echo $this->Form->input('id',array('label' => false,'class'=>'form-control','placeholder'=>'id','div' => array('class' => 'col-md-6 m-b-25')));
						echo $this->Form->input('name',array('label'=>false,'class'=>'form-control','placeholder'=>'Nom','div' => array('class' => 'col-md-6 m-b-25')));
						echo $this->Form->input('ip',array('label'=>false,'class'=>'form-control','placeholder'=>'Adresse ip','div' => array('class' => 'col-md-6 m-b-25')));
						$type=array("0"=>"Sortie","1"=>"Entrer","-1"=>"Dynamique");
						echo $this->Form->input('type',array("options"=>$type,'label'=>false,'class'=>'form-control','placeholder'=>'type','div' => array('class' => 'col-md-6 m-b-25')));
						?>
                </div>                                  

            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(array('label' => 'Envoyer')); ?>
 

            </div>
        </div>

    </div>
    <div class="col"></div>
</div>
