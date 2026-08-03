<?php
/**
 * Commentaire FR : Formulaire commun pour add/edit
 * Variables attendues : $users
 */
?>

<div class="row">
    <div class="col-md-4">
        <?php
        echo $this->Form->input('matricule', array(
            'label' => 'Matricule *',
            'required' => true,
            'placeholder' => 'Ex : 12345-A-6',
            'class' => 'form-control'
        ));
        ?>
    </div>

    <div class="col-md-4">
        <?php
        echo $this->Form->input('marque', array(
            'label' => 'Marque',
            'placeholder' => 'Ex : Dacia',
            'class' => 'form-control'
        ));
        ?>
    </div>

    <div class="col-md-4">
        <?php
        echo $this->Form->input('modele', array(
            'label' => 'Modèle',
            'placeholder' => 'Ex : Logan',
            'class' => 'form-control'
        ));
        ?>
    </div>
</div>

<div class="row" style="margin-top:10px;">
    <div class="col-md-4">
        <?php
        echo $this->Form->input('couleur', array(
            'label' => 'Couleur',
            'placeholder' => 'Ex : Blanc',
            'class' => 'form-control'
        ));
        ?>
    </div>

    <div class="col-md-4">
        <?php
        echo $this->Form->input('type', array(
            'label' => 'Type',
            'placeholder' => 'Ex : Voiture / Moto / Camion',
            'class' => 'form-control'
        ));
        ?>
    </div>

    <div class="col-md-4">
        <?php
        echo $this->Form->input('user_id', array(
            'label' => 'Utilisateur (optionnel)',
            'type' => 'select',
            'options' => $users,
            'empty' => '-- Aucun --',
            'class' => 'form-control'
        ));
        ?>
    </div>
</div>

<div class="row" style="margin-top:10px;">
    <div class="col-md-4">
        <div class="checkbox">
            <?php
            echo $this->Form->input('active', array(
                'label' => 'Actif',
                'type' => 'checkbox'
            ));
            ?>
        </div>
    </div>
</div>

<script>
// Commentaire FR : Normaliser le matricule côté client (trim + uppercase)
(function(){
    var el = document.getElementById('VehiculeMatricule');
    if(!el) return;
    el.addEventListener('blur', function(){
        el.value = (el.value || '').trim().toUpperCase();
    });
})();
</script>
