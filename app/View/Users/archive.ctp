<!-- Include required CSS -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />

<!-- Include required JS -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.js"></script>


<style type="text/css">
    @media only screen and (max-width: 700px) {
        .datepicker-here {
            width: 287px;
        }
    }

    table.dataTable thead th {
        border: 1px solid #7c7c7c;
    }

    .buttons-print {
        padding: 10px 18px !important;
        background: #08569a !important;
        color: white !important;
        border-radius: 5px !important;
        border: 0 solid !important;
    }

    .slash {
        display: none;
    }

    .total {
        width: 133px;
    }

    .ttjr {
        width: 159px;
    }

    .date-filter {
        display: flex;
        justify-content: center;
        width: 100%;
        border-bottom: 0px solid #dedede;
        margin: 10px 0px;
        padding: 0;
    }

    table.dataTable thead th {
        padding: 5px 0px !important;
    }

    table.dataTable td {
        padding: 5px 0px !important;
    }

    /* Double shift row styling */
    .double-shift-row {
        background: #fffbe6 !important;
        border-left: 4px solid #ffc107 !important;
    }

    .double-shift-badge {
        background-color: #ffc107;
        color: #000;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: bold;
        margin-left: 5px;
    }

    /* Ensure tfoot stays at bottom during sorting */
    #exemple tfoot {
        position: sticky;
        bottom: 0;
        z-index: 5;
    }

    #exemple tfoot tr {
        border-top: 2px solid #007bff !important;
    }

    #exemple tfoot td {
        font-weight: bold !important;
        border-bottom: 1px solid #dee2e6 !important;
    }
</style>

