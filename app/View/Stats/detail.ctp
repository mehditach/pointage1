    <?php
    echo $this->Html->css('date-picker');
    ?>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style type="text/css">
        .item-view {
            padding: 8px;
        }



        @media only screen and (max-width: 700px) {
            .datepicker-here {
                width: 287px;
            }
        }

        .search-date {
            display: flex;
            justify-content: center;
            width: 100%;
            padding: 0px 0 20px;

        }

        .item-view {
            border-radius: 8px;
            padding: 10px 22px;
            margin-left: 19px;
        }

        table.dataTable thead th {
            border: 1px solid transparent;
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

        .all-form {
            background: white;
            padding: 12px;
            display: flex;
            align-items: center;
            width: 742px;
        }

        .month,
        .years {
            width: 94px;
            display: inline;
        }

        .graph {
            padding-top: 13px;
        }

        .div-select {
            display: inline;
            position: relative;
        }

        .div-select label {
            top: -25px;
            left: 6px;
        }

        .infos {
            font-size: 12px;
            font-weight: 700;
            display: none;
        }

        .btn-pdf {
            background: #e91e63 !important;
            color: white !important;
            border: 0 !important;
            border-radius: 4px !important;
            padding: 10px 28px !important;
            margin-bottom: 12px !important;
        }

        .table-earning {
            font-size: 16px;
            font-weight: 500;
        }

        .td_user {
            width: 150px !important;
        }

        .print-section {
            page-break-after: always;
        }

        .info_single {
            margin: 33px 0 0;
            height: 77%;
        }

        @media print {
            .infos {
                display: flex;
            }

            @page {
                size: landscape
            }

            .print_table {
                display: block;
                page-break-after: always;
            }

            .table td,
            .table th {
                padding: 0;
                margin: 0mm !important;
            }

            .table td a {
                text-decoration: none !important;
            }

            .table-earning {
                font-size: 11px;
                font-weight: 500;
            }

            .manual-row td {
                background-color: #fff7cc !important;
                color: #000 !important;
                font-weight: 900 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                font-size: 12px;

            }
        }

        .manual-row {
            background: #fff7cc !important;
            color: #000;
            font-weight: 900;
            font-size: 16px;
        }
    </style>

    <div class="row">
        <div class="col-md-12">
            <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
                <div class="page_title_left">
                    <h3 class="f_s_25 f_w_700 dark_text"><?php echo $title; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="row">
                <div class="col">
                    <button class="btn btn-success ml-2" data-toggle="modal" data-target="#validerExcelModal">
                        <i class="fa fa-file-excel"></i> Valider via Excel
                    </button>
                </div>
                <div class="col-md-8">
                    <form action="<?php echo $this->Html->url(array("action" => "detail")); ?>" method="post" class="search-date" style="width:100%" onsubmit="return select_date()">
                        <div class="all-form row">
                            <?php echo $this->Form->input("listuser_id", array('label' => 'Utilisateur', 'class' => 'form-control js-example-basic-multiple', 'multiple' => 'multiple', 'div' => array('class' => 'col-md-6', 'style' => 'height: 39px;'))); ?>
                            <div class="col-md-6">
                                <div class="graph">
                                    <div class=" common_date_picker" style="    display: inline;">
                                        Date :
                                        <?php
                                        // ✅ After POST keep selected month/year from date_fin
                                        if (!empty($date_fin)) {
                                            $date_current  = $date_fin;
                                        } else {
                                            $date_current  = date("Y-m-d");
                                        }
                                        $date_currents = explode("-", $date_current);
                                        ?>
                                        <div class="div-select">
                                            <label>Mois</label>
                                            <select class="form-control month">
                                                <?php
                                                $class = "";
                                                for ($i = 1; $i <= 12; $i++) {
                                                    if ($i == $date_currents[1]) {
                                                        $class = "selected";
                                                    } else {
                                                        $class = "";
                                                    }
                                                    if ($i < 10) {
                                                        $zero = "0";
                                                    } else {
                                                        $zero = "";
                                                    }
                                                ?>
                                                    <option <?php echo $class; ?> value="<?php echo $zero . $i; ?>"><?php echo $zero . $i; ?></option>
                                                <?php
                                                } ?>
                                            </select>
                                        </div>
                                        <div class="div-select">
                                            <label>Année</label>
                                            <select class="form-control years">
                                                <?php $class = "";
                                                for ($i = Date("Y") - 5; $i <= Date("Y"); $i++) { ?>
                                                    <?php

                                                    if ($i == $date_currents[0]) {
                                                        $class = "selected";
                                                    } else {
                                                        $class = "";
                                                    }
                                                    ?>
                                                    <option <?php echo $class; ?> value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <input type="hidden" name="date" id='date_select'>
                                    </div>
                                    <button class='item item-view color_button color_button2'><i class="fa fa-search"></i></button>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
                <div class="col"></div>
            </div>
        </div>
        <?php foreach ($all_users as $user_group): ?>
            <?php foreach ($user_group as $user): ?>
                <div class="col-md-3">
                    <div class="white_card card_height_100 mb_30 info_single">
                        <div class="white_card_header" style="padding: 30px 30px;">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <h3 class="m-12">
                                        <i class="ti-user"></i>
                                        <?= h($user["User"]["name"] ?? '') ?>
                                    </h3>
                                    <table>
                                        <tr>
                                            <th>Fonction</th>
                                            <td>: <?= h($user["Poste"]["poste"] ?? '') ?></td>
                                        </tr>
                                        <tr>
                                            <th>Matricule</th>
                                            <td>: <?= h($user["User"]["mat"] ?? '') ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12 m-t-25">
                    <div class="table-responsive table--no-card print_table">
                        <div class="col-12 m-10">
                            <div class="row infos">
                                <div class="col-4"><b>Prénom et nom : </b><?= h($user["User"]["nom"] . " " . $user["User"]["prenom"]) ?></div>
                                <div class="col-2"><b>Matricule : </b><?= h($user["User"]["mat"]) ?></div>
                                <div class="col-3"><b>Du : </b><?= h($date_debut) ?></div>
                                <div class="col-3"><b>Au : </b><?= h($date_fin) ?></div>
                            </div>
                        </div>


                        <table class="table table-bordered table-striped table-earning">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Début Shift</th>
                                    <th>Fin Shift</th>
                                    <th>Entréé</th>
                                    <th>Sortie</th>
                                    <th>Heures (HH:MM)</th>
                                    <th>Excess (HH:MM)</th>
                                    <th>
                                        Valide
                                        <br>
                                        <input type="checkbox" id="check_all" title="Tout cocher">
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                setlocale(LC_TIME, 'fr_FR.UTF-8');
                                $days = (strtotime($date_fin) - strtotime($date_debut)) / (60 * 60 * 24);
                                $totalh1 = $totalretard = $totaltravail = $tin = $tout = 0;

                                for ($i = 0; $i <= $days; $i++) {
                                    $date        = date('Y-m-d', strtotime($date_debut . " + $i days"));
                                    $datedisplay = date('d-m-Y', strtotime($date));
                                    $etat        = $user["Etat"][$date][0] ?? [];

                                    if (empty($etat)) continue;

                                    $heuretravail  = $etat["heure_travail"] ?? 0;
                                    $totaltravail += $heuretravail;

                                    $heuresup = $heuretravail - (8 * 60);
                                    if ($heuresup < 0) {
                                        $retard       = -$heuresup;
                                        $totalretard += $retard;
                                        $heuresup     = 0;
                                    } else {
                                        $heuresup  = intval($heuresup / 30) * 30;
                                        $totalh1  += $heuresup;
                                    }

                                    $tin  += max(0, $etat["late_in"] ?? 0);
                                    $tout += isset($etat["late_out"]) && $etat["late_out"] < 0 ? abs($etat["late_out"]) : 0;
                                ?>
                                    <tr class="<?= (!empty($etat['manual']) && $etat['manual'] == 1) ? 'manual-row' : '' ?>">
                                        <td><?= $this->Html->link($datedisplay, ['controller' => 'users', 'action' => 'view', $user["User"]['id'], $date_debut, $date_fin]) ?></td>
                                        <td><?= h($etat["type"] ?? '') ?></td>
                                        <td><?= h($etat["planing_in"] ?? '') ?></td>
                                        <td><?= h($etat["planing_out"] ?? '') ?></td>
                                        <td><?= h($etat["in"] ?? '') ?></td>
                                        <td><?= h($etat["out"] ?? '') ?></td>
                                        <td><?= h($etat["heures_pratiques_str"] ?? '00:00') ?></td>
                                        <td><?php
                                            $ex = (int)($etat["excess_hours"] ?? 0);
                                            $exh = floor($ex / 60);
                                            $exm = $ex % 60;
                                            echo str_pad($exh, 2, '0', STR_PAD_LEFT) . ':' . str_pad($exm, 2, '0', STR_PAD_LEFT);
                                            ?></td>
                                        <td class="text-center">
                                            <?php
                                            $hasExcess = (int)($etat["excess_hours"] ?? 0) > 0;
                                            $isValide  = !empty($etat["valide"]) && $etat["valide"] == 1;
                                            ?>
                                            <?php if ($isValide): ?>
                                                <span style="color:green;">✓</span>
                                            <?php elseif ($hasExcess): ?>
                                                <input type="checkbox" class="row_check" name="valide[]" value="<?= $date ?>">
                                            <?php else: ?>
                                                <span style="color:#ccc;">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>

                            <!-- ✅ Ligne bouton en bas du tableau -->
                            <tfoot>
                                <tr>
                                    <td colspan="9" class="text-right">
                                        <button type="button"
                                            class="btn btn-success btn-valider"
                                            data-user-id="<?= h($user['User']['id']) ?>">
                                            <i class="fa fa-check"></i> Valider la sélection
                                        </button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>


                    </div>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>



        <!-- Valider via Excel Modal -->
        <div class="modal fade" id="validerExcelModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Valider les heures via Excel</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Date début</label>
                            <input type="date" id="valider_date_debut" class="form-control" value="<?= h($date_debut) ?>">
                        </div>
                        <div class="form-group">
                            <label>Date fin</label>
                            <input type="date" id="valider_date_fin" class="form-control" value="<?= h($date_fin) ?>">
                        </div>
                        <div class="form-group">
                            <label>Fichier Excel <small class="text-muted">(colonnes: Matricule, Nom)</small></label>
                            <input type="file" id="valider_excel_file" class="form-control" accept=".xlsx,.xls">
                        </div>
                        <div id="valider_excel_result" class="mt-2"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                        <button type="button" class="btn btn-success" id="btn-valider-excel">
                            <i class="fa fa-check"></i> Valider
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        function select_date() {
            var month = parseInt($(".month option:selected").val());
            var year = parseInt($(".years option:selected").val());

            // Calcul mois précédent
            var prevMonth = month - 1;
            var prevYear = year;
            if (prevMonth === 0) {
                prevMonth = 12;
                prevYear = year - 1;
            }

            function pad(n) {
                return n < 10 ? '0' + n : '' + n;
            }

            var date_debut = prevYear + '-' + pad(prevMonth) + '-21';
            var date_fin = year + '-' + pad(month) + '-20';

            $("#date_select").val(date_debut + '/' + date_fin);

            return true;
        };
    </script>


    <script type="text/javascript">
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2({
                maximumSelectionLength: 20
            });

            // Handle Select All functionality
            $('.js-example-basic-multiple').on('select2:select', function(e) {
                var selectedData = e.params.data;

                if (selectedData.id === 'select_all') {
                    // Clear all other selections and keep only 'select_all'
                    $(this).val(['select_all']).trigger('change');
                } else {
                    // If selecting individual users, remove 'select_all' if it exists
                    var currentValues = $(this).val() || [];
                    var selectAllIndex = currentValues.indexOf('select_all');

                    if (selectAllIndex > -1) {
                        currentValues.splice(selectAllIndex, 1);
                        $(this).val(currentValues).trigger('change');
                    }
                }
            });
        });
    </script>


    <script>
        // Check All — seulement les checkboxes visibles
        $('#check_all').on('change', function() {
            $('.row_check').prop('checked', $(this).is(':checked'));
        });

        // Si on décoche une ligne → décocher "check all"
        $(document).on('change', '.row_check', function() {
            if (!$(this).is(':checked')) {
                $('#check_all').prop('checked', false);
            } else {
                if ($('.row_check:checked').length === $('.row_check').length) {
                    $('#check_all').prop('checked', true);
                }
            }
        });
    </script>
    <script>
        // ✅ Bouton Valider
        $(document).on('click', '.btn-valider', function() {
            var userId = $(this).data('user-id');
            var dates = [];

            $(this).closest('table').find('.row_check:checked').each(function() {
                dates.push($(this).val());
            });

            if (dates.length === 0) {
                alert('Veuillez sélectionner au moins une ligne.');
                return;
            }

            $.ajax({
                url: '<?= $this->Html->url(['controller' => 'calculs', 'action' => 'validerDates']) ?>',
                method: 'POST',
                data: {
                    user_id: userId,
                    dates: dates
                },
                success: function(response) {
                    var res = typeof response === 'string' ? JSON.parse(response) : response;
                    if (res.success) {
                        alert('Validé avec succès !');
                        location.reload();
                    } else {
                        alert('Erreur : ' + res.message);
                    }
                },
                error: function() {
                    alert('Erreur serveur.');
                }
            });
        });







        // ✅ Valider via Excel
        $('#btn-valider-excel').on('click', function() {
            var file = $('#valider_excel_file')[0].files[0];

            if (!file) {
                alert('Veuillez choisir un fichier Excel.');
                return;
            }

            var formData = new FormData();
            formData.append('excel_file', file);
            formData.append('date_debut', $('#valider_date_debut').val());
            formData.append('date_fin', $('#valider_date_fin').val());

            $('#valider_excel_result').html('<span class="text-info">Validation en cours...</span>');

            $.ajax({
                url: '<?= $this->Html->url(['controller' => 'calculs', 'action' => 'validerFromExcel']) ?>',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    var r;
                    try {
                        r = typeof res === 'string' ? JSON.parse(res) : res;
                    } catch (e) {
                        $('#valider_excel_result').html('<span class="text-danger">Erreur: ' + res + '</span>');
                        return;
                    }
                    if (r.success) {
                        $('#valider_excel_result').html('<span class="text-success">' + r.valided + ' calcul(s) validé(s) avec succès!</span>');
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        $('#valider_excel_result').html('<span class="text-danger">Erreur: ' + r.message + '</span>');
                    }
                },
                error: function(xhr) {
                    $('#valider_excel_result').html('<span class="text-danger">Erreur: ' + xhr.responseText + '</span>');
                }
            });
        });
    </script>