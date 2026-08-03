<style>
    table.dataTable thead th {
        border: 1px solid #7c7c7c;
    }

    .buttons-print {
        padding: 10px 18px !important;
        background: #08569a !important;
        color: white !important;
        border-radius: 5px !important;
        border: 0 solid !important;
    }

    .slash {
        display: none;
    }

    .total {
        width: 133px;
    }

    .ttjr {
        width: 159px;
    }

    .date-filter {
        display: flex;
        justify-content: center;
        width: 100%;
        border-bottom: 0px solid #dedede;
        margin: 10px 0px;
        padding: 0;
    }

    table.dataTable thead th {
        padding: 5px 0px !important;
    }

    table.dataTable td {
        padding: 5px 0px !important;
    }

    .modal-body label {
        display: block;
        position: static;
        margin-bottom: 5px;
    }

    /* Double shift row styling */
    .double-shift-row {
        background: #fffbe6 !important;
        border-left: 4px solid #ffc107 !important;
    }

    .double-shift-badge {
        background-color: #ffc107;
        color: #000;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: bold;
        margin-left: 5px;
    }

    /* Ensure tfoot stays at bottom during sorting */
    #exemple tfoot {
        position: sticky;
        bottom: 0;
        z-index: 5;
    }

    #exemple tfoot tr {
        border-top: 2px solid #007bff !important;
    }

    #exemple tfoot td {
        font-weight: bold !important;
        border-bottom: 1px solid #dee2e6 !important;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text"><?php echo "Paramètres d’accès"; ?></h3>

            </div>
        </div>
    </div>
    <!-- Main Table -->
    <div class="col-lg-12 m-t-25">

        <!-- Button -->
        <div class="d-flex justify-content-end mb-3">
            <?php
            echo $this->Form->create('Device', [
                'url' => ['controller' => 'parametres', 'action' => 'sync_devices'],
                'method' => 'post',
                'style' => 'display:inline'
            ]);

            echo $this->Form->button(
                '<i class="far fa-sync"></i> Synchroniser',
                ['class' => 'btn btn-primary', 'escape' => false]
            );

            echo $this->Form->end();
            ?>

        </div>

        <div class="table-responsive table--no-card">
            <table class="table table-bordered text-center table-striped" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th>Point de passage</th>
                        <th>Affectation Type de passage</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($devices as $device): ?>
                        <tr>
                            <td><?= h($device['Device']['name']); ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;justify-content: space-around;">
                                    <span><?= h($device['Device']['etat']); ?></span>

                                    <button
                                        type="button"
                                        class="btn btn-warning btn-sm btn-edit-etat"
                                        data-id="<?= $device['Device']['id']; ?>"
                                        data-etat="<?= $device['Device']['etat']; ?>"
                                        data-toggle="modal"
                                        data-target="#editEtatModal">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>


                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<div class="modal fade" id="editEtatModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Modifier état</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <?= $this->Form->create('Device', [
                'url' => ['controller' => 'parametres', 'action' => 'edit_etat']
            ]); ?>

            <div class="modal-body" style="max-height:350px; overflow-y:auto;">

                <!-- hidden device id -->
                <?= $this->Form->hidden('id', ['id' => 'device_id']); ?>

                <div class="form-group">
                    <label>Type de porte</label>
                    <?= $this->Form->select(
                        'etat',
                        [
                            '1' => 'Entrée',
                            '0' => 'Sortie',
                            '2' => 'Entrée / Sortie'
                        ],
                        [
                            'class' => 'form-control',
                            'id' => 'device_etat',
                            'required' => true,
                            'empty' => false
                        ]
                    ); ?>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Fermer
                </button>
                <?= $this->Form->submit('Enregistrer', ['class' => 'btn btn-primary']); ?>
            </div>

            <?= $this->Form->end(); ?>

        </div>
    </div>
</div>
<script>
    $(document).on('click', '.btn-edit-etat', function() {
        $('#device_id').val($(this).data('id'));
        $('#device_etat').val($(this).data('etat'));
    });
</script>