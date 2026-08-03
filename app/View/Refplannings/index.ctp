<div class="row">
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text">La liste des horaires</h3>
                <ol class="breadcrumb page_bradcam mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">La liste des horaires</a></li>
                </ol>
            </div>
            <div class="page_title_right">
                <div class="dropdown common_bootstrap_button ">
                    <span class="dropdown-toggle" data-toggle="modal" data-target="#popup_add" aria-expanded="false">
                        Ajouter
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12 m-t-25">
        <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle"><?php echo 'Add  code planning'; ?></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <?php echo $this->Form->create('Refplanning', array('url' => array('action' => 'add'))); ?>

                        <div class='row form-group'>
                            <?php
                            echo $this->Form->input('start_hour', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Heure d\'entrée', 'div' => array('class' => 'col-md-3 m-b-25')));
                            echo $this->Form->input('debut_entree', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Debut d\'entrée', 'div' => array('class' => 'col-md-3 m-b-25')));
                            echo $this->Form->input('fin_entree', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Fin d\'entrée', 'div' => array('class' => 'col-md-3 m-b-25')));
                            echo $this->Form->input('endhour', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Date de sortie', 'div' => array('class' => 'col-md-3 m-b-25')));
                            echo $this->Form->input('debut_sorti', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Debut de sortie', 'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('fin_sorti', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Fin de sortie', 'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('marge_retard', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Marge de retard tolérable (min)', 'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('code', array('label' => false, 'class' => 'form-control', 'placeholder' => 'code', 'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('totalhour', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Heure travaillées', 'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('break', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Repos (min)', 'div' => array('class' => 'col-md-4 m-b-25')));
                            ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
                        <?php echo $this->Form->end(array('label' => 'Ajouter', 'class' => 'color_button color_button2')); ?>

                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive table--no-card ">
            <table class="table table-borderless table-striped table-earning" id="example">
                <thead class="thead-dark">
                    <tr>
                        <th>Code</th>
                        <th>Heure d'entrée</th>
                        <th>Heure de sortie</th>
                        <th>Marge de retard tolérable (Min)</th>
                        <th>Heure travaillées</th>
                        <th>Ropos (Min)</th>
                        <th>#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($refplannings as $refplanning) : ?>
                        <tr>
                            <td><?php echo h($refplanning['Refplanning']['code']); ?>&nbsp;</td>
                            <td><?php echo h($refplanning['Refplanning']['start_hour']); ?>&nbsp;</td>
                            <td><?php echo h($refplanning['Refplanning']['endhour']); ?>&nbsp;</td>
                            <td><?php echo h($refplanning['Refplanning']['marge_retard']); ?>&nbsp;</td>
                            <td><?php echo h($refplanning['Refplanning']['totalhour']); ?>&nbsp;</td>
                            <td><?php echo h($refplanning['Refplanning']['break']); ?>&nbsp;</td>
                            <td>
                                <div class="table-data-feature">
                                    <?php echo $this->Html->link('', array('action' => 'edit', $refplanning['Refplanning']['id']), array('class' => 'item item-edit fas fa-pencil-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Éditer')); ?>
                                    <?php echo $this->Form->postLink('', array('action' => 'delete', $refplanning['Refplanning']['id']), array('class' => 'item item-remove far fa-trash-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Supprimer'), __('Etes-vous sur de vouloir supprimer ?')); ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $("#RefplanningStartHour").attr('type', 'time');
        $("#RefplanningEndhour").attr('type', 'time');
    });
</script>