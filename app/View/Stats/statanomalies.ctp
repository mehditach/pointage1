<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<style>
    table { font-size: 11px; }
    .filter-panel { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
    .ptg-badge { display: inline-block; padding: 2px 6px; border-radius: 4px; margin: 1px; font-size: 10px; }
    .ptg-entree  { background: #28a745; color: #fff; }
    .ptg-sortie  { background: #dc3545; color: #fff; }
    .ptg-dynamic { background: #6c757d; color: #fff; }
</style>

<div class="row align-items-center mb-3">
    <div class="col-md-6">
        <h3><?php echo h($title); ?></h3>
    </div>
    <div class="col-md-6 d-flex justify-content-end">
        <button class="btn btn-primary" data-toggle="collapse" data-target="#filterPanel">Filtrer</button>
    </div>
</div>
<!-- CONDITION ANOMALIE -->
<div class="mb-3">
    <div class="alert alert-info" style="font-size:12px;">
        <strong>ℹ️ Condition d'anomalie :</strong> 
        Employé ayant des pointages sur une journée <strong>mais sans calcul généré</strong> pour ce jour.
        Causes possibles : entrée ou sortie manquante, pointage hors fenêtre horaire (J: 05h→13h entrée / 17h→23h sortie — N: 17h→23h entrée / 00h→12h sortie), ou absence de planning.
    </div>
</div> 

<!-- FILTER -->
<div class="collapse mb-3" id="filterPanel">
    <div class="filter-panel">
        <?php echo $this->Form->create(null, ['url' => ['controller' => 'stats', 'action' => 'statanomalies'], 'type' => 'post']); ?>
        <div class="form-row align-items-end">
            <div class="col-md-4 mb-2">
                <label class="small font-weight-bold">Période</label>
                <input type="text" name="daterange" class="form-control form-control-sm"
                    value="<?php echo h($date_debut) . ' / ' . h($date_fin); ?>">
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
    <span style="background:#e74c3c;color:#fff;padding:4px 12px;border-radius:4px;font-size:13px;">
        <?php echo count($anomalies); ?> anomalie(s) détectée(s)
    </span>
</div>

<!-- TABLE -->
<div class="table-responsive">
    <table class="table table-bordered table-striped text-center" style="font-size:11px">
        <thead class="thead-dark">
            <tr>
                <th>Date</th>
                <th>MAT</th>
                <th>Mat Client</th>
                <th>Nom & Prénom</th>
                <th>Société</th>
                <th>Chantier</th>
                <th>Section</th>
                <th>Service</th>
                <th>Fonction</th>
                <th>Nb pointages</th>
                <th>Détail pointages</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($anomalies)): ?>
                <tr>
                    <td colspan="11" class="text-center text-success font-weight-bold">
                        ✅ Aucune anomalie détectée.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($anomalies as $a): ?>
                <tr>
                    <td><strong><?php echo date('d/m/Y', strtotime($a['date'])); ?></strong></td>
                    <td><?php echo h($a['User']['mat']); ?></td>
                    <td><?php echo h($a['User']['mat_client']); ?></td>
                    <td>
                        <?php echo $this->Html->link(
                            h($a['User']['name']),
                            ['controller' => 'users', 'action' => 'view', $a['User']['id'], $date_debut, $date_fin]
                        ); ?>
                    </td>
                    <td><?php echo !empty($a['Societe']['nom'])      ? h($a['Societe']['nom'])      : '-'; ?></td>
                    <td><?php echo !empty($a['Chantier']['nom'])     ? h($a['Chantier']['nom'])     : '-'; ?></td>
                    <td><?php echo !empty($a['Section']['name'])     ? h($a['Section']['name'])     : '-'; ?></td>
                    <td><?php echo !empty($a['Departement']['name']) ? h($a['Departement']['name']) : '-'; ?></td>
                    <td><?php echo !empty($a['Poste']['poste'])      ? h($a['Poste']['poste'])      : '-'; ?></td>
                    <td>
                        <span style="background:<?php echo ($a['nb_pointages'] % 2 !== 0) ? '#e74c3c' : '#f39c12'; ?>;color:#fff;padding:2px 8px;border-radius:4px;">
                            <?php echo $a['nb_pointages']; ?>
                        </span>
                    </td>
                    <td style="text-align:left;">
                        <?php foreach ($a['pointages'] as $p):
                            $time = date('H:i', strtotime($p['date']));
                            $etat = (int)$p['etat'];
                            if ($etat === 1)       $class = 'ptg-entree';
                            elseif ($etat === 0)   $class = 'ptg-sortie';
                            else                   $class = 'ptg-dynamic';
                            $label = $etat === 1 ? 'E' : ($etat === 0 ? 'S' : 'D');
                        ?>
                            <span class="ptg-badge <?php echo $class; ?>">
                                <?php echo $label . ' ' . $time; ?>
                            </span>
                        <?php endforeach; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>