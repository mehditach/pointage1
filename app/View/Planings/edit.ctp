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
            <div class="card-header"><strong><?php echo 'Edit Planing'; ?></strong>
            </div>

            <div class="card-body">

                    <?php echo $this->Form->create('Planing');?>
                    <div class='row form-group'>
                    		 <?php echo $this->Form->input('id',array('label' => false,'class'=>'form-control','placeholder'=>'id','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('user_id',array('label' => false,'class'=>'form-control','placeholder'=>'Employé','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('type',array('label' => false,'class'=>'form-control','placeholder'=>'type','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('heure_debut1',array('label' => false,'class'=>'form-control','placeholder'=>'Heure debut','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('heure_fin1',array('label' => false,'class'=>'form-control','placeholder'=>'Heure fin','div' => array('class' => 'col-md-6 m-b-25'))); ?>
		 <?php echo $this->Form->input('date',array('label' => false,'class'=>'form-control','placeholder'=>'Date','div' => array('class' => 'col-md-6 m-b-25','style'=>'display: flex;flex-direction: row;align-items: center;',))); ?>
                </div>                                  

            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(array('label' => 'Envoyer')); ?>
 

            </div>
        </div>

    </div>
    <div class="col"></div>
</div>
<script>
    $(document).ready(function(){
          $("#PlaningHeureDebut1").attr('type','time');
          $("#PlaningHeureFin1").attr('type','time');
    });
</script>
