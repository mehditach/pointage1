<div class="container mt-3">
    <?php foreach ($anomalies as $user => $rows): 
        if (empty($rows)) {
            continue; // Skip users with no anomalies
        }
        ?>
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-primary text-white">
                <strong>Anomalie <?= h($user) ?></strong>
            </div>
            <div class="card-body">
                <?php foreach ($rows as $r): ?>
                    <?php $p = $r['Pointage']; ?>
                    <div class="border-bottom pb-2 mb-2">
                        <p><strong>Voir : </strong> <?php
                            $timestamp = strtotime($p['date']);

                            // Calcul de 2 jours avant et 2 jours après
                            $startDate = date('Y-m-d', strtotime('-2 days', $timestamp));
                            $endDate   = date('Y-m-d', strtotime('+2 days', $timestamp));
                            echo $this->Html->link($p['date'], ['controller' => 'users', 'action' => 'view', $p['user_id'], $startDate, $endDate]
                            ,["target" => "_blank"]); ?>
                        </p>
                        <p><strong>Date :</strong> <?= $p['date']; ?></p>
                        <p><strong>État :</strong> <?= ($p['etat'] == 1) ? 'Entrée' : 'Sortie'; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>