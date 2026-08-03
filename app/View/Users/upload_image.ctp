<?php
/* =============================================================
   VIEW : app/View/Users/upload_image.ctp
   Page de chargement massif de photos
   ============================================================= */
?>

<div class="container-fluid" style="max-width:1100px; margin:30px auto; font-family:Arial,sans-serif;">

    <!-- ── TITRE ──────────────────────────────────────────── -->
    <div style="background:#1F4E79; color:#fff; padding:20px 30px; border-radius:8px 8px 0 0;">
        <h2 style="margin:0; font-size:22px;">
            📸 Chargement Massif de Photos
        </h2>
        <p style="margin:5px 0 0; opacity:0.8; font-size:14px;">
            Importez un fichier Excel et un ZIP de photos pour mise à jour automatique
        </p>
    </div>

    <!-- ── FLASH MESSAGES ────────────────────────────────── -->
    <?php echo $this->Session->flash(); ?>
    <?php echo $this->Session->flash('success'); ?>
    <?php echo $this->Session->flash('error'); ?>

    <!-- ── FORMULAIRE ────────────────────────────────────── -->
    <?php if (!$uploaded): ?>
    <div style="background:#fff; border:1px solid #ddd; padding:30px; border-radius:0 0 8px 8px;">

        <?php echo $this->Form->create('User', [
            'url'     => ['action' => 'upload_image'],
            'type'    => 'file',
            'enctype' => 'multipart/form-data',
        ]); ?>

        <div style="display:flex; gap:30px; flex-wrap:wrap;">

            <!-- Excel Upload -->
            <div style="flex:1; min-width:280px; background:#F8F9FA; border:2px dashed #2E75B6; border-radius:8px; padding:25px; text-align:center;">
                <div style="font-size:40px; margin-bottom:10px;">📊</div>
                <h3 style="color:#1F4E79; margin:0 0 8px;">Fichier Excel</h3>
                <p style="color:#666; font-size:13px; margin:0 0 15px;">
                    Fichier liste_complete.xlsx<br>
                    <small>(CIN + MAT PAIE + MAT POINTEUSE)</small>
                </p>
                <?php echo $this->Form->input('User.excel', [
                    'type'   => 'file',
                    'label'  => false,
                    'accept' => '.xlsx,.xls',
                    'style'  => 'width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; background:#fff;',
                ]); ?>
            </div>

            <!-- ZIP Upload -->
            <div style="flex:1; min-width:280px; background:#F8F9FA; border:2px dashed #2E75B6; border-radius:8px; padding:25px; text-align:center;">
                <div style="font-size:40px; margin-bottom:10px;">🗜️</div>
                <h3 style="color:#1F4E79; margin:0 0 8px;">Fichier ZIP de Photos</h3>
                <p style="color:#666; font-size:13px; margin:0 0 15px;">
                    Photos nommées par CIN ou MAT PAIE<br>
                    <small>(ex: AM1428.jpg ou 88234.jpg)</small>
                </p>
                <?php echo $this->Form->input('User.zip', [
                    'type'   => 'file',
                    'label'  => false,
                    'accept' => '.zip',
                    'style'  => 'width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; background:#fff;',
                ]); ?>
            </div>

        </div>

        <!-- Note explicative -->
        <div style="background:#FFF3CD; border:1px solid #FFEEBA; border-radius:6px; padding:15px; margin:20px 0;">
            <strong>📋 Instructions :</strong>
            <ol style="margin:8px 0 0; padding-left:20px; font-size:13px; color:#555;">
                <li>Sélectionnez le fichier Excel <strong>liste_complete.xlsx</strong> contenant CIN, MAT PAIE et MAT POINTEUSE</li>
                <li>Sélectionnez un fichier ZIP contenant les photos (nommées par CIN ou MAT PAIE)</li>
                <li>Cliquez sur <strong>Lancer</strong> — les photos seront renommées, sauvegardées et synchronisées avec ZKBio</li>
            </ol>
        </div>

        <!-- Bouton -->
        <div style="text-align:center; margin-top:20px;">
            <?php echo $this->Form->submit('🚀 Lancer le traitement', [
                'style' => 'background:#1F4E79; color:#fff; border:none; padding:14px 40px; font-size:16px; border-radius:6px; cursor:pointer;',
            ]); ?>
        </div>

        <?php echo $this->Form->end(); ?>
    </div>

    <?php else: ?>

    <!-- ── RÉSULTATS ──────────────────────────────────────── -->
    <div style="background:#fff; border:1px solid #ddd; padding:30px; border-radius:0 0 8px 8px;">

        <!-- Stats résumé -->
        <div style="display:flex; gap:15px; flex-wrap:wrap; margin-bottom:25px;">
            <div style="flex:1; min-width:140px; background:#D4EDDA; border:1px solid #C3E6CB; border-radius:8px; padding:15px; text-align:center;">
                <div style="font-size:28px; font-weight:bold; color:#155724;"><?php echo $stats['success']; ?></div>
                <div style="font-size:13px; color:#155724;">✅ Succès</div>
            </div>
            <div style="flex:1; min-width:140px; background:#FFF3CD; border:1px solid #FFEEBA; border-radius:8px; padding:15px; text-align:center;">
                <div style="font-size:28px; font-weight:bold; color:#856404;"><?php echo $stats['skipped']; ?></div>
                <div style="font-size:13px; color:#856404;">⏭️ Ignorés</div>
            </div>
            <div style="flex:1; min-width:140px; background:#F8D7DA; border:1px solid #F5C6CB; border-radius:8px; padding:15px; text-align:center;">
                <div style="font-size:28px; font-weight:bold; color:#721C24;"><?php echo $stats['error']; ?></div>
                <div style="font-size:13px; color:#721C24;">❌ Erreurs</div>
            </div>
            <div style="flex:1; min-width:140px; background:#D1ECF1; border:1px solid #BEE5EB; border-radius:8px; padding:15px; text-align:center;">
                <div style="font-size:28px; font-weight:bold; color:#0C5460;"><?php echo $stats['zk_ok']; ?></div>
                <div style="font-size:13px; color:#0C5460;">🟢 ZKBio OK</div>
            </div>
            <div style="flex:1; min-width:140px; background:#F8D7DA; border:1px solid #F5C6CB; border-radius:8px; padding:15px; text-align:center;">
                <div style="font-size:28px; font-weight:bold; color:#721C24;"><?php echo $stats['zk_fail']; ?></div>
                <div style="font-size:13px; color:#721C24;">🔴 ZKBio Erreur</div>
            </div>
        </div>

        <!-- Tableau des résultats -->
        <?php if (!empty($results)): ?>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:13px;">
                <thead>
                    <tr style="background:#1F4E79; color:#fff;">
                        <th style="padding:10px 12px; text-align:left;">#</th>
                        <th style="padding:10px 12px; text-align:left;">Photo originale</th>
                        <th style="padding:10px 12px; text-align:left;">MAT Pointeuse</th>
                        <th style="padding:10px 12px; text-align:left;">Nom complet</th>
                        <th style="padding:10px 12px; text-align:center;">Statut</th>
                        <th style="padding:10px 12px; text-align:center;">MySQL</th>
                        <th style="padding:10px 12px; text-align:center;">ZKBio</th>
                        <th style="padding:10px 12px; text-align:left;">Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $i => $r): ?>
                    <?php
                        $rowBg = ($i % 2 === 0) ? '#fff' : '#F8F9FA';
                        if ($r['status'] === 'error')   $rowBg = '#FFF5F5';
                        if ($r['status'] === 'skipped') $rowBg = '#FFFBF0';
                    ?>
                    <tr style="background:<?php echo $rowBg; ?>; border-bottom:1px solid #eee;">
                        <td style="padding:8px 12px; color:#999;"><?php echo $i + 1; ?></td>
                        <td style="padding:8px 12px; font-family:monospace;"><?php echo h($r['original']); ?></td>
                        <td style="padding:8px 12px; font-weight:bold; color:#1F4E79;"><?php echo h($r['mat_pointeuse']); ?></td>
                        <td style="padding:8px 12px;"><?php echo h($r['nom']); ?></td>
                        <td style="padding:8px 12px; text-align:center;">
                            <?php if ($r['status'] === 'success'): ?>
                                <span style="background:#D4EDDA; color:#155724; padding:3px 10px; border-radius:12px; font-size:11px;">✅ OK</span>
                            <?php elseif ($r['status'] === 'skipped'): ?>
                                <span style="background:#FFF3CD; color:#856404; padding:3px 10px; border-radius:12px; font-size:11px;">⏭️ Ignoré</span>
                            <?php else: ?>
                                <span style="background:#F8D7DA; color:#721C24; padding:3px 10px; border-radius:12px; font-size:11px;">❌ Erreur</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:8px 12px; text-align:center; font-size:12px; color:#555;"><?php echo h($r['db']); ?></td>
                        <td style="padding:8px 12px; text-align:center; font-size:12px;">
                            <?php if ($r['zk'] === 'OK'): ?>
                                <span style="color:#155724;">🟢 OK</span>
                            <?php elseif (!empty($r['zk'])): ?>
                                <span style="color:#721C24;">🔴 <?php echo h(substr($r['zk'], 0, 30)); ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:8px 12px; font-size:12px; color:#666;"><?php echo h($r['message']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Bouton retour -->
        <div style="text-align:center; margin-top:25px;">
            <?php echo $this->Html->link('⬅️ Nouveau chargement', ['action' => 'upload_image'], [
                'style' => 'background:#1F4E79; color:#fff; padding:12px 30px; border-radius:6px; text-decoration:none; font-size:15px; display:inline-block;'
            ]); ?>
        </div>

    </div>
    <?php endif; ?>

</div>
