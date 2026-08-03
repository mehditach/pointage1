<div class="row">
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text">Chantiers</h3>
            </div>
            <div class="page_title_right">
                <div class="dropdown common_bootstrap_button">
                    <span class="dropdown-toggle" data-toggle="modal" data-target="#popup_add">Ajouter</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12 m-t-25">
        <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter Chantier</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <?php echo $this->Form->create('Chantier', array('url' => array('action' => 'add'))); ?>
                        <div class="row form-group">
                            <?php
                                echo $this->Form->input('nom', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Nom', 'div' => array('class' => 'col-md-4 m-b-25')));
                                echo $this->Form->input('code', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Code', 'div' => array('class' => 'col-md-4 m-b-25')));
                                echo $this->Form->input('societe_id', array('label' => false, 'class' => 'form-control', 'empty' => '-- Société --', 'options' => $societes, 'required' => true ,'div' => array('class' => 'col-md-4 m-b-25')));
                            ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="color_button" data-dismiss="modal">Fermer</button>
                        <?php echo $this->Form->end(array('label' => 'Ajouter', 'class' => 'color_button color_button2')); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive table--no-card">
            <table class="table table-borderless table-striped table-earning" id="example">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Code</th>
                        <th>Société</th>
                        <th>#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($chantiers as $chantier): ?>
                        <tr>
                            <td><?php echo h($chantier['Chantier']['nom']); ?></td>
                            <td><?php echo h($chantier['Chantier']['code']); ?></td>
                            <td><?php echo h($chantier['Societe']['nom']); ?></td>
                            <td>
                                <div class="table-data-feature">
                                    <?php echo $this->Html->link('', array('action' => 'edit', $chantier['Chantier']['id']), array('class' => 'item item-edit fas fa-pencil-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Éditer')); ?>
                                    <?php echo $this->Form->postLink('', array('action' => 'delete', $chantier['Chantier']['id']), array('class' => 'item item-remove far fa-trash-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Supprimer'), __('Etes-vous sur de vouloir supprimer ?')); ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>