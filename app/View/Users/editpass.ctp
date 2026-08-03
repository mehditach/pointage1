<style>
    .m-b-25
    {
        margin:10px 0
    }
</style>
<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card ">
            <div class="card-header"><strong>Changer mot de passe</strong>
            </div>

            <div class="card-body">
                    <?php echo $this->Form->create('User');?>
                    <div class='row form-group'>
                    	<?php echo $this->Form->input('password',array('label' => false,'class'=>'form-control','placeholder'=>'Changer mot de passe','div' => array('class' => 'col-md-6 m-b-25')));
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

