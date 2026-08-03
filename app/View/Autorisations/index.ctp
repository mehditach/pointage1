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
                        <th>Personne autorisée</th>
                        <th>Date de sortie</th>
                        <th>Motif</th>

                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($autorisations)) : ?>
                        <?php foreach ($autorisations as $r) : ?>
                            <tr>
                                                                <td><?= h($r['UserSecond']['name']); ?></td>

                                <td><?= h($r['UserPrincipal']['name']); ?></td>

                                <td><?= h($r['Autorisation']['date']); ?></td>
                                <td><?= h($r['Autorisation']['motif']); ?></td>

                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>


                </tbody>
            </table>
        </div>
    </div>
</div>