<div class="row" style=" background-color: #fbfcff; ">
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text">Employés</h3>
            </div>
            <div class="page_title_right">
                <button class="btn btn-warning mr-2" data-toggle="modal" data-target="#archiveModal">
                    <i class="fa fa-archive"></i> Archive
                </button>
                <button class="btn btn-success" data-toggle="modal" data-target="#desarchiveModal">
                    <i class="fa fa-undo"></i> Désarchiver
                </button>
            </div>
        </div>
    </div>



    <!-- Main Table -->
    <div class="col-lg-12 m-t-25">
        <div class="table-responsive table--no-card">
            <table class="table table-bordered text-center table-striped" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom et prénom</th>
                        <th>Matricule pointeuse</th>
                        <th>Matricule PAIE</th>
                        <!-- <th>Client</th> -->
                        <th>CIN ou Passeport</th>
                        <th>CNSS</th>
                        <th>Date de naissance</th>
                        <!-- <th>Poste occupé</th>
                        <th>Section</th>
                        <th>Niveau d’accès</th>
                        <th>Catégorie</th> -->
                        <!-- <th>Badge</th> -->
                        <!-- <th>#</th> -->

                    </tr>

                </thead>

                <tbody>
                    <?php foreach ($users as $user):  ?>
                        <tr>
                            <td>
                                <?php echo h($user['User']['name']); ?>
                            </td>

                            <td><?php echo h($user['User']['mat']); ?></td>
                            <td><?php echo h($user['User']['mat_client']); ?></td>
                            <!-- <td> <?php echo !empty($user['Departement']['name']) ? h($user['Departement']['name']) : ''; ?>
                            </td> -->

                            <td><?php echo h($user['User']['CIN']); ?></td>

                            <td><?php echo h($user['User']['CNSS']); ?></td>

                            <td>
                                <?php echo
                                date("d/m/Y", strtotime($user['User']['date_naissance'])); ?>
                            </td>
                            <!-- <td> <?php echo !empty($user['Poste']['poste']) ? h($user['Poste']['poste']) : ''; ?> -->
                            </td>
                            <!-- <td>
                                <?php echo !empty($user['Section']['section']) ? h($user['Section']['section']) : ''; ?>
                            </td>
                            <td>
                                <?php echo !empty($user['Level']['name']) ? h($user['Level']['name']) : ''; ?>
                            </td>

                            <td>
                                <?php echo !empty($user['Categorie']['categorite']) ? h($user['Categorie']['categorite']) : ''; ?>
                            </td> -->



                            <!-- <td>
                                <a href="#badgeModal<?= $user['User']['id']; ?>" data-toggle="modal">
                                    <i class="fa-regular fa-download"></i>
                                </a>
                            </td>
                            <td>
                                <div class="table-data-feature">
                                    <?php echo $this->Html->link('Activer', array('action' => 'archive', $user['User']['id'], 1)); ?>
                                </div>
                            </td> -->

                        </tr>
                        <!-- <div class="modal fade" id="badgeModal<?= $user['User']['id']; ?>" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-md modal-dialog-centered" role="document">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Télécharger un badge</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">

                                        <?php echo $this->Form->create('User', [
                                            'url' => [
                                                'controller' => 'users',
                                                'action' => 'download_badge'
                                            ]
                                        ]);

                                        echo $this->Form->hidden('user_id', [
                                            'value' => $user['User']['id']
                                        ]);

                                        echo $this->Form->input('badge_type', [
                                            'label' => 'Type de badge',
                                            'type' => 'select',
                                            'options' => [
                                                'anep' => 'ANEP',
                                                'geocoding' => 'GEOCODING',
                                                'sgtm_sans_matricule' => 'SGTM sans matricule',
                                                'sgtm_avec_matricule' => 'SGTM avec matricule',
                                                'sgtmv1_sans_matricule' => 'SGTM v1 sans matricule',
                                                'sgtmv1_avec_matricule' => 'SGTM v1 avec matricule',
                                                'lpee' => 'LPEE',
                                                'maffeis' => 'MAFFEIS ENGINEERING',
                                                'me_engineers' => 'ME ENGINEERS',
                                                'oualalou' => 'OUALALOU + CHOI',
                                                'populous' => 'POPULOUS',
                                                'rlb' => 'RLB',
                                                'socotec' => 'SOCOTEC',
                                                'sonarges' => 'SONARGES',
                                                'tgcc_sans_matricule' => 'TGCC sans matricule',
                                                'tgcc_avec_matricule' => 'TGCC avec matricule',

                                            ],
                                            'empty' => '-- Choisir --',
                                            'class' => 'form-control'
                                        ]);

                                        ?>

                                        <div class="mt-3">
                                            <?php
                                            echo $this->Form->button('Télécharger', [
                                                'class' => 'btn btn-success w-100',
                                                'type' => 'submit'
                                            ]);
                                            ?>
                                        </div>

                                        <?php echo $this->Form->end(); ?>

                                    </div>

                                </div>
                            </div>
                        </div> -->
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>






    <!-- Archive Modal -->
    <div class="modal fade" id="archiveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Archiver via Excel</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">Importer un fichier Excel avec les colonnes <strong>Matricule</strong> et <strong>Nom</strong>.</p>
                    <div class="form-group">
                        <label>Fichier Excel</label>
                        <input type="file" id="archive_excel_file" class="form-control" accept=".xlsx,.xls">
                    </div>
                    <div id="archive_result" class="mt-2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-warning" id="btn-archive-excel">
                        <i class="fa fa-archive"></i> Archiver
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Desarchive Modal -->
    <div class="modal fade" id="desarchiveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Désarchiver via Excel</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">Importer un fichier Excel avec les colonnes <strong>Matricule</strong> et <strong>Nom</strong>.</p>
                    <div class="form-group">
                        <label>Fichier Excel</label>
                        <input type="file" id="desarchive_excel_file" class="form-control" accept=".xlsx,.xls">
                    </div>
                    <div id="desarchive_result" class="mt-2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-success" id="btn-desarchive-excel">
                        <i class="fa fa-undo"></i> Désarchiver
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {

            function sendExcel(fileInputId, resultDivId, archiveVal, btnId) {
                var file = $(fileInputId)[0].files[0];
                if (!file) {
                    alert('Veuillez choisir un fichier Excel.');
                    return;
                }

                var formData = new FormData();
                formData.append('excel_file', file);
                formData.append('archive', archiveVal);

                $(resultDivId).html('<span class="text-info">Traitement en cours...</span>');

                $.ajax({
                    url: '<?= $this->Html->url(['controller' => 'users', 'action' => 'archiveFromExcel']) ?>',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        var r;
                        try {
                            r = typeof res === 'string' ? JSON.parse(res) : res;
                        } catch (e) {
                            $(resultDivId).html('<span class="text-danger">Erreur: ' + res + '</span>');
                            return;
                        }
                        if (r.success) {
                            $(resultDivId).html('<span class="text-success">' + r.updated + ' employé(s) traité(s) avec succès!</span>');
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            $(resultDivId).html('<span class="text-danger">Erreur: ' + r.message + '</span>');
                        }
                    },
                    error: function(xhr) {
                        $(resultDivId).html('<span class="text-danger">Erreur: ' + xhr.responseText + '</span>');
                    }
                });
            }

            // ✅ Archive
            $('#btn-archive-excel').on('click', function() {
                sendExcel('#archive_excel_file', '#archive_result', 0, this);
            });

            // ✅ Désarchiver
            $('#btn-desarchive-excel').on('click', function() {
                sendExcel('#desarchive_excel_file', '#desarchive_result', 1, this);
            });

        });
    </script>







</div>