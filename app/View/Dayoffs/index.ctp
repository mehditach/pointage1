<?php
    echo $this->Html->css('date-picker');
?>
<style type="text/css">
    .form-check-label{
        top: 0;
    }
</style>

<div class="row">       
    <div class="col"></div>
    <div class="col-lg-11 m-t-25">
        <h2 class="title-1 " style="display: inline-block;">Jours fériés</h2>
            <div class="center" style="width: 540px;display: inline-block;">
                <form action="<?php echo $this->Html->url(array('controller' => 'dayoffs', 'action' => 'index')); ?>" method="post" style="display: flex; align-content: center; justify-content: center; align-items: center;">
                    <div class="form-group mb-lg-0" style="width: 70%; margin-right: 13px;">
                        <select class="custom-select" id="select_month" style="    height: 46px;" name="date">
                            <option selected="" value="0">-- Choisissez la date --</option>
                            <?php 
                            $current_year = date("Y"); 
                            $previous_year = $current_year - 1; 
                            $next_year = $current_year + 1; ?>
                            <option value="<?php echo $previous_year; ?>"><?php echo $previous_year; ?></option>
                            <option value="<?php echo $current_year; ?>"><?php echo $current_year; ?></option>
                            <option value="<?php echo $next_year; ?>"><?php echo $next_year; ?></option>
                        </select>
                    </div>
                    <button type="submit" class="btn_1 mt-1 mb-1 ">Rechercher</button>
                </form>
            </div>
            <div class="float-right">
                <button class="color_button color_button2" data-toggle="modal" data-target="#popup_add">
                    <i class="fas fa-plus"></i> Ajouter
                </button>
                

                <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle">Ajouter un jour férié</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <?php echo $this->Form->create('Dayoff',array('url'=>array('action'=>'add'))); ?>

                                <div class='row form-group'>
                                        <?php
        echo $this->Form->input('nom',array('label'=>false,'class'=>'form-control','placeholder'=>'nom','div' => array('class' => 'col-md-6 m-b-25')));
    ?>
    <div class="col-md-6 m-b-25">
        <input class="datepicker-here  digits" style="width: 100%;border: 1px solid #d4d8dd;padding: 8px;border-radius: 6px;" value="2022-05-01 2022-05-01" name="data[Dayoff][date]" type="text" data-range="true" data-multiple-dates-separator=" " placeholder="Date" data-language="fr" autocomplete="off">
        </div>      <div class="col-md-6">
                        <div class="form-check">
                            <input type="hidden" name="data[Dayoff][repeater]" value="0" id="repeater_input">
                            <input class="form-check-input" type="checkbox" id="repeater">
                            <label class="form-check-label" for="repeater">
                            Répéter chaque année
                            </label>
                        </div>
                    </div>
                        
                        </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                <?php echo $this->Form->end(array('label' => 'Ajouter','class'=>'btn btn-success')); ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <div class="table-responsive table--no-card " style="margin-top: 25px;" >
            <table class="table table-borderless table-striped table-earning" id="example">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom</th>
                        <th>dates</th>
                        <th>#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($groups as $group): ?>
    <tr>
        <td><?php echo h($group['Dayoff']['nom']); ?>&nbsp;</td>
        <td><?php 
                foreach ($dayoffs as $dayoff){
                    if($group['Dayoff']['group']==$dayoff['Dayoff']['group'])
                        echo "<span class='badge_active2'>".$dayoff['Dayoff']['date']."</span>&nbsp"; 
                }
        ?>&nbsp;</td>
        <td><div  class="table-data-feature">
            
            <?php echo $this->Form->postLink('', array('action' => 'delete', $group['Dayoff']['group']),array('class'=>'item item-remove far fa-trash-alt','data-toggle'=>'tooltip','data-placement'=>'top','title'=>'Supprimer'), __('Etes-vous sur de vouloir supprimer ?'));?>
        </div></td>
    </tr>
<?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
    <div class="col"></div>
</div>

<script type="text/javascript">
    $('#repeater').change(function()
      {
        if ($(this).is(':checked')) {
        $("#repeater_input").val(1);
           
        }else{
          $("#repeater_input").val(0);  
        }
      });
</script>

<script type="text/javascript">
    $(document).ready( function () {
    $('#example').DataTable({
        dom: 'Bfrtip',
                "paging": false,
                buttons: [
                    'excel'
                ],
    });
} );
</script>