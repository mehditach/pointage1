<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card ">
            <div class="card-header"><strong><?php echo 'Ajouter Infomations'; ?></strong>
            </div>

            <div class="card-body">

                <?php 
                echo $this->Form->create('Info',array('type'=>'file'));?>
                <div class='row form-group'>
                	<?php echo $this->Form->hidden('id',array('value'=>'2')); ?> 
                	<?php echo $this->Form->input('titre',array('label' => false,'class'=>'form-control','value'=>$info["Info"]["titre"],'placeholder'=>'titre de l\'application','div' => array('class' => 'col-md-6 m-b-25'))); ?>
                    <div class="form-group">
                                  <label for="file"  class="sr-only">File</label>
                                  <div class="input-group">
                                    <?php if(!empty($info["Info"]["image"])){ ?>
                                        <img id="blah0" src="<?php echo $this->webroot.'img/logo.png'; ?>" alt="Votre image" width="100"  />
                                    <? }else{ ?>
                                       <img id="blah0" src="<?php echo $this->webroot.'img/image.png'; ?>" alt="Votre image" width="100"  /> 
                                    <?php } ?>
                                    
                                    <span class="input-group-btn">
                                      <div class="btn btn-default  custom-file-uploader">
                                        <input type="file" name="data[Info][image]" onchange="document.getElementById('blah0').src = window.URL.createObjectURL(this.files[0])" />
                                        Image
                                      </div>
                                    </span>
                                  </div>
                                
                                </div>

                	<?php echo $this->Form->input('adresse',array('label' => false,'class'=>'form-control','value'=>$info["Info"]["adresse"],'placeholder'=>'adresse','div' => array('class' => 'col-md-6 m-b-25'))); ?> 
                	<?php echo $this->Form->input('tel',array('label' => false,'class'=>'form-control','value'=>$info["Info"]["tel"],'placeholder'=>'Télephone','div' => array('class' => 'col-md-6 m-b-25'))); ?> 
                	<?php echo $this->Form->input('rc',array('label' => false,'class'=>'form-control','value'=>$info["Info"]["rc"],'placeholder'=>'RC','div' => array('class' => 'col-md-6 m-b-25'))); ?> 
                	<?php echo $this->Form->input('ifiscal',array('label' => false,'class'=>'form-control','value'=>$info["Info"]["ifiscal"],'placeholder'=>'I.FISCAL','div' => array('class' => 'col-md-6 m-b-25'))); ?> 
                	<?php echo $this->Form->input('ice',array('label' => false,'class'=>'form-control','value'=>$info["Info"]["ice"],'placeholder'=>'ICE','div' => array('class' => 'col-md-6 m-b-25'))); ?> 
            	</div>                                  

            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(array('label' => 'Envoyer','class'=>'btn btn-success')); ?>
 

            </div>
        </div>

    </div>
    <div class="col"></div>
</div>
