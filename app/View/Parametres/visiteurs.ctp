<style>
    .badge-actions {
        margin-left: 8px;
    }

    .badge-actions i {
        cursor: pointer;
        font-size: 15px;
        padding: 6px;
        border-radius: 50%;
        transition: 0.2s ease;
    }

    .badge-actions .badge-edit {
        color: #555;
    }

    .badge-actions .badge-edit:hover {
        background: #e0e0e0;
        color: #111;
    }

    .badge-actions .badge-save {
        color: #28a745;
    }

    .badge-actions .badge-save:hover {
        background: #d4f4df;
    }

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
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text"><?php echo $title; ?></h3>
            </div>

        </div>
    </div>
    <!-- Main Table -->
    <div class="col-lg-12 m-t-25">
        <div class="table-responsive table--no-card">
            <table class="table table-bordered text-center table-striped" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom complet</th>
                        <th>CIN / Passeport</th>
                        <th>Hôte</th>
                        <th>Date d'entrée</th>
                        <th>Date de fin</th>
                        <th>Badge N°</th>

                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($visiteurs)) : ?>
                        <?php foreach ($visiteurs as $r) : ?>
                            <tr>
                                <td><?= h($r['Visiteur']['nom_complet']); ?></td>


                                <td><?= h($r['Visiteur']['cin']); ?></td>
                                <td>
                                    <?= h($r['User']['name']); ?>
                                </td>
                                <td><?= h($r['Visiteur']['date_entree']); ?></td>
                                <td><?= h($r['Visiteur']['date_fin']); ?></td>
                                <td>
                                    <span class="badge-value" id="badge-text-<?= $r['Visiteur']['id']; ?>">
                                        <?php
                                        $badgeId = $r['Visiteur']['badge'];
                                        echo (!empty($badgeId) && isset($usersDep10[$badgeId]))
                                            ? h($usersDep10[$badgeId])
                                            : '---';
                                        ?>
                                    </span>

                                    <select class="form-control badge-select d-none badge-num"
                                        id="badge-select-<?= $r['Visiteur']['id']; ?>">
                                        <option value="">-- Sélectionner --</option>

                                        <?php foreach ($usersDep10 as $userId => $userName): ?>
                                            <option value="<?= h($userId); ?>">
                                                <?= h($userName); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>


                                    <span class="badge-actions">

                                        <i class="fa fa-pen badge-edit"
                                            data-id="<?= $r['Visiteur']['id']; ?>"
                                            title="Modifier le badge"></i>

                                        <i class="fa fa-check badge-save d-none"
                                            data-id="<?= $r['Visiteur']['id']; ?>"
                                            title="Enregistrer">
                                        </i>

                                    </span>

                                </td>



                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>


                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.badge-num').select2({
            placeholder: "Sélectionner un badge",
            allowClear: true,
            width: '50%'
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Initialize all selects
        $('.badge-num').select2({
            placeholder: "Sélectionner un badge",
            allowClear: true,
            width: '50%'
        });

        // Hide all selects initially (hide Select2 container)
        $('.badge-num').each(function() {
            $(this).select2('close'); // make sure dropdown is closed
            $(this).next('.select2-container').hide(); // hide the container
        });
    });


    $(document).on('click', '.badge-edit', function() {
        var id = $(this).data('id');
        $('#badge-text-' + id).hide();
        $(this).hide();
        $('.badge-save[data-id="' + id + '"]').removeClass('d-none');
        $('#badge-select-' + id).next('.select2-container').show();
    });

    $(document).on('click', '.badge-save', function() {
        var id = $(this).data('id');
        var $select = $('#badge-select-' + id);
        var badge = $select.val();
        if (!badge) {
            alert("Choisissez un badge");
            return;
        }
        $.ajax({
            url: "<?= $this->Html->url(['controller' => 'parametres', 'action' => 'saveBadge']); ?>",
            type: "POST",
            data: {
                id: id,
                badge: badge
            },
            success: function() {
                $('#badge-text-' + id).text($select.find('option:selected').text()).show();
                $select.next('.select2-container').hide();
                $('.badge-edit[data-id="' + id + '"]').show();
                $('.badge-save[data-id="' + id + '"]').addClass('d-none');
            }
        });
    });
</script>