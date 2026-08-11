<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    table { font-size: 11px; }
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
    .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--multiple {
        min-height: 38px;
        border: 1px solid #ced4da;
        border-radius: 4px;
    }
</style>

<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <h3>⏱️ Heures supplémentaires</h3>
        <div class="text-muted small">
            Période: <strong><?php echo date('d/m/Y', strtotime($date_debut)); ?></strong>
            → <strong><?php echo date('d/m/Y', strtotime($date_fin)); ?></strong>
            (21→20)
        </div>
    </div>
    <div class="col-md-6 d-flex justify-content-end" style="gap:8px;">
        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addHeursupModal">
            ➕ Ajouter
        </button>
        <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#addHeursupExcelModal">
            📥 Ajouter via Excel
        </button>
        <button class="btn btn-success btn-sm" id="btn_export">📊 Export Excel</button>
        <button class="btn btn-outline-secondary btn-sm" data-toggle="collapse" data-target="#filterPanel">🔍 Filtres</button>
    </div>
</div>

<div class="collapse mb-3 show" id="filterPanel">
    <div class="filter-panel">
        <div class="form-row align-items-end">
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold">Date (définit la période 21→20)</label>
                <input type="date" id="filter_date" class="form-control form-control-sm"
                    value="<?php echo h($date); ?>">
            </div>
            <div class="col-md-3 mb-2">
                <label class="small font-weight-bold">Agent</label>
                <input type="text" id="filter_agent" class="form-control form-control-sm" placeholder="Filtrer par agent...">
            </div>
            <div class="col-md-3 mb-2 d-flex align-items-end" style="gap:5px;">
                <button class="btn btn-primary btn-sm" id="btn_filter">Appliquer</button>
                <a href="<?php echo $this->Html->url(['action' => 'index']); ?>" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </div>
    </div>
</div>

