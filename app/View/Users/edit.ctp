<style type="text/css">
  .info-header {
    padding: 10px;
  }

  .info-body {
    padding: 10px;
  }

  label {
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

  .m-b-25 {
    margin-bottom: 10px;
  }

  #message {
    display: none;
    background: #f1f1f1;
    color: #000;
    position: relative;
    padding: 20px;
    margin-top: 10px;
  }

  .observation {
    font-size: 10px;
    font-weight: 700;
  }

  #message p {
    font-size: 10px;
  }

  .valid {
    color: rgb(3, 184, 190);
  }

  .invalid {
    color: red;
  }
</style>

<div class="row m-t-25">
  <div class="col-md-12">
    <div class="card ">
      <div class="card-header"><strong>Modifier Utilisateur</strong></div>

      <div class="card-body">
        <?php echo $this->Form->create('User', ['type' => 'file', 'onsubmit' => 'return validateForm()']); ?> <div class="row">
          <!-- ======================= Info Personnel ======================= -->
          <div class="col-md-12 all-card mb_30" style="border-bottom:1px solid #ebebeb;">
            <div class="info-header">
              <h3>Info Personnel</h3>
            </div>

            <?php
            echo $this->Form->input('id', ['label' => false, 'class' => 'form-control', 'placeholder' => 'id', 'div' => ['class' => 'col-md-6 m-b-25']]);

            $photo = !empty($this->request->data['User']['photo'])
              ? $this->request->data['User']['photo']
              : 'default.jpg';
            echo $this->Form->input('photo', [
              'type' => 'file',
              'id' => 'photoInput',
              'accept' => 'image/*',
              'style' => 'display:none',
              'label' => false
            ]);
            ?>
            <div class="info-body">
              <div class="row">

                <!-- PHOTO COLUMN -->
                <div class="col-md-3 m-b-25 text-center">
                  <img
                    id="photoPreview"
                    src="<?= $this->Html->url('/photos/' . $photo); ?>"
                    alt="Photo"
                    style="width:150px;height:150px;object-fit:cover;border-radius:8px;border:1px solid #ddd;cursor:pointer;"
                    onclick="document.getElementById('photoInput').click();">
                  <p style="font-size:12px;color:#666;margin-top:5px;">
                    Cliquer pour changer la photo
                  </p>
                </div>


                <!-- FORM COLUMN -->
                <div class="col-md-9">
                  <div class="row">

                    <!-- LINE 1 -->
                    <div class="col-md-4 m-b-25">
                      <?php echo $this->Form->input('nom', [
                        'class' => 'form-control',
                        'label' => 'Nom',
                        'required' => true
                      ]); ?>
                    </div>

                    <div class="col-md-4 m-b-25">
                      <?php echo $this->Form->input('prenom', [
                        'class' => 'form-control',
                        'label' => 'Prénom',
                        'required' => true
                      ]); ?>
                    </div>

                    <div class="col-md-4 m-b-25">
                      <label for="UserDateNaissance">Date de naissance</label>
                      <input
                        type="date"
                        class="form-control"
                        id="UserDateNaissance"
                        name="data[User][date_naissance]"
                        value="<?= !empty($this->request->data['User']['date_naissance'])
                                  ? date('Y-m-d', strtotime($this->request->data['User']['date_naissance']))
                                  : '' ?>"
                        autocomplete="off"
                        onkeydown="return false"
                        onpaste="return false" />
                    </div>


                    <!-- LINE 2 -->
                    <div class="col-md-4 m-b-25">
                      <?php
                      $situation = [
                        "Celibataire" => "Célibataire",
                        "Marie" => "Marié(e)",
                        "Veuf" => "Veuf(ve)",
                        "Divorce" => "Divorcé(e)"
                      ];
                      echo $this->Form->input('situation_familiale', [
                        'options' => $situation,
                        'label' => 'État civil',
                        'class' => 'form-control'
                      ]);
                      ?>
                    </div>

                    <div class="col-md-4 m-b-25">
                      <?php echo $this->Form->input('CIN', ['class' => 'form-control']); ?>
                    </div>

                    <div class="col-md-4 m-b-25">
                      <?php echo $this->Form->input('tel', ['class' => 'form-control', 'label' => 'N° Téléphone']); ?>
                    </div>

                  </div>
                </div>

              </div>
            </div>
          </div>


          <!-- ======================= Info Professionnel ======================= -->
          <div class="col-md-12 all-card">
            <div class="info-header">
              <h3>Info Professionnel</h3>
            </div>
            <div class="info-body">
              <div class="row">
                <?php
                echo $this->Form->input('mat', [
                  'class' => 'form-control',
                  'label' => 'Matricule pointeuse',

                  'readonly' => true,
                  'div' => ['class' => 'col-md-3 m-b-25']
                ]);
                echo $this->Form->input('mat_client', ['class' => 'form-control', 'label' => 'Matricule PAIE', 'div' => ['class' => 'col-md-3 m-b-25']]);
                echo $this->Form->input('badge', ['class' => 'form-control', 'type' => 'number', 'label' => 'Numéro de carte', 'div' => ['class' => 'col-md-3 m-b-25']]);

                echo $this->Form->input('CNSS', ['class' => 'form-control', 'div' => ['class' => 'col-md-3 m-b-25']]);

                echo $this->Form->input('societe_id', [
                  'label' => 'Société',
                  'options' => $societes,
                  'empty' => '-- Choisir une société --',
                  'class' => 'form-control',
                  'id' => 'UserSocieteId',
                  'div' => ['class' => 'col-md-3 m-b-25']
                ]);

                echo $this->Form->input('chantier_id', [
                  'label' => 'Chantier',
                  'options' => !empty($chantiers) ? $chantiers : [],
                  'empty' => '-- Choisir un chantier --',
                  'class' => 'form-control',
                  'id' => 'UserChantierId',
                  'div' => ['class' => 'col-md-3 m-b-25']
                ]);

                echo $this->Form->input('section_id', [
                  'label' => 'Section',
                  'options' => $sections,
                  'empty' => '-- Choisir une section --',
                  'class' => 'form-control',
                  'div' => ['class' => 'col-md-3 m-b-25']
                ]);

                echo $this->Form->input('departement_id', ["options" => $departements, "label" => "Service", 'class' => 'form-control', 'div' => ['class' => 'col-md-3 m-b-25']]);

                echo $this->Form->input('bus_id', [
                  'label' => 'Bus',
                  'options' => $buses,
                  'empty' => '-- Choisir un bus --',
                  'class' => 'form-control',
                  'div' => ['class' => 'col-md-3 m-b-25']
                ]);

                echo $this->Form->input('poste_id', [
                  'label' => 'Poste occupé',
                  'options' => $postes,
                  'empty' => '-- Choisir un poste --',
                  'class' => 'form-control',
                  'div' => ['class' => 'col-md-3 m-b-25']
                ]);


                echo $this->Form->input('categorie_id', [
                  'label' => 'Catégorie',
                  'options' => $categories,
                  'empty' => '-- Choisir une catégorie --',
                  'class' => 'form-control',
                  'div' => ['class' => 'col-md-3 m-b-25']
                ]);

                $typesContrat = ["CDI" => "CDI", "CDD" => "CDD", "CC" => "CC", "ANAPEC" => "ANAPEC"];
                echo $this->Form->input('type_contrat', ["options" => $typesContrat, "label" => "Type Contrat ", 'class' => 'form-control', 'div' => ['class' => 'col-md-3 m-b-25']]);

                if (AuthComponent::user('type') != "Admin")
                  $types = ["Employee" => "Employee"];
                else
                  $types = ["Employee" => "Employee", "Supervisor" => "Supervisor", "Admin" => "Admin"];

                echo $this->Form->input('type', ["options" => $types, 'class' => 'form-control', 'disabled' => true, 'div' => ['class' => 'col-md-3 m-b-25']]);

                // ✅ ADD THESE
                echo $this->Form->input('resp1', ['class' => 'form-control', 'label' => 'Resp 1', 'div' => ['class' => 'col-md-3 m-b-25']]);
                echo $this->Form->input('resp2', ['class' => 'form-control', 'label' => 'Resp 2', 'div' => ['class' => 'col-md-3 m-b-25']]);

                $ouiNon = ['oui' => 'Oui', 'non' => 'Non'];
                echo $this->Form->input('base_vie', ['options' => $ouiNon, 'empty' => '-- Choisir --', 'label' => 'Base vie', 'class' => 'form-control', 'div' => ['class' => 'col-md-3 m-b-25']]);
                echo $this->Form->input('transport', ['options' => $ouiNon, 'empty' => '-- Choisir --', 'label' => 'Transport', 'class' => 'form-control', 'div' => ['class' => 'col-md-3 m-b-25']]);
                echo $this->Form->input('loyer', ['options' => $ouiNon, 'empty' => '-- Choisir --', 'label' => 'Loyer', 'class' => 'form-control', 'div' => ['class' => 'col-md-3 m-b-25']]);
                echo $this->Form->input('id_level', ["options" => $levels, "label" => "Niveau d’accès", 'class' => 'form-control', 'div' => ['class' => 'col-md-3 m-b-25']]);

                ?>

                <!-- Date d'embauche — input natif -->
                <div class="col-md-3 m-b-25">
                  <label for="UserDateEmboche">Date d’entrée en fonction</label>
                  <input
                    type="date"
                    class="form-control"
                    id="UserDateEmboche"
                    name="data[User][date_emboche]"
                    value="<?= !empty($this->request->data['User']['date_emboche'])
                              ? date('Y-m-d', strtotime($this->request->data['User']['date_emboche']))
                              : '' ?>"
                    autocomplete="off"
                    onkeydown="return false"
                    onpaste="return false" />
                </div>


                <!-- Date fin contrat — input natif -->
                <div class="col-md-3 m-b-25">
                  <label for="UserDateFincontrat">Date d’expiration du contrat</label>
                  <input
                    type="date"
                    class="form-control"
                    id="UserDateFincontrat"
                    name="data[User][date_fin_emboche]"
                    value="<?= !empty($this->request->data['User']['date_fin_emboche'])
                              ? date('Y-m-d', strtotime($this->request->data['User']['date_fin_emboche']))
                              : '' ?>"
                    autocomplete="off"
                    onkeydown="return false"
                    onpaste="return false" />
                </div>


                <?php
                echo $this->Form->input('NIVEAU_SCOLAIRE', ['class' => 'form-control', 'label' => 'Niveau d’instruction', 'div' => ['class' => 'col-md-3 m-b-25']]);

                echo $this->Form->input('username', [
                  'class' => 'form-control',
                  'label' => 'Identifiant de connexion / E-mail',
                  'div' => ['class' => 'col-md-3 m-b-25'],
                  'required' => false
                ]);
                ?>
                <div class="col-md-3 m-b-25">
                  <?php
                  echo $this->Form->input('password', [
                    "value" => "",
                    'class' => 'form-control passwordClass',
                    "autocomplete" => "false",
                    'label' => 'Mot de passe',
                    'required' => false
                  ]);
                  ?>
                  <div id="message">
                    <span class="observation"><b>Le mot de passe doit contenir les éléments suivants:</b></span>
                    <p id="letter" class="invalid">Des <b>caractères (minuscule)</b></p>
                    <p id="capital" class="invalid">Des <b>caractères (majuscule)</b></p>
                    <p id="special_caracter" class="invalid">Des <b>caractères spéciaux (* / ! ?)</b></p>
                    <p id="number" class="invalid"><b>Numéros</b></p>
                    <p id="length" class="invalid"><b>8 caractères minimum</b></p>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div><!-- /.row -->
      </div><!-- /.card-body -->

      <div class="card-footer text-center">
        <?php echo $this->Form->end(['label' => 'Envoyer', 'class' => 'btn btn-success']); ?>
      </div>
    </div>
  </div>
