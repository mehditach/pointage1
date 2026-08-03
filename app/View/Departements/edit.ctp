<style type="text/css">
    .form-check {
        padding-top: 12px;
        margin-top: 13px;
    }
</style>
<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card ">
            <div class="card-header"><strong><?php echo 'Edit Departement'; ?></strong>
            </div>

            <div class="card-body">
                <?php echo $this->Form->create('Departement'); ?>
                <div class='row form-group'>
                    <?php echo $this->Form->input('id', array('label' => false, 'class' => 'form-control', 'placeholder' => 'id', 'div' => array('class' => 'col-md-6 m-b-25')));
                    echo $this->Form->input('name', array('label' => false, 'class' => 'form-control', 'placeholder' => 'name', 'div' => array('class' => 'col-md-6 m-b-25')));
                    echo $this->Form->input('ville', array('label' => false, 'class' => 'form-control', 'placeholder' => 'ville', 'div' => array('class' => 'col-md-6 m-b-25')));
                    echo $this->Form->input('code', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Code', 'div' => array('class' => 'col-md-6 m-b-25')));
                    echo $this->Form->input('section_id', array(
                        'label'   => false,
                        'class'   => 'form-control',
                        'empty'   => '-- Choisir une section --',
                        'options' => $sections,
                        'div'     => array('class' => 'col-md-6 m-b-25')
                    )); 
                    echo $this->Form->select("Departement.planing", $refplannings, array('multiple' => 'checkbox', "class" => "form-check"));     ?>
                </div>

            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(array('label' => 'Envoyer', 'class' => 'btn_1')); ?>


            </div>
        </div>

    </div>
    <div class="col"></div>
</div>