<div class="mb-3 d-flex flex-wrap" style="gap:8px;">
    <span style="background:#007bff;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        📋 Total: <strong><?php echo count($heursups); ?></strong>
    </span>
    <span style="background:#2c3e50;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        Σ Heures:
        <strong>
            <?php
            $sum = 0;
            foreach ($heursups as $h) {
                $sum += (float)$h['Heursup']['heures'];
            }
            echo number_format($sum, 2, '.', '');
            ?>
        </strong>
    </span>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped text-center" id="heursups_table">
        <thead class="thead-dark">
            <tr>
                <th>Mat Client</th>
                <th>Agent</th>
                <th>Heures sup</th>
                <th>Période</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="heursups_tbody">
            <?php if (empty($heursups)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Aucune heure supplémentaire pour cette période.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($heursups as $h): ?>
                    <tr data-agent="<?php echo strtolower(h($h['User']['name'] ?? '')); ?>">
                        <td><?php echo h($h['User']['mat_client'] ?? '-'); ?></td>
                        <td><?php echo $this->Html->link(
                            h($h['User']['name'] ?? '-'),
                            ['controller' => 'users', 'action' => 'view', $h['Heursup']['user_id']]
                        ); ?></td>
                        <td><strong><?php echo number_format((float)$h['Heursup']['heures'], 2, '.', ''); ?></strong></td>
                        <td>
                            <?php echo date('d/m/Y', strtotime($h['Heursup']['date_debut'])); ?>
                            →
                            <?php echo date('d/m/Y', strtotime($h['Heursup']['date_fin'])); ?>
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm btn-delete" data-id="<?php echo $h['Heursup']['id']; ?>" title="Supprimer">
                                🗑️
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal add -->
<div class="modal fade" id="addHeursupModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">➕ Ajouter heures_sup</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info" style="font-size:12px;">
                    Les heures sont un <strong>total pour la période 21→20</strong> de la date choisie.
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Date (période 21→20)</label>
                    <input type="date" id="hs_date" class="form-control" value="<?php echo h($date); ?>">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Nombre d'heures</label>
                    <input type="number" step="0.01" min="0" id="hs_heures" class="form-control" placeholder="Ex: 30">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Employé(s)</label>
                    <select id="hs_users" class="form-control js-hs-users" multiple style="width:100%">
                        <option value="select_all">⭐ Sélectionner tout</option>
                        <?php foreach ($users as $id => $name): ?>
                            <option value="<?php echo $id; ?>"><?php echo h($name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="add_hs_result" class="mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="btn-save-hs">✅ Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Excel -->
<div class="modal fade" id="addHeursupExcelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📥 Import Excel heures_sup</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info" style="font-size:12px;">
                    Colonnes: <strong>A = Mat Client</strong>, <strong>B = Heures</strong> (total période).
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Date (période 21→20)</label>
                    <input type="date" id="excel_hs_date" class="form-control" value="<?php echo h($date); ?>">
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Fichier Excel</label>
                    <input type="file" id="excel_hs_file" class="form-control" accept=".xlsx,.xls">
                </div>
                <div id="excel_hs_result" class="mt-2"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-info" id="btn-save-hs-excel">⬆️ Importer</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('.js-hs-users').select2({
        placeholder: 'Choisir employé(s)...',
        dropdownParent: $('#addHeursupModal')
    });

    $('.js-hs-users').on('select2:select', function(e) {
        if (e.params.data.id === 'select_all') {
            var all = [];
            $('#hs_users option').each(function() {
                if ($(this).val() && $(this).val() !== 'select_all') all.push($(this).val());
            });
            $(this).val(all).trigger('change');
        }
    });

    $('#btn_filter').on('click', function() {
        var d = $('#filter_date').val();
        var url = '<?php echo $this->Html->url(['action' => 'index']); ?>';
        if (d) url += '?date=' + encodeURIComponent(d);
        window.location = url;
    });

    $('#filter_agent').on('keyup', function() {
        var q = $(this).val().toLowerCase();
        $('#heursups_tbody tr').each(function() {
            if (!$(this).data('agent') && $(this).find('td').length === 1) return;
            var agent = ($(this).data('agent') || '').toString();
            $(this).toggle(!q || agent.indexOf(q) !== -1);
        });
    });

    $('#btn-save-hs').on('click', function() {
        var heures = $('#hs_heures').val();
        var date = $('#hs_date').val();
        var user_ids = ($('#hs_users').val() || []).filter(function(v) { return v !== 'select_all'; });
        if (!heures || !date || !user_ids.length) {
            $('#add_hs_result').html('<span class="text-danger">Remplir tous les champs.</span>');
            return;
        }
        $('#btn-save-hs').prop('disabled', true);
        $('#add_hs_result').html('<span class="text-info">⏳ En cours...</span>');
        $.ajax({
            url: '<?php echo $this->Html->url(['action' => 'add']); ?>',
            method: 'POST',
            data: { heures: heures, date: date, user_ids: user_ids },
            success: function(r) {
                $('#btn-save-hs').prop('disabled', false);
                r = typeof r === 'string' ? JSON.parse(r) : r;
                if (r.success) {
                    $('#add_hs_result').html('<span class="text-success">✅ Enregistré (' + r.date_debut + ' → ' + r.date_fin + ')</span>');
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    $('#add_hs_result').html('<span class="text-danger">❌ ' + r.message + '</span>');
                }
            },
            error: function() {
                $('#btn-save-hs').prop('disabled', false);
                $('#add_hs_result').html('<span class="text-danger">Erreur serveur.</span>');
            }
        });
    });

    $(document).on('click', '.btn-delete', function() {
        if (!confirm('Supprimer cette ligne ?')) return;
        var id = $(this).data('id');
        $.ajax({
            url: '<?php echo $this->Html->url(['action' => 'delete']); ?>/' + id,
            method: 'POST',
            success: function(r) {
                r = typeof r === 'string' ? JSON.parse(r) : r;
                if (r.success) location.reload();
                else alert(r.message || 'Erreur');
            }
        });
    });

    $('#btn-save-hs-excel').on('click', function() {
        var date = $('#excel_hs_date').val();
        var file = $('#excel_hs_file')[0].files[0];
        if (!date || !file) {
            $('#excel_hs_result').html('<span class="text-danger">Date et fichier requis.</span>');
            return;
        }
        var fd = new FormData();
        fd.append('date', date);
        fd.append('excel_file', file);
        $('#btn-save-hs-excel').prop('disabled', true);
        $('#excel_hs_result').html('<span class="text-info">⏳ Import...</span>');
        $.ajax({
            url: '<?php echo $this->Html->url(['action' => 'addFromExcel']); ?>',
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function(r) {
                $('#btn-save-hs-excel').prop('disabled', false);
                r = typeof r === 'string' ? JSON.parse(r) : r;
                if (r.success) {
                    $('#excel_hs_result').html(
                        '<span class="text-success">✅ Ajoutés: ' + r.inserted +
                        ' | Mis à jour: ' + r.updated +
                        ' | Ignorés: ' + r.skipped +
                        ' | Période: ' + r.date_debut + ' → ' + r.date_fin + '</span>'
                    );
                    setTimeout(function() { location.reload(); }, 1200);
                } else {
                    $('#excel_hs_result').html('<span class="text-danger">❌ ' + r.message + '</span>');
                }
            },
            error: function() {
                $('#btn-save-hs-excel').prop('disabled', false);
                $('#excel_hs_result').html('<span class="text-danger">Erreur serveur.</span>');
            }
        });
    });

    $('#btn_export').on('click', function() {
        var wb = XLSX.utils.book_new();
        var ws_data = [['Mat Client', 'Agent', 'Heures sup', 'Période début', 'Période fin']];
        $('#heursups_tbody tr').each(function() {
            if ($(this).find('td').length < 4) return;
            var cells = $(this).find('td');
            ws_data.push([
                $(cells[0]).text().trim(),
                $(cells[1]).text().trim(),
                $(cells[2]).text().trim(),
                '<?php echo $date_debut; ?>',
                '<?php echo $date_fin; ?>'
            ]);
        });
        var ws = XLSX.utils.aoa_to_sheet(ws_data);
        XLSX.utils.book_append_sheet(wb, ws, 'Heures sup');
        XLSX.writeFile(wb, 'heures_sup_<?php echo $date_debut; ?>_<?php echo $date_fin; ?>.xlsx');
    });
});
</script>
