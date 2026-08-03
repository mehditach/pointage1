<!-- Include required CSS -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />

<!-- Include required JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.js"></script>

<style type="text/css">
    .file {
        display: none;
    }

    .file-name {
        overflow: hidden;
        line-height: 30px;
        padding: 5px;
        box-sizing: border-box;
        font-size: 15px;
        vertical-align: middle;
        width: 300px;
        border: 2px solid #dbdbdb;
        border-radius: 0;
        height: calc(2em + 0.75rem + 2px);
    }

    .btn-file {
        background: #4493c7;
        border: none;
        border-radius: 0;
        width: 241px;
        box-sizing: border-box;
        padding: 2px 10px;
        transition: all 0.6s;
        color: #fff;
        font-size: 15px;
        vertical-align: middle;
        text-transform: uppercase;
        margin-left: 1rem;
    }

    .btn-file:hover {
        background: #2a64ad;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 30px 0;
        padding: 20px 0;
    }

    .pagination ul {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        list-style: none;
        padding: 0;
        margin: 0 auto;
    }

    .pagination li {
        display: inline-block;
        margin: 0;
    }

    .pagination a,
    .pagination span {
        display: inline-block;
        padding: 8px 12px;
        min-width: 40px;
        text-align: center;
        border: 1px solid #ddd;
        text-decoration: none;
        color: #333;
        background-color: #fff;
        border-radius: 4px;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .pagination a:hover {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
    }

    .pagination .active span {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
        font-weight: bold;
    }

    .pagination .disabled span {
        color: #999;
        cursor: not-allowed;
        background-color: #f5f5f5;
        border-color: #ddd;
    }

    .pagination .ellipsis {
        padding: 8px 12px;
        border: none;
        color: #666;
    }

    .filter-panel {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }
</style>

<div class="row align-items-center mb-3" style="background-color: #fbfcff;">

    <!-- TITLE -->
    <div class="col-md-6">
        <h3 class="f_s_25 f_w_700 dark_text">Employés</h3>
    </div>

    <!-- SEARCH + BUTTONS -->
    <div class="col-md-6 d-flex justify-content-end align-items-center flex-wrap" style="gap: 8px;">

        <!-- SEARCH FORM -->
        <?php echo $this->Form->create('User', ['url' => ['action' => 'index'], 'type' => 'post']); ?>
        <div class="input-group" style="width: 260px;">
            <input type="text" name="data[User][search]" class="form-control"
                placeholder="Nom, Matricule, CIN..."
                value="<?php echo !empty($searchTerm) ? h($searchTerm) : ''; ?>">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">Filtrer</button>
                <?php if (!empty($searchTerm)): ?>
                    <button type="submit" name="data[User][reset]" value="1" class="btn btn-secondary">✕</button>
                <?php endif; ?>
            </div>
        </div>
        <?php echo $this->Form->end(); ?>

        <!-- FILTER TOGGLE -->
        <button class="btn btn-outline-secondary" type="button" data-toggle="collapse" data-target="#filterPanel">
            <i class="ti-filter"></i> Filtres
        </button>

        <!-- IMPORT BUTTON -->
        <div class="btn btn-success" data-toggle="modal" data-target="#popup_add">
            Ajouter / Mettre à jour
        </div>

        <?php echo $this->Html->link('Ajouter personne', ['controller' => 'users', 'action' => 'add'], ['class' => 'btn btn-primary']); ?>

        <!-- DOWNLOAD ALL CARTE BUS (current page) -->
        <?php echo $this->Form->create('User', ['url' => ['controller' => 'users', 'action' => 'download_carte_bus_bulk']]); ?>
        <?php echo $this->Form->hidden('ids', ['value' => implode(',', Hash::extract($users, '{n}.User.id'))]); ?>
        <?php echo $this->Form->button('Télécharger toutes les cartes bus (cette page)', ['class' => 'btn btn-info', 'type' => 'submit']); ?>
        <?php echo $this->Form->end(); ?>

        <!-- IMPORT MODAL -->
        <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter Liste d'utilisateurs</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row form-group" style="justify-content: center;">
                            <div class="alert alert-danger col-12" role="alert">
                                <h4 class="alert-heading">Attention !</h4>
                                <p>Ce formulaire excel doit être respecté sinon l'importation ne réussira pas.</p>
                            </div>
                            <?php echo $this->Form->create('User', ['url' => ['action' => 'get_user_from_excel'], 'type' => 'file']); ?>
                            <input type="file" name="data[User][file]" id="file" class="file">
                            <div class="d-flex">
                                <input type="text" name="file-name" id="file-name" class="file-name" readonly>
                                <input type="button" class="btn-file" value="Choisissez un fichier">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="color_button" data-dismiss="modal">Fermer</button>
                        <?php echo $this->Form->end(['label' => 'Envoyer', 'class' => 'color_button color_button2']); ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- FILTER PANEL -->
<div class="row">
    <div class="col-md-12 collapse" id="filterPanel">
        <div class="filter-panel">
            <?php echo $this->Form->create('User', ['url' => ['action' => 'index'], 'type' => 'post']); ?>
            <div class="form-row">
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Société</label>
                    <?php echo $this->Form->select('societe_id', $societes, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Chantier</label>
                    <?php echo $this->Form->select('chantier_id', $chantiers, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Section</label>
                    <?php echo $this->Form->select('section_id', $sections, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Service</label>
                    <?php echo $this->Form->select('departement_id', $departements, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Fonction</label>
                    <?php echo $this->Form->select('poste_id', $postes, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Type contrat</label>
                    <?php echo $this->Form->select('type_contrat', $type_contrat, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Resp 1</label>
                    <?php echo $this->Form->select('resp1', $resp1, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Resp 2</label>
                    <?php echo $this->Form->select('resp2', $resp2, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Base vie</label>
                    <?php echo $this->Form->select('base_vie', $base_vie, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Transport</label>
                    <?php echo $this->Form->select('transport', $transport, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Loyer</label>
                    <?php echo $this->Form->select('loyer', $loyer, ['class' => 'form-control form-control-sm', 'empty' => false]); ?>
                </div>
                <div class="col-md-2 mb-2 d-flex align-items-end" style="gap: 5px;">
                    <button type="submit" class="btn btn-primary btn-sm">Appliquer</button>
                    <?php echo $this->Form->create('User', ['url' => ['action' => 'index'], 'type' => 'post']); ?>
                    <button type="submit" name="data[User][reset]" value="1" class="btn btn-secondary btn-sm">Reset</button>
                    <?php echo $this->Form->end(); ?>
                </div>
            </div>
            <?php echo $this->Form->end(); ?>
        </div>
    </div>
</div>

<!-- MAIN TABLE -->
<div class="row">
    <div class="col-lg-12">
        <div class="table-responsive table--no-card">
            <table class="table table-bordered text-center table-striped" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Matricule pointeuse</th>
                        <th>Matricule PAIE</th>
                        <th>Société</th>
                        <th>Chantier</th>
                        <th>Section</th>
                        <th>Service</th>
                        <th>Fonction</th>
                        <th>Type de contrat</th>
                        <th>Date début contrat</th>
                        <th>Catégorie</th>
                        <th>Badge</th>
                        <th>Carte bus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <?= $this->Html->link(
                                    html_entity_decode($user['User']['nom']),
                                    ['controller' => 'users', 'action' => 'view', $user['User']['id']],
                                    ['escape' => false]
                                ); ?>
                            </td>
                            <td>
                                <?= html_entity_decode($user['User']['prenom']); ?>
                            </td>
                            <td><?php echo h($user['User']['mat']); ?></td>
                            <td><?php echo h($user['User']['mat_client']); ?></td>
                            <td><?php echo !empty($user['Societe']['nom'])          ? h($user['Societe']['nom'])          : '-'; ?></td>
                            <td><?php echo !empty($user['Chantier']['nom'])         ? h($user['Chantier']['nom'])         : '-'; ?></td>
                            <td><?php echo !empty($user['Section']['name'])         ? h($user['Section']['name'])         : '-'; ?></td>
                            <td><?php echo !empty($user['Departement']['name'])     ? h($user['Departement']['name'])     : '-'; ?></td>
                            <td><?php echo !empty($user['Poste']['poste'])          ? h($user['Poste']['poste'])          : '-'; ?></td>
                            <td><?php echo !empty($user['User']['type_contrat'])    ? h($user['User']['type_contrat'])    : '-'; ?></td>
                            <td><?php echo !empty($user['User']['date_emboche'])    ? date("d/m/Y", strtotime($user['User']['date_emboche'])) : '-'; ?></td>
                            <td><?php echo !empty($user['Categorie']['categorite']) ? h($user['Categorie']['categorite']) : '-'; ?></td>
                            <td>
                                <a href="#badgeModal<?= $user['User']['id']; ?>" data-toggle="modal">
                                    <i class="ti-download"></i>
                                </a>
                            </td>
                            <td>
                                <a href="<?= $this->Html->url(['controller' => 'users', 'action' => 'download_carte_bus', $user['User']['id']]) ?>" title="Télécharger la carte bus">
                                    <i class="ti-download"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Badge Modal -->
                        <div class="modal fade" id="badgeModal<?= $user['User']['id']; ?>" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-md modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Télécharger un badge</h5>
                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <?php
                                        echo $this->Form->create('User', ['url' => ['controller' => 'users', 'action' => 'download_badge']]);
                                        echo $this->Form->hidden('user_id', ['value' => $user['User']['id']]);
                                        echo $this->Form->input('badge_type', [
                                            'label'   => 'Type de badge',
                                            'type'    => 'select',
                                            'options' => [
                                                'anep'                  => 'ANEP',
                                                'geocoding'             => 'GEOCODING',
                                                'sgtm_sans_matricule'   => 'SGTM sans matricule',
                                                'sgtm_avec_matricule'   => 'SGTM avec matricule',
                                                'sgtmv1_sans_matricule' => 'SGTM v1 sans matricule',
                                                'sgtmv1_avec_matricule' => 'SGTM v1 avec matricule',
                                                'lpee'                  => 'LPEE',
                                                'maffeis'               => 'MAFFEIS ENGINEERING',
                                                'me_engineers'          => 'ME ENGINEERS',
                                                'oualalou'              => 'OUALALOU + CHOI',
                                                'populous'              => 'POPULOUS',
                                                'rlb'                   => 'RLB',
                                                'socotec'               => 'SOCOTEC',
                                                'sonarges'              => 'SONARGES',
                                                'tgcc_sans_matricule'   => 'TGCC sans matricule',
                                                'tgcc_avec_matricule'   => 'TGCC avec matricule',
                                            ],
                                            'empty' => '-- Choisir --',
                                            'class' => 'form-control'
                                        ]);
                                        ?>
                                        <div class="mt-3">
                                            <?php echo $this->Form->button('Télécharger', ['class' => 'btn btn-success w-100', 'type' => 'submit']); ?>
                                        </div>
                                        <?php echo $this->Form->end(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- PAGINATION -->
            <div class="pagination">
                <ul>
                    <?php
                    $this->Paginator->options(['url' => ['controller' => 'users', 'action' => 'index']]);
                    echo $this->Paginator->prev('« Précédent', ['tag' => 'li'], null, ['tag' => 'li', 'class' => 'disabled', 'disabledTag' => 'span']);
                    echo $this->Paginator->numbers(['separator' => '', 'currentTag' => 'span', 'currentClass' => 'active', 'tag' => 'li', 'first' => 2, 'last' => 2, 'modulus' => 3, 'ellipsis' => '<li class="ellipsis">...</li>']);
                    echo $this->Paginator->next('Suivant »', ['tag' => 'li'], null, ['tag' => 'li', 'class' => 'disabled', 'disabledTag' => 'span']);
                    ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('.btn-file').on('click', function() {
            $('.file').trigger('click');
        });
        $('.file').on('change', function() {
            $('#file-name').val($(this)[0].files[0].name);
        });
    });
</script>