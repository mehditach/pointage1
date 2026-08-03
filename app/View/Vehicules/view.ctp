<?php
/**
 * Vue : Détails d'un véhicule
 * Variable : $vehicule
 */

$v = $vehicule['Vehicule'];
$u = !empty($vehicule['User']) ? $vehicule['User'] : null;
?>

<style type="text/css">
  .detail-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .detail-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
  }

  .detail-header h3 {
    margin: 0;
    color: #333;
    font-size: 22px;
    font-weight: 600;
  }

  .detail-body {
    padding: 30px;
  }

  .info-row {
    display: flex;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
  }

  .info-row:last-child {
    border-bottom: none;
  }

  .info-label {
    flex: 0 0 200px;
    font-weight: 600;
    color: #555;
    font-size: 14px;
  }

  .info-value {
    flex: 1;
    color: #333;
    font-size: 14px;
  }

  .badge-active {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
  }

  .badge-active.yes {
    background: #d4edda;
    color: #155724;
  }

  .badge-active.no {
    background: #f8d7da;
    color: #721c24;
  }

  .detail-footer {
    padding: 20px;
    border-top: 1px solid #e9ecef;
    text-align: right;
    background: #f8f9fa;
  }

  .btn {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    margin-left: 10px;
    transition: all 0.3s ease;
  }

  .btn-warning {
    background: #ffc107;
    color: #333;
  }

  .btn-warning:hover {
    background: #e0a800;
  }

  .btn-danger {
    background: #dc3545;
    color: white;
  }

  .btn-danger:hover {
    background: #c82333;
  }

  .btn-default {
    background: #6c757d;
    color: white;
  }

  .btn-default:hover {
    background: #5a6268;
  }
</style>

<div class="row m-t-25">
  <div class="col-md-12">
    <div class="detail-card">
      <div class="detail-header">
        <h3>Détails du véhicule</h3>
      </div>

      <div class="detail-body">
        
        <div class="info-row">
          <div class="info-label">Matricule</div>
          <div class="info-value"><?php echo h($v['matricule']); ?></div>
        </div>

        <div class="info-row">
          <div class="info-label">Marque</div>
          <div class="info-value"><?php echo h($v['marque']); ?></div>
        </div>

        <div class="info-row">
          <div class="info-label">Modèle</div>
          <div class="info-value"><?php echo h($v['modele']); ?></div>
        </div>

        <div class="info-row">
          <div class="info-label">Couleur</div>
          <div class="info-value"><?php echo h($v['couleur']); ?></div>
        </div>

        <div class="info-row">
          <div class="info-label">Type</div>
          <div class="info-value"><?php echo h($v['type']); ?></div>
        </div>

        <div class="info-row">
          <div class="info-label">Actif</div>
          <div class="info-value">
            <?php 
            $isActive = !empty($v['active']);
            $badgeClass = $isActive ? 'yes' : 'no';
            $badgeText = $isActive ? 'Oui' : 'Non';
            ?>
            <span class="badge-active <?php echo $badgeClass; ?>"><?php echo $badgeText; ?></span>
          </div>
        </div>

        <div class="info-row">
          <div class="info-label">Utilisateur</div>
          <div class="info-value">
            <?php
            if ($u) {
              $nom = !empty($u['nom']) ? $u['nom'] : (!empty($u['name']) ? $u['name'] : $u['id']);
              echo h($nom) . ' <span style="color:#999;">(ID: ' . h($u['id']) . ')</span>';
            } else {
              echo '<span style="color:#999;">Aucun utilisateur assigné</span>';
            }
            ?>
          </div>
        </div>

       

      </div>

      <div class="detail-footer">
        <?php
        echo $this->Html->link('Retour', array('action' => 'index'), array('class' => 'btn btn-default'));
        echo $this->Html->link('Modifier', array('action' => 'edit', $v['id']), array('class' => 'btn btn-warning'));
        echo $this->Form->postLink(
          'Supprimer',
          array('action' => 'delete', $v['id']),
          array('class' => 'btn btn-danger'),
          'Confirmer la suppression de ce véhicule ?'
        );
        ?>
      </div>
    </div>
  </div>
</div>