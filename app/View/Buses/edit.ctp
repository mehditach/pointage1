<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card">
            <div class="card-header"><strong>Edit Bus</strong></div>
            <div class="card-body">
                <?php echo $this->Form->create('Bus'); ?>
                <div class="row form-group">
                    <?php
                        echo $this->Form->input('id', array('label' => false, 'class' => 'form-control', 'div' => array('class' => 'col-md-6 m-b-25')));
                        echo $this->Form->input('nom', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Nom', 'required' => true, 'div' => array('class' => 'col-md-6 m-b-25')));
                        echo $this->Form->input('matricule', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Matricule', 'div' => array('class' => 'col-md-6 m-b-25')));
                        echo $this->Form->input('nom_chauffeur', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Chauffeur', 'div' => array('class' => 'col-md-6 m-b-25')));
                        echo $this->Form->input('nb_max', array('type' => 'number', 'label' => false, 'class' => 'form-control', 'placeholder' => 'Capacité max', 'required' => true, 'div' => array('class' => 'col-md-6 m-b-25')));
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
