<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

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
    font-family: raleway;
  }
  .m-b-25 {
    margin: 10px 0
  }
  #idInput {
    display: block;
    width: 100%;
    height: calc(1.5em + 0.75rem + 2px);
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
}

#idInput:focus {
	outline: none; /* To make sure you see the border-color change as you type */
}

#idInput:invalid {
	border-color: red;
}

#idInput:valid {
	border-color: green;
}
</style>
<div class="row m-t-25">
  <div class="col"></div>
  <div class="col-sm-10 col-lg-8">
    <div class="card ">
      <div class="card-header"><strong>Ajouter e-mail</strong>
      </div>

      <div class="card-body">

        <?php echo $this->Form->create('Mail'); ?>
        <div class='row form-group form-group-md'>
          <?php

          echo $this->Form->input('name', array("label" => "Nom", 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));
          echo $this->Form->input('users', array('type' => 'select',"label"=>"Employés",'multiple' => 'multiple', 'options' => $users, 'class' => 'form-control js-example-basic-multiple select2', 'div' => array('class' => 'col-md-4 m-b-25')));
          echo $this->Form->input('departements', array('type' => 'select',"label"=>"Département", 'multiple' => 'multiple', 'options' => $departements, 'class' => 'form-control js-example-basic-multiple select2', 'div' => array('class' => 'col-md-4 m-b-25')));

          echo $this->Form->input("function", array('options' => $function, "label" => "Type de message", "onchange" => "test(this)", 'class' => 'form-control', 'div' => array('class' => 'col-md-6 m-b-25')));
          echo $this->Form->input('variables', array("label" => "Nombre de jour avant la fin du contrat", 'class' => 'form-control', 'div' => array('class' => 'col-md-6 m-b-25', "id" => "variables")));

          echo $this->Form->input('mails', array('label' => 'Adresse e-mail', 'type' => 'email', 'multiple' => 'multiple', 'id' => 'idInput','inputmode'=>'text','div' => array('class' => 'col-md-4 m-b-25 ')));
          $heures = array();
          for ($i = 0; $i < 24; $i++) {
            if ($i < 10)
              $i = "0" . $i;
            $heures[$i] = $i;
          }
          echo $this->Form->input('jour', array("label"=>"Type de répétition",'options' => $jours, 'class' => 'form-control', "onchange" => "test1(this)", 'div' => array('class' => 'col-md-4 m-b-25')));
          echo $this->Form->input('heure', array('class' => 'form-control', 'label' => 'Heure e-mail', 'div' => array('class' => 'col-md-4 m-b-25')));

          echo $this->Form->input('nbjour', array('class' => 'form-control', 'label' => '', 'id' => 'idNbJour', 'style' => 'display:none', 'div' => array('class' => 'col-md-4 m-b-25')));

          ?>
        </div>

      </div>
      <div class="card-footer text-center">
        <?php echo $this->Form->end(array('label' => 'Envoyer', 'class' => 'color_button color_button2 ')); ?>


      </div>
    </div>

  </div>
  <div class="col"></div>
</div>
<!-- end mehdi -->
<script>
  $(document).ready(function() {
    $("#MailHeure").attr('type', 'time');
  });


  function test(data) {
    var label = document.querySelector('label[for="MailVariables"]');
    var parent = document.getElementById("variables");
    var test = document.getElementById("MailVariables");
    if (data.value == "mail_fin_contrat") {
      label.textContent = "Nombre de jour avant la fin du contrat :";
      parent.style.display = "block";
      test.disabled = false;
    } else if (data.value == "mail_retard") {
      label.textContent = "Nombre de jours de retard cumulé :";
      parent.style.display = "block";
      test.disabled = false;
    } else {
      label.textContent = "";
      test.disabled = true;
    }

  }

  function test1(data) {
    var input = document.getElementById("idNbJour");
    var label = document.querySelector('label[for="idNbJour"]');
    if (data.value == "10") {
      label.textContent = "Nombre du jour";
      input.style.display = "block";
    } else {
      label.textContent = "";
      input.style.display = "none";
    }
  }

  $(document).ready(function() {
    $('.js-example-basic-multiple.select2').select2();
  });
</script>