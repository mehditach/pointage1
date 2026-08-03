<div class="row">
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text">Bus</h3>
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
                        <h5 class="modal-title">Ajouter Bus</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <?php echo $this->Form->create('Bus', array('url' => array('action' => 'add'))); ?>
                        <div class="row form-group">
                            <?php
                                echo $this->Form->input('nom', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Nom', 'required' => true, 'div' => array('class' => 'col-md-3 m-b-25')));
                                echo $this->Form->input('matricule', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Matricule', 'div' => array('class' => 'col-md-3 m-b-25')));
                                echo $this->Form->input('nom_chauffeur', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Chauffeur', 'div' => array('class' => 'col-md-3 m-b-25')));
                                echo $this->Form->input('nb_max', array('type' => 'number', 'label' => false, 'class' => 'form-control', 'placeholder' => 'Capacité max', 'required' => true, 'div' => array('class' => 'col-md-3 m-b-25')));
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
                        <th>Matricule</th>
                        <th>Chauffeur</th>
                        <th>Places</th>
                        <th>#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($buses as $bus): ?>
                        <tr>
                            <td><?php echo h($bus['Bus']['nom']); ?></td>
                            <td><?php echo h($bus['Bus']['matricule']); ?></td>
                            <td><?php echo h($bus['Bus']['nom_chauffeur']); ?></td>
                            <td><?php echo h($bus['Bus']['nb_users']) . ' / ' . h($bus['Bus']['nb_max']); ?></td>
                            <td>
                                <div class="table-data-feature">
                                    <?php echo $this->Html->link('', array('action' => 'edit', $bus['Bus']['id']), array('class' => 'item item-edit fas fa-pencil-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Éditer')); ?>
                                    <?php echo $this->Form->postLink('', array('action' => 'delete', $bus['Bus']['id']), array('class' => 'item item-remove far fa-trash-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Supprimer'), __('Etes-vous sur de vouloir supprimer ?')); ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
