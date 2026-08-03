<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    table {
        font-size: 11px;
    }

    .filter-panel {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .group-header {
        background: #1a1a2e !important;
        color: #fff;
        font-weight: bold;
        font-size: 11px;
    }

    .select2-container {
        width: 100% !important;
    }

    .select2-container--default .select2-selection--multiple {
        min-height: 38px;
        border: 1px solid #ced4da;
        border-radius: 4px;
    }
</style>

<!-- Header -->
<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <h3>🌙 Gestion des Postes de Nuit</h3>
    </div>
    <div class="col-md-6 d-flex justify-content-end" style="gap:8px;">
        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addPosteNuitModal">
            ➕ Ajouter un poste de nuit
        </button>
        <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#addPosteNuitExcelModal">
            📥 Ajouter via Excel
        </button>
        <button class="btn btn-success btn-sm" id="btn_export">📊 Export Excel</button>
        <button class="btn btn-outline-secondary btn-sm" data-toggle="collapse" data-target="#filterPanel">🔍 Filtres</button>
    </div>
</div>

<!-- FILTER -->
<div class="collapse mb-3" id="filterPanel">
    <div class="filter-panel">
        <div class="form-row align-items-end">
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold">Nom</label>
                <input type="text" id="filter_name" class="form-control form-control-sm" placeholder="Filtrer par nom..."
                    value="<?php echo !empty($this->request->query['name']) ? h($this->request->query['name']) : ''; ?>">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold">Date</label>
                <input type="date" id="filter_date" class="form-control form-control-sm"
                    value="<?php echo isset($date) ? h($date) : date('Y-m-d'); ?>">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold">Agent</label>
                <input type="text" id="filter_agent" class="form-control form-control-sm" placeholder="Filtrer par agent..."
                    value="<?php echo !empty($this->request->query['agent']) ? h($this->request->query['agent']) : ''; ?>">
            </div>
            <div class="col-md-3 mb-2 d-flex align-items-end" style="gap:5px;">
                <button class="btn btn-primary btn-sm" id="btn_filter">Appliquer</button>
                <button class="btn btn-secondary btn-sm" id="btn_reset">Reset</button>
            </div>
        </div>
    </div>
</div>

<!-- STATS BAR -->
<div class="mb-3 d-flex flex-wrap" style="gap:8px;">
    <span style="background:#6f42c1;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        🌙 Total postes nuit: <strong id="stat_total"><?php echo count($posteNuits); ?></strong>
    </span>
    <span style="background:#2c3e50;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        👷 Agents concernés: <strong id="stat_agents"><?php echo count(array_unique(array_column(array_column($posteNuits, 'PosteNuit'), 'user_id'))); ?></strong>
    </span>
</div>

<!-- TABLE -->
<div class="table-responsive">
    <table class="table table-bordered table-striped text-center" id="poste_nuits_table">
        <thead class="thead-dark">
            <tr>
                <th>Mat Client</th>
                <th>Agent</th>
                <th>Nom</th>
                <th>Date nuit</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="poste_nuits_tbody">
            <?php if (empty($posteNuits)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Aucun poste de nuit enregistré.</td>
                </tr>
            <?php else: ?>
                <?php
                $byDate = [];
                foreach ($posteNuits as $p) {
                    $byDate[$p['PosteNuit']['date_nuit']][] = $p;
                }
                krsort($byDate);
                foreach ($byDate as $date => $rows):
                ?>
                    <tr class="group-header">
                        <td colspan="5" style="text-align:left;padding-left:15px;">
                            🌙 <?php echo date('d/m/Y', strtotime($date)); ?> — <?php echo count($rows); ?> poste(s)
                        </td>
                    </tr>
                    <?php foreach ($rows as $p): ?>
                        <tr data-name="<?php echo strtolower(h($p['PosteNuit']['name'] ?? '')); ?>"
                            data-date="<?php echo h($p['PosteNuit']['date_nuit']); ?>"
                            data-agent="<?php echo strtolower(h($p['User']['name'] ?? '')); ?>">
                            <td><?php echo h($p['User']['mat_client'] ?? '-'); ?></td>
                            <td><?php echo $this->Html->link(h($p['User']['name'] ?? '-'), ['controller' => 'users', 'action' => 'view', $p['PosteNuit']['user_id']]); ?></td>
                            <td><span class="badge badge-primary" style="font-size:11px;background:#6f42c1;"><?php echo h($p['PosteNuit']['name'] ?? '-'); ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($p['PosteNuit']['date_nuit'])); ?></td>
                            <td>
                                <button class="btn btn-danger btn-sm btn-delete" data-id="<?php echo $p['PosteNuit']['id']; ?>" title="Supprimer">
                                    🗑️
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ============ Modal Ajouter poste nuit ============ -->
<div class="modal fade" id="addPosteNuitModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🌙 Ajouter un poste de nuit</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="font-weight-bold">Nom</label>
                    <input type="text" id="poste_name" class="form-control" placeholder="Ex: Poste nuit sécurité...">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Date nuit</label>
                    <input type="date" id="poste_date" class="form-control">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Employé(s)</label>
                    <select id="poste_users" class="form-control js-poste-users" multiple style="width:100%">
                        <option value="select_all">⭐ Sélectionner tout</option>
                        <?php foreach ($users as $id => $name): ?>
                            <option value="<?php echo $id; ?>"><?php echo h($name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="add_poste_result" class="mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="btn-save-poste">✅ Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- ============ Modal Ajouter via Excel ============ -->
<div class="modal fade" id="addPosteNuitExcelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📥 Ajouter via Excel</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info" style="font-size:12px;">
                    Le fichier Excel doit contenir une colonne <strong>Mat Client</strong> en colonne A.
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Nom</label>
                    <input type="text" id="excel_poste_name" class="form-control" placeholder="Ex: Poste nuit sécurité...">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Date nuit</label>
                    <input type="date" id="excel_poste_date" class="form-control">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Fichier Excel</label>
                    <input type="file" id="excel_poste_file" class="form-control-file" accept=".xlsx,.xls">
                </div>
                <div id="excel_poste_result" class="mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-info" id="btn-save-poste-excel">📥 Importer</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

        // ===== Select2 =====
        $('.js-poste-users').select2({
            placeholder: 'Sélectionner des employés...',
            allowClear: true
        });

        $('.js-poste-users').on('select2:select', function() {
            var cur = $(this).val() || [];
            if (cur.includes('select_all')) {
                var all = $(this).find('option').map(function() {
                    return $(this).val();
                }).get().filter(function(v) {
                    return v !== 'select_all';
                });
                $(this).val(all).trigger('change');
            }
        });

        $('.js-poste-users').on('select2:unselect', function() {
            var cur = $(this).val() || [];
            var idx = cur.indexOf('select_all');
            if (idx > -1) {
                cur.splice(idx, 1);
                $(this).val(cur).trigger('change');
            }
        });

        // ===== Ajouter poste nuit =====
        $('#btn-save-poste').on('click', function() {
            var name = $('#poste_name').val();
            var date = $('#poste_date').val();
            var user_ids = ($('#poste_users').val() || []).filter(function(v) {
                return v !== 'select_all';
            });

            if (!date || !user_ids.length) {
                alert('Veuillez sélectionner une date et au moins un employé.');
                return;
            }

            $('#btn-save-poste').prop('disabled', true);
            $('#add_poste_result').html('<span class="text-info">⏳ En cours...</span>');

            $.ajax({
                url: '<?php echo $this->Html->url(['controller' => 'poste_nuits', 'action' => 'add']); ?>',
                method: 'POST',
                data: {
                    name: name,
                    date_nuit: date,
                    user_ids: user_ids
                },
                success: function(res) {
                    $('#btn-save-poste').prop('disabled', false);
                    var r = typeof res === 'string' ? JSON.parse(res) : res;
                    if (r.success) {
                        $('#add_poste_result').html('<span class="text-success">✅ ' + r.inserted + ' poste(s) ajouté(s) !</span>');
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        $('#add_poste_result').html('<span class="text-danger">❌ ' + r.message + '</span>');
                    }
                },
                error: function() {
                    $('#btn-save-poste').prop('disabled', false);
                    $('#add_poste_result').html('<span class="text-danger">Erreur serveur.</span>');
                }
            });
        });

        // ===== Supprimer =====
        $(document).on('click', '.btn-delete', function() {
            if (!confirm('Supprimer ce poste de nuit ?')) return;
            var id = $(this).data('id');
            var $tr = $(this).closest('tr');
            $.ajax({
                url: '<?php echo $this->Html->url(['controller' => 'poste_nuits', 'action' => 'delete']); ?>/' + id,
                method: 'POST',
                success: function(res) {
                    var r = typeof res === 'string' ? JSON.parse(res) : res;
                    if (r.success) {
                        $tr.fadeOut(300, function() {
                            $(this).remove();
                        });
                    }
                }
            });
        });

        // ===== Import Excel =====
        $('#btn-save-poste-excel').on('click', function() {
            var name = $('#excel_poste_name').val();
            var date = $('#excel_poste_date').val();
            var file = $('#excel_poste_file')[0].files[0];

            if (!date || !file) {
                alert('Veuillez remplir la date et choisir un fichier.');
                return;
            }

            var fd = new FormData();
            fd.append('name', name);
            fd.append('date_nuit', date);
            fd.append('excel_file', file);

            $('#excel_poste_result').html('<span class="text-info">⏳ Importation en cours...</span>');
            $('#btn-save-poste-excel').prop('disabled', true);

            $.ajax({
                url: '<?php echo $this->Html->url(['controller' => 'poste_nuits', 'action' => 'addFromExcel']); ?>',
                method: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#btn-save-poste-excel').prop('disabled', false);
                    var r = typeof res === 'string' ? JSON.parse(res) : res;
                    if (r.success) {
                        $('#excel_poste_result').html('<span class="text-success">✅ ' + r.inserted + ' agent(s) importé(s) !</span>');
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        $('#excel_poste_result').html('<span class="text-danger">❌ ' + r.message + '</span>');
                    }
                },
                error: function() {
                    $('#btn-save-poste-excel').prop('disabled', false);
                    $('#excel_poste_result').html('<span class="text-danger">Erreur serveur.</span>');
                }
            });
        });

        // ===== Filtre =====
        function applyFilter() {
            var fname = $('#filter_name').val().toLowerCase();
            var fdate = $('#filter_date').val();
            var fagent = $('#filter_agent').val().toLowerCase();
            var visible = 0;

            $('#poste_nuits_tbody tr').each(function() {
                if ($(this).hasClass('group-header')) return;
                var name = $(this).data('name') || '';
                var date = $(this).data('date') || '';
                var agent = $(this).data('agent') || '';
                var show = (!fname || name.indexOf(fname) !== -1) &&
                    (!fdate || date === fdate) &&
                    (!fagent || agent.indexOf(fagent) !== -1);
                $(this).toggle(show);
                if (show) visible++;
            });

            $('#poste_nuits_tbody tr.group-header').each(function() {
                var hasVisible = $(this).nextUntil('.group-header').filter(':visible').length > 0;
                $(this).toggle(hasVisible);
            });

            $('#stat_total').text(visible);
        }

        $('#btn_filter').on('click', function() {
            var date = $('#filter_date').val();
            var name = $('#filter_name').val();
            var agent = $('#filter_agent').val();
            window.location.href = window.location.pathname +
                '?date=' + date +
                '&name=' + encodeURIComponent(name) +
                '&agent=' + encodeURIComponent(agent);
        });

        $('#btn_reset').on('click', function() {
            window.location.href = window.location.pathname;
        });

        // ===== Export Excel =====
        $('#btn_export').on('click', function() {
            var wb = XLSX.utils.book_new();
            var ws_data = [
                ['Mat Client', 'Agent', 'Nom', 'Date nuit']
            ];
            $('#poste_nuits_tbody tr:visible').each(function() {
                if ($(this).hasClass('group-header')) return;
                var cells = $(this).find('td');
                ws_data.push([
                    $(cells[0]).text().trim(),
                    $(cells[1]).text().trim(),
                    $(cells[2]).text().trim(),
                    $(cells[3]).text().trim()
                ]);
            });
            var ws = XLSX.utils.aoa_to_sheet(ws_data);
            XLSX.utils.book_append_sheet(wb, ws, 'Postes Nuit');
            XLSX.writeFile(wb, 'postes_nuit_export.xlsx');
        });

        // ===== Default date =====
        function getTodayDate() {
            var today = new Date();
            var yyyy = today.getFullYear();
            var mm = String(today.getMonth() + 1).padStart(2, '0');
            var dd = String(today.getDate()).padStart(2, '0');
            return yyyy + '-' + mm + '-' + dd;
        }

        $('#addPosteNuitModal').on('shown.bs.modal', function() {
            if (!$('#poste_date').val()) $('#poste_date').val(getTodayDate());
        });

        $('#addPosteNuitExcelModal').on('shown.bs.modal', function() {
            if (!$('#excel_poste_date').val()) $('#excel_poste_date').val(getTodayDate());
        });

    });
</script>