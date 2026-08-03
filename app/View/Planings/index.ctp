
<?php
echo $this->Html->css('date-picker');
echo $this->Html->css('styleview');
?>
<style type="text/css">
    .color_button {
        padding: 5px 20px;
        margin: 0px 5px 6px 5px
    }
    .item-view {
        padding: 8px;
    }
    @media only screen and (max-width: 700px) {
        .datepicker-here {
            width: 287px;
        }
    }
    .page_title_right{
        width: 70%;
        justify-content: space-between;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text" ><?php echo "Planifications"; ?></h3>
                <ol class="breadcrumb page_bradcam mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);"> Planifications</a></li>
                    <li class="breadcrumb-item active">Tous</li>
                </ol>
            </div>
            <div class="page_title_right">
                        <form action="#" method="get" class="row" style="background: white;border-radius:15px;padding: 12px 31px;">
                                <div class="graph">
                                    <div class=" common_date_picker">
                                        sélectionner une date :
                                        <input class="datepicker-here  digits" style="border: 1px solid #b3b6b8;" name="date" type="text" data-range="true" data-multiple-dates-separator="/" placeholder="Date" data-language="fr" autocomplete="off">
                                    </div>
                                </div>
                                <button class='item item-view'  style="border-bottom-left-radius: 0;border-top-left-radius: 0;"><i class="ti-search"></i></button>
                        </form>
                    <button class="color_button color_button2" data-toggle="modal" data-target="#popup_add" aria-expanded="false">
                        Ajouter
                    </button>
                    <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLongTitle"><?php echo 'Insert planing'; ?></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <?php echo $this->Form->create('Planing', array('type' => 'file', 'url' => array('action' => 'add'))); ?>

                                    <div class='row form-group'>
                                        <?php echo $this->Form->file('file', array('label' => false, 'class' => 'form-control', 'required', 'placeholder' => 'user_id', 'div' => array('class' => 'col-md-6 m-b-25'))); ?>
                                        <div class="col-md-6 m-b-25">
                                            <a href="<?php echo $this->Html->url("/files/planingexemple.xlsx"); ?>" class="btn btn-primary">Download example</a>
                                        </div>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="color_button color_button" data-dismiss="modal">Close</button>
                                    <?php echo $this->Form->end(array('label' => 'Ajouter', 'class' => 'color_button color_button2')); ?>

                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>

<div class="row">     
    <div class="col-12">
    </div>  
    <div class="col-lg-12 m-t-25">
        <div class="table-responsive table--no-card ">
            <table class="table table-borderless table-striped table-earning" id="planning">
                <thead class="thead-dark">
                    <tr>
                        <th>Employée</th>
                        <th>Type</th>
                        <th>Heure debut</th>
                        <th>Heure fin</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php  foreach ($planings as $planing): ?>
                        <tr>
                            <td><?php echo $this->Html->link($planing['User']['name'], array('controller' => 'users', 'action' => 'view', $planing['User']['id'])); ?></td>
                            <td><?php echo h($planing['Planing']['type']); ?>&nbsp;</td>
                            <td><?php echo h($planing['Planing']['heure_debut1']); ?>&nbsp;</td>
                            <td><?php echo h($planing['Planing']['heure_fin1']); ?>&nbsp;</td>
                            <td><?php echo h($planing['Planing']['date']); ?>&nbsp;</td>
                            <td><div  class="table-data-feature">
                                    <?php echo $this->Html->link('', array('action' => 'edit', $planing['Planing']['id']), array('class' => 'item item-edit fas fa-pencil-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Éditer')); ?>
                                    <?php echo $this->Form->postLink('', array('action' => 'delete', $planing['Planing']['id']), array('class' => 'item item-remove far fa-trash-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Supprimer'), __('Etes-vous sur de vouloir supprimer ?')); ?>
                                </div></td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
    $('#planning').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ]
    } );
} );
</script>