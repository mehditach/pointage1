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
        <h3>🗂️ Gestion des Tâches</h3>
    </div>
    <div class="col-md-6 d-flex justify-content-end" style="gap:8px;">
        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addTacheModal">
            ➕ Ajouter une tâche
        </button>
        <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#addTacheExcelModal">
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
                <label class="small font-weight-bold">Nom de la tâche</label>
                <input type="text" id="filter_name" class="form-control form-control-sm" placeholder="Filtrer par nom..."
                    value="<?php echo isset($this->request->query['name']) ? h($this->request->query['name']) : ''; ?>">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold">Date</label>
                <input type="date" id="filter_date" class="form-control form-control-sm"
                    value="<?php echo isset($date) ? h($date) : date('Y-m-d'); ?>">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold">Agent</label>
                <input type="text" id="filter_agent" class="form-control form-control-sm" placeholder="Filtrer par agent..."
                    value="<?php echo isset($this->request->query['agent']) ? h($this->request->query['agent']) : ''; ?>">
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
    <span style="background:#007bff;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        📋 Total tâches: <strong id="stat_total"><?php echo count($taches); ?></strong>
    </span>
    <span style="background:#2c3e50;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        👷 Agents concernés: <strong id="stat_agents"><?php echo count(array_unique(array_column(array_column($taches, 'Tache'), 'user_id'))); ?></strong>
    </span>
</div>

<!-- TABLE -->
<div class="table-responsive">
    <table class="table table-bordered table-striped text-center" id="taches_table">
        <thead class="thead-dark">
            <tr>
                <th>Mat Client</th>
                <th>Agent</th>
                <th>Nom de la tâche</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="taches_tbody">
            <?php if (empty($taches)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Aucune tâche enregistrée.</td>
                </tr>
            <?php else: ?>
                <?php
                // Group by date
                $byDate = [];
                foreach ($taches as $t) {
                    $byDate[$t['Tache']['date_tache']][] = $t;
                }
                krsort($byDate); // plus récent en premier
                foreach ($byDate as $date => $rows):
                ?>
                    <tr class="group-header">
                        <td colspan="5" style="text-align:left;padding-left:15px;">
                            📅 <?php echo date('d/m/Y', strtotime($date)); ?> — <?php echo count($rows); ?> tâche(s)
                        </td>
                    </tr>
                    <?php foreach ($rows as $t): ?>
                        <tr data-name="<?php echo strtolower(h($t['Tache']['name'])); ?>"
                            data-date="<?php echo h($t['Tache']['date_tache']); ?>"
                            data-agent="<?php echo strtolower(h($t['User']['name'] ?? '')); ?>">
                            <td><?php echo h($t['User']['mat_client'] ?? '-'); ?></td>
                            <td><?php echo $this->Html->link(h($t['User']['name'] ?? '-'), ['controller' => 'users', 'action' => 'view', $t['Tache']['user_id']]); ?></td>
                            <td><span class="badge badge-primary" style="font-size:11px;"><?php echo h($t['Tache']['name']); ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($t['Tache']['date_tache'])); ?></td>
                            <td>
                                <button class="btn btn-danger btn-sm btn-delete" data-id="<?php echo $t['Tache']['id']; ?>" title="Supprimer">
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

