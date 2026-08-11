<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>

<style>
    table {
        font-size: 11px;
    }

    .statut-sorti {
        background: #28a745;
        color: #fff;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 10px;
        white-space: nowrap;
    }

    .statut-encours {
        background: #ffc107;
        color: #000;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 10px;
        white-space: nowrap;
    }

    .statut-absent {
        background: #dc3545;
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

    .shift-nd {
        background: #e67e22;
        color: #fff;
        padding: 1px 6px;
        border-radius: 3px;
    }
</style>

<!-- Header -->
<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <h3><?php echo h($title); ?></h3>
    </div>
    <div class="col-md-6 d-flex justify-content-end" style="gap:8px;">
        <button class="btn btn-success btn-sm" id="btn_export">📥 Export Excel</button>
        <button class="btn btn-outline-secondary btn-sm" data-toggle="collapse" data-target="#filterPanel">🔍 Filtres</button>
    </div>
</div>

<!-- FILTER -->
<div class="collapse mb-3 <?php echo ($filter_societe || $filter_chantier || $filter_section || $filter_dept || $filter_poste || $filter_shift || $filter_statut || $date != date('Y-m-d')) ? 'show' : ''; ?>" id="filterPanel">
    <div class="filter-panel">
        <form method="post" action="<?php echo $this->Html->url(['controller' => 'stats', 'action' => 'statpresence']); ?>">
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
                        <option value="present" <?php echo ($filter_statut === 'present') ? 'selected' : ''; ?>>🟢 Présents</option>
                        <option value="absent" <?php echo ($filter_statut === 'absent') ? 'selected' : ''; ?>>🔴 Absents</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Par page</label>
                    <select name="per_page" id="filter_per_page" class="form-control form-control-sm">
                        <?php
                        if (!isset($per_page)) $per_page = 50;
                        if (!isset($perPageOptions)) $perPageOptions = [50, 100, 200, 500, 'all'];
                        foreach ($perPageOptions as $opt):
                            $label = ($opt === 'all') ? 'Tous' : $opt;
                        ?>
                            <option value="<?php echo h($opt); ?>" <?php echo ((string)$per_page === (string)$opt) ? 'selected' : ''; ?>><?php echo h($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <input type="hidden" name="page" id="filter_page" value="<?php echo isset($page) ? (int)$page : 1; ?>">
                <div class="col-md-2 mb-2 d-flex align-items-end" style="gap:5px;">
                    <button type="submit" class="btn btn-primary btn-sm" id="apply_filter">Appliquer</button>
                    <a href="<?php echo $this->Html->url(['controller' => 'stats', 'action' => 'statpresence']); ?>" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- STATS -->
<div class="mb-3 d-flex flex-wrap" style="gap:8px;">
    <span style="background:#17a2b8;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        🟢 Présents: <?php echo $total_present; ?>
    </span>
    <span style="background:#dc3545;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        🔴 Absents: <?php echo $total_absent; ?>
    </span>
</div>

<?php
if (!isset($totalUsers)) $totalUsers = count($usersView);
if (!isset($page)) $page = 1;
if (!isset($totalPages)) $totalPages = 1;
if (!isset($per_page)) $per_page = 50;
$isPaged = ($per_page !== 'all');
?>
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap" style="gap:8px;">
    <small class="text-muted">
        <?php
        $from = $isPaged ? (($page - 1) * (int)$per_page + 1) : 1;
        $to = $isPaged ? min($page * (int)$per_page, $totalUsers) : $totalUsers;
        if ($totalUsers === 0) {
            echo '0 ligne';
        } else {
            echo 'Lignes ' . (int)$from . '–' . (int)$to . ' / ' . (int)$totalUsers;
        }
        ?>
    </small>
    <?php if ($isPaged && $totalPages > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link js-goto-page" href="#" data-page="<?php echo max(1, $page - 1); ?>">‹</a>
                </li>
                <?php
                if (empty($paginationItems)) {
                    $paginationItems = range(1, (int)$totalPages);
                }
                foreach ($paginationItems as $p):
                    if ($p === '...'):
                ?>
                    <li class="page-item disabled"><span class="page-link">…</span></li>
                <?php else: ?>
                    <li class="page-item <?php echo ((int)$p === (int)$page) ? 'active' : ''; ?>">
                        <a class="page-link js-goto-page" href="#" data-page="<?php echo (int)$p; ?>"><?php echo (int)$p; ?></a>
                    </li>
                <?php
                    endif;
                endforeach;
                ?>
                <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                    <a class="page-link js-goto-page" href="#" data-page="<?php echo min($totalPages, $page + 1); ?>">›</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php $export_fragment = !empty($export_fragment); ?>
<?php if (!$export_fragment): ?>
<!-- TABLE -->
<div class="table-responsive">
<?php endif; ?>
    <table class="table table-bordered table-striped text-center" id="presence_table" style="font-size:11px">
        <thead class="thead-dark">
            <tr>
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
                <th>Entrée</th>
                <th>Pointeuse entrée</th>
                <th>Sortie</th>
                <th>Pointeuse sortie</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($usersView)): ?>
                <tr>
                    <td colspan="14" class="text-center">Aucune donnée.</td>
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
                        <tr style="background:#1a1a2e;color:#fff;font-weight:bold;font-size:11px;">
                            <td colspan="14" style="text-align:left;padding-left:15px;">
                                📁 <?php echo h($curGroup); ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td>
                            <?php if ($u['statut'] === 'sorti'): ?>
                                <span class="statut-sorti">🟢 Sorti</span>
                            <?php elseif ($u['statut'] === 'encours'): ?>
                                <span class="statut-encours">🟡 En cours</span>
                            <?php else: ?>
                                <span class="statut-absent">🔴 Absent</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo h($u['User']['mat']); ?></td>
                        <td><?php echo h($u['User']['mat_client']); ?></td>
                        <td>
                            <?php
                            $name = $u['User']['name'];

                            if (empty($name)) {
                                $name = $u['User']['nom'] . ' ' . $u['User']['prenom'];
                            }

                            echo $this->Html->link(h($name), [
                                'controller' => 'users',
                                'action' => 'view',
                                $u['User']['id']
                            ]);
                            ?>
                        </td>
                        <td><?php echo !empty($u['Societe']['nom'])      ? h($u['Societe']['nom'])      : '-'; ?></td>
                        <td><?php echo !empty($u['Chantier']['nom'])     ? h($u['Chantier']['nom'])     : '-'; ?></td>
                        <td><?php echo !empty($u['Section']['name'])     ? h($u['Section']['name'])     : '-'; ?></td>
                        <td><?php echo !empty($u['Departement']['name']) ? h($u['Departement']['name']) : '-'; ?></td>
                        <td><?php echo !empty($u['Poste']['poste'])      ? h($u['Poste']['poste'])      : '-'; ?></td>
                        <td>
                            <?php if (!empty($u['shift'])): ?>
                                <span class="shift-<?php echo strtolower($u['shift']); ?>"><?php echo $u['shift']; ?></span>
                                <?php else: ?>-<?php endif; ?>
                        </td>
                        <td><?php echo $u['entree'] ?? '-'; ?></td>
                        <td style="font-size:10px;"><?php echo $u['pointeuse_entree'] ?? '-'; ?></td>
                        <td><?php echo $u['sortie'] ?? '-'; ?></td>
                        <td style="font-size:10px;"><?php echo $u['pointeuse_sortie'] ?? '-'; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
<?php if (!$export_fragment): ?>
</div>

<script>
    $(document).ready(function() {
        var exportUrl = <?php echo json_encode($this->Html->url(['controller' => 'stats', 'action' => 'statpresence'])); ?>;

        function submitFilters(opts) {
            opts = opts || {};
            if (opts.page != null) $('#filter_page').val(opts.page);
            if (opts.per_page != null) $('#filter_per_page').val(opts.per_page);
            $('#filterPanel form').submit();
        }

        $('#apply_filter').on('click', function(e) {
            e.preventDefault();
            submitFilters({ page: 1 });
        });

        $('#filter_per_page').on('change', function() {
            submitFilters({ page: 1, per_page: $(this).val() });
        });

        $(document).on('click', '.js-goto-page', function(e) {
            e.preventDefault();
            if ($(this).parent().hasClass('disabled') || $(this).parent().hasClass('active')) return;
            submitFilters({ page: $(this).data('page') });
        });

        function doExcelExport($table) {
            var wb = XLSX.utils.book_new();
            var ws_data = [];
            ws_data.push(['Statut', 'MAT', 'Mat Client', 'Nom & Prénom', 'Société', 'Chantier', 'Section', 'Service', 'Fonction', 'Shift', 'Entrée', 'Pointeuse entrée', 'Sortie', 'Pointeuse sortie']);
            $table.find('tbody tr').each(function() {
                var row = [];
                var isGroup = $(this).find('td').length === 1;
                if (isGroup) return;
                $(this).find('td').each(function() {
                    row.push($(this).text().trim());
                });
                if (row.length > 1) ws_data.push(row);
            });
            var ws = XLSX.utils.aoa_to_sheet(ws_data);
            XLSX.utils.book_append_sheet(wb, ws, 'Présence');
            XLSX.writeFile(wb, 'rapport_presence_<?php echo $date; ?>.xlsx');
        }

        $('#btn_export').on('click', function() {
            var $btn = $(this);
            $btn.prop('disabled', true).text('⏳ Export...');
            var data = $('#filterPanel form').serializeArray().filter(function(item) {
                return item.name !== 'per_page' && item.name !== 'page' && item.name !== 'export_fragment' && item.name !== 'auto_export';
            });
            data.push({ name: 'per_page', value: 'all' });
            data.push({ name: 'page', value: '1' });
            data.push({ name: 'export_fragment', value: '1' });

            $.ajax({
                url: exportUrl,
                type: 'POST',
                data: data
            }).done(function(html) {
                var $table = $('<div>').html(html).find('#presence_table');
                if (!$table.length) {
                    alert('Table export introuvable');
                    return;
                }
                doExcelExport($table);
            }).fail(function() {
                alert('Erreur export Excel');
            }).always(function() {
                $btn.prop('disabled', false).text('📥 Export Excel');
            });
        });
    });
</script>
<?php endif; ?>