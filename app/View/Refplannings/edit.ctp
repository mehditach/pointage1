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
            <div class="card-header"><strong>Editer un horaire </strong>
            </div>

            <div class="card-body">

                    <?php echo $this->Form->create('Refplanning');?>
                    <div class='row form-group'>
                    		 <?php echo $this->Form->input('id',array('label' => false,'class'=>'form-control','label'=>'id','div' => array('class' => 'col-md-6 m-b-25'))); ?>
                             <?php
		echo $this->Form->input('code',array('class'=>'form-control','label'=>'code','div' => array('class' => 'col-md-6 m-b-25')));
		echo $this->Form->input('start_hour',array('class'=>'form-control','label'=>'Heure d\'entrée','div' => array('class' => 'col-md-6 m-b-25')));
		echo $this->Form->input('debut_entree',array('class'=>'form-control','label'=>'Debut d\'entrée','div' => array('class' => 'col-md-6 m-b-25')));
		echo $this->Form->input('fin_entree',array('class'=>'form-control','label'=>'Fin d\'entrée','div' => array('class' => 'col-md-6 m-b-25')));
		echo $this->Form->input('endhour',array('class'=>'form-control','label'=>'Heure de sortie','div' => array('class' => 'col-md-6 m-b-25')));
		echo $this->Form->input('debut_sorti',array('class'=>'form-control','label'=>'Debut de sortie','div' => array('class' => 'col-md-6 m-b-25')));
		echo $this->Form->input('fin_sorti',array('class'=>'form-control','label'=>'Fin de sortie','div' => array('class' => 'col-md-6 m-b-25')));
		echo $this->Form->input('marge_retard',array('class'=>'form-control','label'=>'Marge de retard tolérable (min)','div' => array('class' => 'col-md-6 m-b-25')));
		
		echo $this->Form->input('totalhour',array('class'=>'form-control','label'=>'Heure travaillées','div' => array('class' => 'col-md-6 m-b-25')));
		echo $this->Form->input('break',array('class'=>'form-control','label'=>'Repos (min)','div' => array('class' => 'col-md-6 m-b-25')));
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
<script>
    $(document).ready(function(){
          $("#RefplanningStartHour").attr('type','time');
          $("#RefplanningEndhour").attr('type','time');
          $("#RefplanningDebutEntree").attr('type','time');
          $("#RefplanningFinEntree").attr('type','time');
          $("#RefplanningDebutSorti").attr('type','time');
          $("#RefplanningFinSorti").attr('type','time');
    });
</script>