<!-- ============ Modal Ajouter tâche ============ -->
<div class="modal fade" id="addTacheModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">➕ Ajouter une tâche</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="font-weight-bold">Nom de la tâche</label>
                    <input type="text" id="tache_name" class="form-control" placeholder="Ex: Mission terrain, Permanence...">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Date</label>
                    <input type="date" id="tache_date" class="form-control">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Employé(s)</label>
                    <select id="tache_users" class="form-control js-tache-users" multiple style="width:100%">
                        <option value="select_all">⭐ Sélectionner tout</option>
                        <?php foreach ($users as $id => $name): ?>
                            <option value="<?php echo $id; ?>"><?php echo h($name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="add_tache_result" class="mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="btn-save-tache">✅ Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- ============ Modal Ajouter via Excel ============ -->
<div class="modal fade" id="addTacheExcelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📥 Ajouter une tâche via Excel</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info" style="font-size:12px;">
                    Le fichier Excel doit contenir une colonne <strong>Mat Client</strong> en colonne A.
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Nom de la tâche</label>
                    <input type="text" id="excel_tache_name" class="form-control" placeholder="Ex: Mission terrain...">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Date</label>
                    <input type="date" id="excel_tache_date" class="form-control">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Fichier Excel <small class="text-muted">(.xlsx / .xls)</small></label>
                    <input type="file" id="excel_tache_file" class="form-control" accept=".xlsx,.xls">
                </div>
                <div id="excel_import_result" class="mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-info" id="btn-save-tache-excel">⬆️ Importer</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {

        // ===== Select2 =====
        $('.js-tache-users').select2({
            maximumSelectionLength: 500,
            placeholder: 'Choisir un ou plusieurs agents...',
            dropdownParent: $('#addTacheModal')
        });

        $('.js-tache-users').on('select2:select', function(e) {
            if (e.params.data.id === 'select_all') {
                var all = [];
                $('#tache_users option').each(function() {
                    if ($(this).val() !== 'select_all') all.push($(this).val());
                });
                $(this).val(all).trigger('change');
            } else {
                var cur = $(this).val() || [];
                var idx = cur.indexOf('select_all');
                if (idx > -1) {
                    cur.splice(idx, 1);
                    $(this).val(cur).trigger('change');
                }
            }
        });

        // ===== Ajouter tâche =====
        $('#btn-save-tache').on('click', function() {
            var name = $('#tache_name').val();
            var date = $('#tache_date').val();
            var user_ids = ($('#tache_users').val() || []).filter(function(v) {
                return v !== 'select_all';
            });

            if (!name || !date || !user_ids.length) {
                alert('Veuillez remplir tous les champs.');
                return;
            }

            $('#btn-save-tache').prop('disabled', true);
            $('#add_tache_result').html('<span class="text-info">⏳ En cours...</span>');

            $.ajax({
                url: '<?php echo $this->Html->url(['controller' => 'taches', 'action' => 'add']); ?>',
                method: 'POST',
                data: {
                    name: name,
                    date_tache: date,
                    user_ids: user_ids
                },
                success: function(res) {
                    $('#btn-save-tache').prop('disabled', false);
                    var r = typeof res === 'string' ? JSON.parse(res) : res;
                    if (r.success) {
                        $('#add_tache_result').html('<span class="text-success">✅ Tâche ajoutée !</span>');
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        $('#add_tache_result').html('<span class="text-danger">❌ ' + r.message + '</span>');
                    }
                },
                error: function() {
                    $('#btn-save-tache').prop('disabled', false);
                    $('#add_tache_result').html('<span class="text-danger">Erreur serveur.</span>');
                }
            });
        });

        // ===== Supprimer tâche =====
        $(document).on('click', '.btn-delete', function() {
            if (!confirm('Supprimer cette tâche ?')) return;
            var id = $(this).data('id');
            var $tr = $(this).closest('tr');
            $.ajax({
                url: '<?php echo $this->Html->url(['controller' => 'taches', 'action' => 'delete']); ?>/' + id,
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
        $('#btn-save-tache-excel').on('click', function() {
            var name = $('#excel_tache_name').val();
            var date = $('#excel_tache_date').val();
            var file = $('#excel_tache_file')[0].files[0];

            if (!name || !date || !file) {
                alert('Veuillez remplir tous les champs.');
                return;
            }

            var fd = new FormData();
            fd.append('name', name);
            fd.append('date_tache', date);
            fd.append('excel_file', file);

            $('#excel_import_result').html('<span class="text-info">⏳ Importation en cours...</span>');
            $('#btn-save-tache-excel').prop('disabled', true);

            $.ajax({
                url: '<?php echo $this->Html->url(['controller' => 'taches', 'action' => 'addFromExcel']); ?>',
                method: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#btn-save-tache-excel').prop('disabled', false);
                    var r = typeof res === 'string' ? JSON.parse(res) : res;
                    if (r.success) {
                        $('#excel_import_result').html('<span class="text-success">✅ ' + r.inserted + ' agent(s) importé(s) !</span>');
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        $('#excel_import_result').html('<span class="text-danger">❌ ' + r.message + '</span>');
                    }
                },
                error: function() {
                    $('#btn-save-tache-excel').prop('disabled', false);
                    $('#excel_import_result').html('<span class="text-danger">Erreur serveur.</span>');
                }
            });
        });

        // ===== Filtre =====
        function applyFilter() {
            var fname = $('#filter_name').val().toLowerCase();
            var fdate = $('#filter_date').val();
            var fagent = $('#filter_agent').val().toLowerCase();
            var visible = 0;

            $('#taches_tbody tr').each(function() {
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

            $('#taches_tbody tr.group-header').each(function() {
                var hasVisible = $(this).nextUntil('.group-header').filter(':visible').length > 0;
                $(this).toggle(hasVisible);
            });

            $('#stat_total').text(visible);
        }

        // APRÈS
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
                ['Mat Client', 'Agent', 'Nom de la tâche', 'Date']
            ];
            $('#taches_tbody tr:visible').each(function() {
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
            XLSX.utils.book_append_sheet(wb, ws, 'Tâches');
            XLSX.writeFile(wb, 'taches_export.xlsx');
        });


        // =========================
        // ✅ DEFAULT DATE (NEW PART)
        // =========================
        function getTodayDate() {
            var today = new Date();
            var yyyy = today.getFullYear();
            var mm = String(today.getMonth() + 1).padStart(2, '0');
            var dd = String(today.getDate()).padStart(2, '0');
            return yyyy + '-' + mm + '-' + dd;
        }

        $('#addTacheModal').on('shown.bs.modal', function() {
            if (!$('#tache_date').val()) {
                $('#tache_date').val(getTodayDate());
            }
        });

        $('#addTacheExcelModal').on('shown.bs.modal', function() {
            if (!$('#excel_tache_date').val()) {
                $('#excel_tache_date').val(getTodayDate());
            }
        });

    });
</script>