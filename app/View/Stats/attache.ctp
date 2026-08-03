<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<style type="text/css">
    .page_title_box {
    padding-bottom: 2px;
    margin-top: 25px;
}
</style>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="height: 250px;">
                    <?php echo $this->Form->create('Remarque',array("url"=>array("controller"=>"remarques","action"=>"add")));?>
                        <div class='row form-group'>
                            <?php
                            echo $this->Form->input('user_id', array('label' => "Employé", 'class' => 'form-control js-example-basic-single','style'=>'width:100%;','div' => array('class' => 'col-md-12     mb-25')));
                            echo $this->Form->input('com',array('label' => "Remarque",'class'=>'form-control','div' => array('class' => 'col-md-12 mb-25')));
                            
                            ?>
                        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
        <?php echo $this->Form->end(array('label' => 'Envoyer','class'=>'color_button color_button3')); ?>
      </div>
    </div>
  </div>
</div>

<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card ">
            <div class="card-header"><strong>Demande RH</strong>
            </div>

            <div class="card-body">

                <?php echo $this->Form->create('Planing'); ?>
                <div class='row form-group'>
                    <?php 
					$type=array("R" => "Jour repos","C" => "Congé","MA" => "Maladie","AT" => "Accident de travail","A" => "Absent","MP" => "Mise à pied");
					echo $this->Form->input('type', array("options" => $type, 'label' => "Type", 'class' => 'form-control ',  'div' => array('class' => 'col-md-6 m-b-25')));

					echo $this->Form->input('user_id', array('label' => "Employé", 'class' => 'form-control js-example-basic-single',  'div' => array('class' => 'col-md-6 m-b-25')));
                    ?>
                    <div class="col-md-6 m-b-25">
                        <label for="PlaningDateFin">Date sortie</label>
                        <input name="data[Planing][date_debut]" class="form-control" type="date" id="PlaningDateDebut">
                    </div>
                    <div class="col-md-6 m-b-25">
                        <label for="PlaningDateFin">Date d'entrée</label>
                        <input name="data[Planing][date_fin]" class="form-control" type="date" id="PlaningDateFin">
                    </div>
					
                </div>                                  

            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(array('label' => 'Envoyer', 'class' => 'btn btn-success')); ?>
            </div>
        </div>

</div>
<div class="col"></div>
</div>
<div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div></div>
            <div class="page_title_right">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                      Ajouter une remarque
                    </button>
            </div>
        </div>
    </div>


<?php
$remarques=$this->requestAction("/remarques/getall/");
if (isset($remarques)): ?>
    <div class="table-responsive table--no-card " style="margin: 20px 0px;">
        <table class="table table-borderless table-striped table-earning" id="exemple">
            <thead class="thead-dark">
                <tr>
                    <th>Employé</th>
                    <th>Responsable</th>
                    <th>Remarque</th>
                    <th>Date</th>
                    <th>#</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($remarques as $remarque): ?>
                        <tr>
                            <td><?php echo $remarque["User"]['name']; ?>&nbsp;</td>
                            <td><?php echo $remarque["Remarque"]['responsable']; ?>&nbsp;</td>
                            <td><?php echo $remarque["Remarque"]['com']; ?>&nbsp;</td>
                            <td><?php echo $remarque["Remarque"]['created']; ?>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr> 
                        <?php endforeach; ?>
            </tbody>
        </table>

    </div>
<?php endif; ?>


</div>
<script charset="utf-8">
$(document).ready(function() {
    $('.js-example-basic-single').select2();
});
</script>