<?php

/**
 * Commentaire FR : Liste des véhicules + recherche + pagination
 * Variables : $vehicules, $q
 */
?>

<style>
    table.dataTable thead th {
        border: 1px solid #7c7c7c;
        padding: 10px 5px !important;
    }

    table.dataTable td {
        padding: 8px 5px !important;
    }

    .search-wrapper {
        position: relative;
        max-width: 350px;
    }

    .search-wrapper input {
        width: 100%;
        padding: 10px 16px 10px 40px;
        border: 1px solid #d1d5db;
        border-radius: 5px;
        font-size: 14px;
    }

    .search-wrapper input:focus {
        outline: none;
        border-color: #08569a;
        box-shadow: 0 0 0 2px rgba(8, 86, 154, 0.1);
    }

    .search-wrapper::before {
        content: "🔍";
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.5;
    }

    .badge-status {
        padding: 4px 10px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: bold;
    }

    .badge-active {
        background-color: #28a745;
        color: white;
    }

    .badge-inactive {
        background-color: #6c757d;
        color: white;
    }

    .action-btns {
        display: flex;
        gap: 5px;
        justify-content: center;
    }

    .btn-sm-custom {
        padding: 5px 12px;
        font-size: 12px;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn-info-custom {
        background: #17a2b8;
        color: white;
    }

    .btn-info-custom:hover {
        background: #138496;
        color: white;
    }

    .btn-sm-custom:hover {
        color: white;
    }

    .btn-warning-custom {
        background: #0a85ddba;
        color: #ffffff;
    }

    .btn-warning-custom:hover {
        background: #0a85ddba;
                color: #ffffff;

    }

    .btn-danger-custom {
        background: #dc3545;
        color: white;
    }

    .btn-danger-custom:hover {
        background: #c82333;
    }

    .pagination-custom {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
        margin-top: 20px;
    }

    .pagination-custom a,
    .pagination-custom span {
        padding: 6px 12px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        text-decoration: none;
        color: #495057;
        background: white;
    }

    .pagination-custom a:hover {
        background: #e9ecef;
    }

    .pagination-custom .active {
        background: #08569a;
        color: white;
        border-color: #08569a;
    }

    .pagination-custom .disabled {
        color: #6c757d;
        pointer-events: none;
        opacity: 0.5;
    }

    .pagination-info {
        text-align: center;
        margin-top: 15px;
        color: #6c757d;
        font-size: 14px;
    }

    .modal-body label {
        display: block;
        position: static;
        margin-bottom: 5px;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text"><?php echo $title; ?></h3>
            </div>
            <div class="page_title_right">
                <a href="#" class="btn btn-success pad date_change" data-toggle="modal" data-target="#modalvehicule"> Ajouter véhicule </a>
            </div>
        </div>
    </div>


    <!-- Main Table -->
    <div class="col-lg-12 m-t-25">
        <div class="table-responsive table--no-card">
            <table class="table table-bordered text-center table-striped" id="exemple">
                <thead class="thead-dark">
                    <tr>

                        <th>Matricule</th>
                        <th>Nom complet</th>

                        <th>Statut</th>
                        <th class="hide-pdf" style="width:200px;">Actions</th>

                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($vehicules)): ?>
                        <?php foreach ($vehicules as $v): ?>
                            <tr>
                                <td><strong><?php echo h($v['Vehicule']['matricule']); ?></strong></td>

                                <td> <?= h($v['User']['name']); ?></td>

                                <td>
                                    <span class="badge-status <?php echo !empty($v['Vehicule']['active']) ? 'badge-active' : 'badge-inactive'; ?>">
                                        <?php echo !empty($v['Vehicule']['active']) ? 'Actif' : 'Inactif'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                  
 <a href="#" class="btn btn-warning-custom btn-sm" data-toggle="modal" data-target="#modalvehiculeEdit<?= $v['Vehicule']['id'] ?>"> 
                Modifier 
            </a>
                                        <?php
                                        echo $this->Form->postLink(
                                            'Supprimer',
                                            array('action' => 'delete', $v['Vehicule']['id']),
                                            array('class' => 'btn-sm-custom btn-danger-custom'),
                                            'Confirmer la suppression de ce véhicule ?'
                                        );
                                        ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="padding: 30px;">
                                <p style="color: #6c757d; margin: 0;">Aucun véhicule trouvé.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
        </div>
    </div>
</div>
<!-- Modals outside the table but still in the loop -->
<?php foreach ($vehicules as $v): ?>
    <div class="modal" id="modalvehiculeEdit<?= $v['Vehicule']['id'] ?>" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Modifier Véhicule</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <?php
                    echo $this->Form->create('Vehicule', array(
                        'url' => array('controller' => 'vehicules', 'action' => 'edit', $v['Vehicule']['id']),
                        'class' => 'form-horizontal'
                    ));
                    ?>
                    
                    <div class="form-group">
                        <label for="VisiteurNom">Matricule</label>
                        <?php
                        echo $this->Form->text('matricule', [
                            'class' => 'form-control placeholder-yellow',
                            'required' => true,
                            'placeholder' => 'Ex : 12345-A-6',
                            'value' => $v['Vehicule']['matricule']
                        ]);
                        ?>
                    </div>

                    <div class="form-group">
                        <label for="VisiteurCin">Marque</label>
                        <?php
                        echo $this->Form->text('marque', [
                            'class' => 'form-control placeholder-yellow',
                            'placeholder' => 'Ex : Dacia',
                            'value' => $v['Vehicule']['marque']
                        ]);
                        ?>
                    </div>

                    <div class="form-group">
                        <label for="VisiteurCin">Modèle</label>
                        <?php
                        echo $this->Form->text('modele', [
                            'class' => 'form-control placeholder-yellow',
                            'placeholder' => 'Ex : Logan',
                            'value' => $v['Vehicule']['modele']
                        ]);
                        ?>
                    </div>

                    <div class="form-group">
                        <label for="VisiteurCin">Couleur</label>
                        <?php
                        echo $this->Form->text('couleur', [
                            'class' => 'form-control placeholder-yellow',
                            'placeholder' => 'Ex : Blanc',
                            'value' => $v['Vehicule']['couleur']
                        ]);
                        ?>
                    </div>

                    <div class="form-group">
                        <label for="VisiteurCin">Type</label>
                        <?php
                        echo $this->Form->text('type', [
                            'class' => 'form-control placeholder-yellow',
                            'placeholder' => 'Ex : Voiture / Moto / Camion',
                            'value' => $v['Vehicule']['type']
                        ]);
                        ?>
                    </div>

                    <div class="form-group">
                        <label for="VisiteurUserId">Utilisateur (Optionnel)</label>
                        <?php
                        echo $this->Form->select('user_id', $userOptions, [
                            'class' => 'form-control user-global',
                            'empty' => '-- Choisir un utilisateur --',
                            'value' => $v['Vehicule']['user_id']
                        ]);
                        ?>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    </div>
                    <?= $this->Form->end(); ?>
                </div>

            </div>
        </div>
    </div>
<?php endforeach; ?>
<div class="modal" id="modalvehicule" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Ajouter Véhicule<h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
            </div>

            <div class="modal-body">
                <?php
                echo $this->Form->create('Vehicule', array(
                    'url' => array('controller' => 'vehicules', 'action' => 'add'),
                    'class' => 'form-horizontal'
                ));
                ?>
                <div class="form-group">
                    <label for="VisiteurNom">Matricule</label>
                    <?php
                    echo $this->Form->text('matricule', [
                        'class' => 'form-control placeholder-yellow',
                        'required' => true,
                        'placeholder' => 'Ex : 12345-A-6',
                    ]);
                    ?>
                </div>

                <div class="form-group">
                    <label for="VisiteurCin">Marque</label>
                    <?php
                    echo $this->Form->text('marque', [
                        'class' => 'form-control placeholder-yellow',
                        'placeholder' => 'Ex : Dacia',
                    ]);
                    ?>
                </div>

                <div class="form-group">
                    <label for="VisiteurCin">Modèle</label>
                    <?php
                    echo $this->Form->text('modele', [
                        'class' => 'form-control placeholder-yellow',
                        'placeholder' => 'Ex : Logan',
                    ]);
                    ?>
                </div>
                <div class="form-group">
                    <label for="VisiteurCin">Couleur</label>
                    <?php
                    echo $this->Form->text('couleur', [
                        'class' => 'form-control placeholder-yellow',
                        'placeholder' => 'Ex : Blanc',
                    ]);
                    ?>
                </div>
                <div class="form-group">
                    <label for="VisiteurCin">Type</label>
                    <?php
                    echo $this->Form->text('type', [
                        'class' => 'form-control placeholder-yellow',
                        'placeholder' => 'Ex : Voiture / Moto / Camion',
                    ]);
                    ?>
                </div>
                <div class="form-group">
                    <label for="VisiteurUserId">Utilisateur (Optionnel)</label>
                    <?php
                    echo $this->Form->select('user_id', $userOptions, [
                        'class' => 'form-control user-global',
                        'empty' => '-- Choisir un utilisateur --'
                    ]);
                    ?>
                </div>




                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                </div>
                <?= $this->Form->end(); ?>
            </div>



        </div>
    </div>
</div>

