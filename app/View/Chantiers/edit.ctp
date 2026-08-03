<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card">
            <div class="card-header"><strong>Edit Chantier</strong></div>
            <div class="card-body">
                <?php echo $this->Form->create('Chantier'); ?>
                <div class="row form-group">
                    <?php
                        echo $this->Form->input('id', array('label' => false, 'class' => 'form-control', 'div' => array('class' => 'col-md-6 m-b-25')));
                        echo $this->Form->input('nom', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Nom', 'div' => array('class' => 'col-md-6 m-b-25')));
                        echo $this->Form->input('code', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Code', 'div' => array('class' => 'col-md-6 m-b-25')));
                        echo $this->Form->input('societe_id', array('label' => false, 'class' => 'form-control', 'empty' => '-- Société --', 'options' => $societes, 'div' => array('class' => 'col-md-6 m-b-25')));
                    ?>
                </div>
            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(array('label' => 'Envoyer', 'class' => 'btn_1')); ?>
            </div>
        </div>
    </div>
    <div class="col"></div>
</div>