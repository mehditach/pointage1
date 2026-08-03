<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card">
            <div class="card-header"><strong>Modifier Section</strong></div>
            <div class="card-body">
                <?php echo $this->Form->create('Section'); ?>
                <div class="row form-group">
                    <?php
                    echo $this->Form->input('id', [
                        'label' => false,
                        'class' => 'form-control',
                        'div'   => ['class' => 'col-md-6 m-b-25']
                    ]);
                    echo $this->Form->input('name', [
                        'label'       => false,
                        'class'       => 'form-control',
                        'placeholder' => 'Nom',
                        'div'         => ['class' => 'col-md-6 m-b-25']
                    ]);
                    echo $this->Form->input('code', [
                        'label'       => false,
                        'class'       => 'form-control',
                        'placeholder' => 'Code',
                        'div'         => ['class' => 'col-md-6 m-b-25']
                    ]);
                    echo $this->Form->input('Chantier', array(
                        'label'    => false,
                        'class'    => 'form-control select2-chantier-edit',
                        'empty'    => '-- Chantier --',
                        'options'  => $chantiers,
                        'multiple' => true,
                        'required' => true,
                        'div'      => array('class' => 'col-md-6 m-b-25')
                    ));
                    ?>
                </div>
            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(['label' => 'Envoyer', 'class' => 'btn_1']); ?>
            </div>
        </div>
    </div>
    <div class="col"></div>
</div>

<script>
    $(document).ready(function() {
        $('.select2-chantier-edit').select2({
            placeholder: '-- Chantier --',
            allowClear: true,
            width: '100%'
        });
    });
</script>