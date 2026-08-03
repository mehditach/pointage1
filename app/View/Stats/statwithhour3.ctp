<!-- statwithhour3.ctp -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<style>
    table {
        font-size: 11px;
    }

    .badge-danger {
        background: #e74c3c;
        color: #fff;
        padding: 3px 8px;
        border-radius: 4px;
    }

    .badge-warning {
        background: #f39c12;
        color: #fff;
        padding: 3px 8px;
        border-radius: 4px;
    }

    .filter-panel {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }
</style>

<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <h3><?php echo h($title); ?></h3>
    </div>
    <div class="col-md-6 d-flex justify-content-end">
        <button class="btn btn-primary" data-toggle="collapse" data-target="#filterPanel">
            Filtrer
        </button>
    </div>
</div>

<!-- FILTER -->
<div class="collapse mb-3" id="filterPanel">
    <div class="filter-panel">
        <?php echo $this->Form->create(null, ['url' => ['controller' => 'stats', 'action' => 'statwithhour3'], 'type' => 'post']); ?>

        <div class="form-row align-items-end">
            <div class="col-md-4 mb-2">
                <label class="small font-weight-bold">Période</label>
                <input type="text" name="daterange" class="form-control form-control-sm"
                    value="<?php echo h($date_debut) . ' / ' . h($date_fin); ?>"
                    placeholder="YYYY-MM-DD / YYYY-MM-DD">
            </div>
            <div class="col-md-2 mb-2">
                <label class="small font-weight-bold">Minimum repos</label>
                <input type="number" name="min_repos" class="form-control form-control-sm"
                    value="<?php echo h($min_repos); ?>" min="1" max="30">
            </div>
            <div class="col-md-2 mb-2">
                <button type="submit" class="btn btn-primary btn-sm">Appliquer</button>
            </div>
        </div>
        <?php echo $this->Form->end(); ?>
    </div>
</div>

<!-- TOTAL -->
<div class="mb-3">
    <span class="badge badge-danger" style="font-size:13px;">
        <?php echo count($usersView); ?> employé(s) en anomalie
    </span>
</div>

<!-- TABLE -->
<div class="table-responsive">
    <table class="table table-bordered table-striped text-center" id="exemple">
        <thead class="thead-dark">
            <tr>
                <th>MAT</th>
                <th>Mat Client</th>
                <th>Nom & Prénom</th>
                <th>Société</th>
                <th>Chantier</th>
                <th>Section</th>
                <th>Service</th>
                <th>Fonction</th>
                <th>Jours travaillés</th>
                <th>Jours repos</th>
                <th>Repos manquants</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($usersView)): ?>
                <tr>
                    <td colspan="11" class="text-center text-success font-weight-bold">
                        ✅ Aucune anomalie détectée — tous les employés ont au moins <?php echo $min_repos; ?> jours de repos.
                    </td>
                </tr>
            <?php else: ?>
                <?php
                $prevGroup = null;
                foreach ($usersView as $u):
                    $curGroup = implode(' › ', array_filter([
                        !empty($u['Societe']['nom'])      ? $u['Societe']['nom']      : null,
                        !empty($u['Chantier']['nom'])     ? $u['Chantier']['nom']     : null,
                        !empty($u['Section']['name'])     ? $u['Section']['name']     : null,
                    ]));

                    if ($curGroup !== $prevGroup):
                        $prevGroup = $curGroup;
                ?>
                        <tr style="background:#1a1a2e;color:#fff;font-weight:bold;font-size:11px;">
                            <td colspan="11" style="text-align:left;padding-left:15px;">
                                📁 <?php echo h($curGroup); ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <tr>
                        <td><?php echo h($u['User']['mat']); ?></td>
                        <td><?php echo h($u['User']['mat_client']); ?></td>
                        <td>
                            <?php echo $this->Html->link(
                                h($u['User']['name']),
                                ['controller' => 'users', 'action' => 'view', $u['User']['id'], $date_debut, $date_fin]
                            ); ?>
                        </td>
                        <td><?php echo !empty($u['Societe']['nom'])      ? h($u['Societe']['nom'])      : '-'; ?></td>
                        <td><?php echo !empty($u['Chantier']['nom'])     ? h($u['Chantier']['nom'])     : '-'; ?></td>
                        <td><?php echo !empty($u['Section']['name'])     ? h($u['Section']['name'])     : '-'; ?></td>
                        <td><?php echo !empty($u['Departement']['name']) ? h($u['Departement']['name']) : '-'; ?></td>
                        <td><?php echo !empty($u['Poste']['poste'])      ? h($u['Poste']['poste'])      : '-'; ?></td>
                        <td><?php echo $u['worked_days']; ?></td>
                        <td><?php echo $u['rest_days']; ?></td>
                        <td>
                            <span class="badge-danger">
                                -<?php echo $u['missing_repos']; ?> repos
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>