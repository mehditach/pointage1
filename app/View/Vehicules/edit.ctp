<style type="text/css">
  .info-header {
    padding: 10px;
  }

  .info-body {
    padding: 10px;
  }

  .form-group {
    position: relative;
    margin-bottom: 25px;
  }
.actif-center {
  text-align: center;
}

.actif-label {
  position: static !important;
  display: block;
  margin-bottom: 8px;
  font-weight: 700;
  color: #1981da;
  font-size: 12px;
}

.actif-checkbox {
  display: flex;
  justify-content: center;
}
.btn-footer {
  display: flex;
  justify-content: center;
  gap: 15px; /* space between buttons */
}

.footer-btn {
  min-width: 150px; /* same width */
  padding: 10px 0;
}

  .form-group label {
    position: absolute;
    top: -8px;
    left: 20px;
    background: white;
    padding: 0 3px;
    color: #1981da;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    font-family: raleway;
  }

  .form-control {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
  }

  .m-b-25 {
    margin-bottom: 25px;
  }

  input[type="checkbox"] {
    width: auto;
    height: auto;
    margin-right: 5px;
  }

  .btn-default {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
  }

  .btn-default:hover {
    background-color: #5a6268;
    border-color: #545b62;
  }
</style>

<div class="row m-t-25">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header"><strong>Modifier le véhicule</strong></div>

      <div class="card-body">
        <?php 
        echo $this->Form->create('Vehicule', array(
            'inputDefaults' => array(
                'div' => false,
                'label' => array('class' => 'control-label'),
                'class' => 'form-control'
            )
        ));
                echo $this->Form->input('id', array('type' => 'hidden'));

        ?>
        <div class="row">
          <!-- ======================= Informations Véhicule ======================= -->
          <div class="col-md-12 all-card">
            <div class="info-header">
              <h3>Informations Véhicule</h3>
            </div>
            <div class="info-body">
              <div class="row">
                
                <!-- First Row -->
                <div class="col-md-3 m-b-25">
                  <div class="form-group">
                    <?php echo $this->Form->input('matricule', [
                      'class' => 'form-control',
                      'label' => 'Matricule',
                      'placeholder' => 'Ex : 12345-A-6',
                      'div' => false
                    ]); ?>
                  </div>
                </div>

                <div class="col-md-3 m-b-25">
                  <div class="form-group">
                    <?php echo $this->Form->input('marque', [
                      'class' => 'form-control',
                      'label' => 'Marque',
                      'placeholder' => 'Ex : Dacia',
                      'div' => false
                    ]); ?>
                  </div>
                </div>

                <div class="col-md-3 m-b-25">
                  <div class="form-group">
                    <?php echo $this->Form->input('modele', [
                      'class' => 'form-control',
                      'label' => 'Modèle',
                      'placeholder' => 'Ex : Logan',
                      'div' => false
                    ]); ?>
                  </div>
                </div>

                <div class="col-md-3 m-b-25">
                  <div class="form-group">
                    <?php echo $this->Form->input('couleur', [
                      'class' => 'form-control',
                      'label' => 'Couleur',
                      'placeholder' => 'Ex : Blanc',
                      'div' => false
                    ]); ?>
                  </div>
                </div>

                <!-- Second Row -->
                <div class="col-md-3 m-b-25">
                  <div class="form-group">
                    <?php echo $this->Form->input('type', [
                      'class' => 'form-control',
                      'label' => 'Type',
                      'placeholder' => 'Ex : Voiture / Moto / Camion',
                      'div' => false
                    ]); ?>
                  </div>
                </div>

                <div class="col-md-3 m-b-25">
                  <div class="form-group">
                     <?php 
                    if(isset($users)) {
                      echo $this->Form->input('user_id', [
                        'options' => $users,
                        'empty' => '',
                        'label' => 'Utilisateur (Optionnel)',
                        'class' => 'form-control user-global',
                        'div' => false
                      ]);
                    }
                    ?>
                    
                  </div>
                </div>

               <div class="col-md-3 m-b-25">
  <div class="form-group actif-center">
    <label class="actif-label">Actif</label>

    <div class="actif-checkbox">
      <?php echo $this->Form->input('active', [
        'type' => 'checkbox',
        'label' => false,
        'div' => false
      ]); ?>
    </div>
  </div>
</div>


              </div>
            </div>
          </div>
        </div><!-- /.row -->
      </div><!-- /.card-body -->

     <div class="card-footer text-center btn-footer">
    <?php
    echo $this->Form->end([
        'label' => 'Mettre à jour',
        'class' => 'btn btn-success footer-btn'
    ]);

    echo $this->Html->link(
        'Retour',
        ['action' => 'index'],
        ['class' => 'btn btn-default footer-btn']
    );
    ?>
</div>

    </div>
  </div>
</div>