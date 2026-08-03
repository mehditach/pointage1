<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>

<style>
    table {
        font-size: 11px;
    }

    .statut-valide {
        background: #28a745;
        color: #fff;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 10px;
        white-space: nowrap;
    }

    .statut-nonvalide {
        background: #ffc107;
        color: #000;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 10px;
        white-space: nowrap;
    }

    .statut-absent {
        background: #6c757d;
        color: #fff;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 10px;
        white-space: nowrap;
    }

    .shift-j {
        background: #007bff;
        color: #fff;
        padding: 1px 6px;
        border-radius: 3px;
    }

    .shift-n {
        background: #6f42c1;
        color: #fff;
        padding: 1px 6px;
        border-radius: 3px;
    }

    .filter-panel {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .excess-high {
        color: #dc3545;
        font-weight: bold;
    }

    .group-header {
        background: #1a1a2e !important;
        color: #fff;
        font-weight: bold;
        font-size: 11px;
    }

</style>

<!-- Header -->
<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <h3><?php echo h($title); ?></h3>
    </div>
    <div class="col-md-6 d-flex justify-content-end" style="gap:8px;">
        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#validerExcelModal">
            📥 Valider via Excel
        </button>
        <button class="btn btn-success btn-sm" id="btn_export">📊 Export Excel</button>
        <button class="btn btn-outline-secondary btn-sm" data-toggle="collapse" data-target="#filterPanel">🔍 Filtres</button>
    </div>
</div>

<!-- FILTER -->
<?php $hasFilter = $filter_societe || $filter_chantier || $filter_section || $filter_dept || $filter_poste || $filter_shift || $filter_statut || $date != date('Y-m-d'); ?>
<div class="collapse mb-3 <?php echo $hasFilter ? 'show' : ''; ?>" id="filterPanel">
    <div class="filter-panel">
        <form method="post" action="<?php echo $this->Html->url(['controller' => 'stats', 'action' => 'rapport_jour']); ?>">
            <div class="form-row">
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Date</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="<?php echo h($date); ?>">
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Société</label>
                    <select name="societe_id" class="form-control form-control-sm">
                        <option value="">Tous</option>
                        <?php foreach ($societes as $id => $nom): ?>
                            <option value="<?php echo $id; ?>" <?php echo ($filter_societe == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Chantier</label>
                    <select name="chantier_id" class="form-control form-control-sm">
                        <option value="">Tous</option>
                        <?php foreach ($chantiers as $id => $nom): ?>
                            <option value="<?php echo $id; ?>" <?php echo ($filter_chantier == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Section</label>
                    <select name="section_id" class="form-control form-control-sm">
                        <option value="">Tous</option>
                        <?php foreach ($sections as $id => $nom): ?>
                            <option value="<?php echo $id; ?>" <?php echo ($filter_section == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Service</label>
                    <select name="departement_id" class="form-control form-control-sm">
                        <option value="">Tous</option>
                        <?php foreach ($departements as $id => $nom): ?>
                            <option value="<?php echo $id; ?>" <?php echo ($filter_dept == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Fonction</label>
                    <select name="poste_id" class="form-control form-control-sm">
                        <option value="">Tous</option>
                        <?php foreach ($postes as $id => $nom): ?>
                            <option value="<?php echo $id; ?>" <?php echo ($filter_poste == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Shift</label>
                    <select name="shift" class="form-control form-control-sm">
                        <option value="">Tous</option>
                        <option value="J" <?php echo ($filter_shift === 'J') ? 'selected' : ''; ?>>J</option>
                        <option value="N" <?php echo ($filter_shift === 'N') ? 'selected' : ''; ?>>N</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Statut</label>
                    <select name="statut" class="form-control form-control-sm">
                        <option value="">Tous</option>
                        <option value="nonvalide" <?php echo ($filter_statut === 'nonvalide') ? 'selected' : ''; ?>>⏳ Non validé</option>
                        <option value="valide" <?php echo ($filter_statut === 'valide')    ? 'selected' : ''; ?>>✅ Validé</option>
                        <option value="absent" <?php echo ($filter_statut === 'absent')    ? 'selected' : ''; ?>>➖ Absent</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2 d-flex align-items-end" style="gap:5px;">
                    <button type="submit" class="btn btn-primary btn-sm">Appliquer</button>
                    <a href="<?php echo $this->Html->url(['controller' => 'stats', 'action' => 'rapport_jour']); ?>" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- STATS BAR -->
<div class="mb-3 d-flex flex-wrap align-items-center" style="gap:8px;">
    <span style="background:#ffc107;color:#000;padding:4px 12px;border-radius:4px;font-size:13px;">
        ⏳ Non validés: <?php echo $total_nonvalide; ?>
    </span>
    <span style="background:#28a745;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        ✅ Validés: <?php echo $total_valide; ?>
    </span>
    <span style="background:#6c757d;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        ➖ Sans calcul: <?php echo $total_absent; ?>
    </span>
    <span style="background:#2c3e50;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        Total: <?php echo $total_valide + $total_nonvalide + $total_absent; ?>
    </span>
    <?php if ($total_nonvalide > 0): ?>
        <button class="btn btn-warning btn-sm ml-auto" id="btn_valider_tout">
            ⚡ Valider tout (<?php echo $total_nonvalide; ?>)
        </button>
    <?php endif; ?>
</div>

<!-- Valider sélection bar -->
<div class="mb-2" id="valider_bar" style="display:none;">
    <button class="btn btn-success btn-sm" id="btn_valider_selection">
        ✅ Valider la sélection (<span id="nb_checked">0</span>)
    </button>
</div>

<!-- TABLE -->
<div class="table-responsive">
    <table class="table table-bordered table-striped text-center" id="rapport_table">
        <thead class="thead-dark">
            <tr>
                <th style="width:30px;"><input type="checkbox" id="check_all" title="Tout cocher"></th>
                <th>Statut</th>
                <th>MAT</th>
                <th>Mat Client</th>
                <th>Nom & Prénom</th>
                <th>Société</th>
                <th>Chantier</th>
                <th>Section</th>
                <th>Service</th>
                <th>Fonction</th>
                <th>Shift</th>
                <th>Début Shift</th>
                <th>Fin Shift</th>
                <th>Heures</th>
                <th>Excess (HH:MM)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($usersView)): ?>
                <tr>
                    <td colspan="15" class="text-center text-muted">Aucune donnée pour cette date.</td>
                </tr>
            <?php else: ?>
                <?php
                $prevGroup = null;
                foreach ($usersView as $u):
                    $curGroup = implode(' › ', array_filter([
                        !empty($u['Societe']['nom'])  ? $u['Societe']['nom']  : null,
                        !empty($u['Chantier']['nom']) ? $u['Chantier']['nom'] : null,
                        !empty($u['Section']['name']) ? $u['Section']['name'] : null,
                    ]));
                    if ($curGroup !== $prevGroup):
                        $prevGroup = $curGroup;
                ?>
                        <tr class="group-header">
                            <td colspan="15" style="text-align:left;padding-left:15px;">
                                📁 <?php echo h($curGroup); ?>
                            </td>
                        </tr>
                    <?php endif;
                    $ex_h   = $u['excess'] ? floor($u['excess'] / 60) : 0;
                    $ex_m   = $u['excess'] ? $u['excess'] % 60        : 0;
                    $ex_str = str_pad($ex_h, 2, '0', STR_PAD_LEFT) . ':' . str_pad($ex_m, 2, '0', STR_PAD_LEFT);
                    $has_excess = $u['excess'] > 0;
                    ?>
                    <tr>
                        <td>
                            <?php if ($u['statut'] === 'nonvalide' && $has_excess): ?>
                                <input type="checkbox" class="row_check" value="<?php echo $u['User']['id']; ?>">
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['statut'] === 'valide'): ?>
                                <span class="statut-valide">✅ Validé</span>
                            <?php elseif ($u['statut'] === 'nonvalide'): ?>
                                <span class="statut-nonvalide">⏳ Non validé</span>
                            <?php else: ?>
                                <span class="statut-absent">➖ Absent</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo h($u['User']['mat']); ?></td>
                        <td><?php echo h($u['User']['mat_client']); ?></td>
                        <td><?php echo $this->Html->link(h($u['User']['name']), ['controller' => 'users', 'action' => 'view', $u['User']['id']]); ?></td>
                        <td><?php echo !empty($u['Societe']['nom'])      ? h($u['Societe']['nom'])      : '-'; ?></td>
                        <td><?php echo !empty($u['Chantier']['nom'])     ? h($u['Chantier']['nom'])     : '-'; ?></td>
                        <td><?php echo !empty($u['Section']['name'])     ? h($u['Section']['name'])     : '-'; ?></td>
                        <td><?php echo !empty($u['Departement']['name']) ? h($u['Departement']['name']) : '-'; ?></td>
                        <td><?php echo !empty($u['Poste']['poste'])      ? h($u['Poste']['poste'])      : '-'; ?></td>
                        <td>
                            <?php if (!empty($u['shift'])): ?>
                                <span class="shift-<?php echo strtolower($u['shift']); ?>"><?php echo h($u['shift']); ?></span>
                                <?php else: ?>-<?php endif; ?>
                        </td>
                        <td><?php echo $u['planing_in']  ?? '-'; ?></td>
                        <td><?php echo $u['planing_out'] ?? '-'; ?></td>
                        <td><?php echo $u['hp_str'] ?? '-'; ?></td>
                        <td class="<?php echo $has_excess ? 'excess-high' : ''; ?>">
                            <?php echo $has_excess ? $ex_str : '-'; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Valider via Excel -->
<div class="modal fade" id="validerExcelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📥 Valider les heures via Excel</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info" style="font-size:12px;">
                    Le fichier Excel doit contenir une colonne <strong>Matricule</strong>.
                    Les heures sup du <strong><?php echo date('d/m/Y', strtotime($date)); ?></strong> seront validées pour ces employés.
                </div>
                <div class="form-group">
                    <label>Date à valider</label>
                    <input type="date" id="valider_date" class="form-control" value="<?php echo h($date); ?>">
                </div>
                <div class="form-group">
                    <label>Fichier Excel</label>
                    <input type="file" id="valider_excel_file" class="form-control" accept=".xlsx,.xls">
                </div>
                <div id="valider_excel_result" class="mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-warning" id="btn_valider_excel">⚡ Valider</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {

        $('#check_all').on('change', function() {
            $('.row_check').prop('checked', $(this).is(':checked'));
            updateBar();
        });

        $(document).on('change', '.row_check', function() {
            var total = $('.row_check').length,
                checked = $('.row_check:checked').length;
            $('#check_all').prop('checked', total > 0 && checked === total);
            updateBar();
        });

        function updateBar() {
            var n = $('.row_check:checked').length;
            $('#nb_checked').text(n);
            $('#valider_bar').toggle(n > 0);
        }

        $('#btn_valider_selection').on('click', function() {
            var ids = [];
            $('.row_check:checked').each(function() {
                ids.push($(this).val());
            });
            if (!ids.length) return;
            if (!confirm('Valider ' + ids.length + ' employé(s) ?')) return;
            doValider(ids);
        });

        $('#btn_valider_tout').on('click', function() {
            var ids = [];
            $('.row_check').each(function() {
                ids.push($(this).val());
            });
            if (!ids.length) {
                alert('Aucun à valider.');
                return;
            }
            if (!confirm('Valider tous les ' + ids.length + ' non validés ?')) return;
            doValider(ids);
        });

        function doValider(ids) {
            var done = 0,
                errors = 0,
                i = 0;
            $('button').prop('disabled', true);

            function next() {
                if (i >= ids.length) {
                    $('button').prop('disabled', false);
                    alert('✅ Validé : ' + done + (errors ? ' | ❌ Erreurs : ' + errors : ''));
                    if (done > 0) location.reload();
                    return;
                }
                $.ajax({
                    url: '<?php echo $this->Html->url(['controller' => 'calculs', 'action' => 'validerDates']); ?>',
                    method: 'POST',
                    data: {
                        user_id: ids[i],
                        dates: ['<?php echo $date; ?>']
                    },
                    success: function(res) {
                        var r = typeof res === 'string' ? JSON.parse(res) : res;
                        r.success ? done++ : errors++;
                        i++;
                        next();
                    },
                    error: function() {
                        errors++;
                        i++;
                        next();
                    }
                });
            }
            next();
        }

        $('#btn_export').on('click', function() {
            var wb = XLSX.utils.book_new();
            var headers = ['Statut', 'MAT', 'Mat Client', 'Nom & Prénom', 'Société', 'Chantier', 'Section', 'Service', 'Fonction', 'Shift', 'Début Shift', 'Fin Shift', 'Heures', 'Excess'];
            var ws_data = [headers];
            $('#rapport_table tbody tr').each(function() {
                if ($(this).find('td').length === 1) return;
                var row = [];
                $(this).find('td').each(function(i) {
                    if (i === 0) return;
                    row.push($(this).text().trim());
                });
                if (row.length > 1) ws_data.push(row);
            });
            var ws = XLSX.utils.aoa_to_sheet(ws_data);
            XLSX.utils.book_append_sheet(wb, ws, 'Heures Sup');
            XLSX.writeFile(wb, 'rapport_heuressup_<?php echo $date; ?>.xlsx');
        });

        $('#btn_valider_excel').on('click', function() {
            var file = $('#valider_excel_file')[0].files[0];
            if (!file) {
                alert('Veuillez choisir un fichier Excel.');
                return;
            }
            var fd = new FormData();
            fd.append('excel_file', file);
            fd.append('date_debut', $('#valider_date').val());
            fd.append('date_fin', $('#valider_date').val());
            $('#valider_excel_result').html('<span class="text-info">⏳ En cours...</span>');
            $('#btn_valider_excel').prop('disabled', true);
            $.ajax({
                url: '<?php echo $this->Html->url(['controller' => 'calculs', 'action' => 'validerFromExcel']); ?>',
                method: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#btn_valider_excel').prop('disabled', false);
                    var r;
                    try {
                        r = typeof res === 'string' ? JSON.parse(res) : res;
                    } catch (e) {
                        $('#valider_excel_result').html('<span class="text-danger">Erreur: ' + res + '</span>');
                        return;
                    }
                    if (r.success) {
                        $('#valider_excel_result').html('<span class="text-success">✅ ' + r.valided + ' calcul(s) validé(s) !</span>');
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        $('#valider_excel_result').html('<span class="text-danger">❌ ' + r.message + '</span>');
                    }
                },
                error: function(xhr) {
                    $('#btn_valider_excel').prop('disabled', false);
                    $('#valider_excel_result').html('<span class="text-danger">Erreur: ' + xhr.responseText + '</span>');
                }
            });
        });
    });
</script>