</div>
<script>
  document.getElementById('photoInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('photoPreview');

    if (!file) return;

    if (!file.type.startsWith('image/')) {
      alert('Veuillez sélectionner une image valide');
      event.target.value = '';
      return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
    };
    reader.readAsDataURL(file);
  });
</script>

<script>
  $(document).ready(function() {

    // ✅ Function reused from add view — same URL
    function loadChantiers(societe_id, selected_chantier_id) {
      var $chantier = $('#UserChantierId');

      if (!societe_id) {
        $chantier.empty().append('<option value="">-- Choisir un chantier --</option>');
        return;
      }

      $chantier.empty().append('<option value="">-- Chargement... --</option>');

      $.ajax({
        url: '<?= $this->Html->url(['controller' => 'chantiers', 'action' => 'getBysSociete']); ?>/' + societe_id,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
          $chantier.empty().append('<option value="">-- Choisir un chantier --</option>');
          $.each(data, function(id, nom) {
            var selected = (selected_chantier_id && selected_chantier_id == id) ? 'selected' : '';
            $chantier.append('<option value="' + id + '" ' + selected + '>' + nom + '</option>');
          });
        },
        error: function() {
          $chantier.empty().append('<option value="">-- Choisir un chantier --</option>');
        }
      });
    }

    // ✅ On societe change
    $('#UserSocieteId').on('change', function() {
      loadChantiers($(this).val(), null);
    });

    // ✅ On page load — pre-load with current user's chantier selected
    var societe_id = $('#UserSocieteId').val();
    var chantier_id = <?php echo !empty($this->request->data['User']['chantier_id']) ? (int)$this->request->data['User']['chantier_id'] : 'null'; ?>;

    if (societe_id) {
      loadChantiers(societe_id, chantier_id);
    }
  });
</script>