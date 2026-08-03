<div class="row">
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text">Sections</h3>
            </div>
            <div class="page_title_right">
                <div class="dropdown common_bootstrap_button">
                    <span class="dropdown-toggle" data-toggle="modal" data-target="#popup_add">Ajouter</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12 m-t-25">
        <!-- Add Modal -->
        <div class="modal fade" id="popup_add" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter Section</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <?php echo $this->Form->create('Section', array('url' => array('action' => 'add'))); ?>
                        <div class="row form-group">
                            <?php
                            echo $this->Form->input('name', [
                                'label' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Nom',
                                'div' => ['class' => 'col-md-4 m-b-25']
                            ]);
                            echo $this->Form->input('code', [
                                'label' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Code',
                                'div' => ['class' => 'col-md-4 m-b-25']
                            ]);
                            echo $this->Form->input('Chantier', array(
                                'label'    => false,
                                'class'    => 'form-control select2-chantier',
                                'empty'    => '-- Chantier --',
                                'options'  => $chantiers,
                                'multiple' => true,
                                'required' => true,
                                'div'      => array('class' => 'col-md-12 m-b-25')
                            ));
                            ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="color_button" data-dismiss="modal">Fermer</button>
                        <?php echo $this->Form->end(['label' => 'Ajouter', 'class' => 'color_button color_button2']); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive table--no-card">
            <table class="table table-borderless table-striped table-earning" id="example">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Code</th>
                        <th>Chantier</th>
                        <th>#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sections as $section): ?>
                        <tr>
                            <td><?= h($section['Section']['name']) ?></td>
                            <td><?= h($section['Section']['code']) ?></td>
                            <td>
                                <?php
                                if (!empty($section['Chantier'])) {
                                    $noms = [];
                                    foreach ($section['Chantier'] as $c) {
                                        $noms[] = h($c['nom']);
                                    }
                                    echo implode(', ', $noms);
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td>
                                <div class="table-data-feature">
                                    <?= $this->Html->link('', ['action' => 'edit', $section['Section']['id']], ['class' => 'item item-edit fas fa-pencil-alt']) ?>
                                    <?= $this->Form->postLink('', ['action' => 'delete', $section['Section']['id']], ['class' => 'item item-remove far fa-trash-alt'], __('Êtes-vous sûr ?')) ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#popup_add').on('shown.bs.modal', function() {
            $('.select2-chantier').select2({
                placeholder: '-- Chantier --',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#popup_add')
            });
        });
    });
</script>