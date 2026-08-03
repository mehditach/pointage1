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
           
            <div class="page_title_right">

                <div class=" btn btn-success" data-toggle="modal" data-target="#popup_add" aria-expanded="false">
                    Ajouter catégorie
                </div>

                <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                        <div class="modal-content">

                            <!-- Modal header -->
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle">
                                    <?php echo __('Ajouter catégorie'); ?>
                                </h5>

                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <!-- FORM START -->
                            <?php
                            echo $this->Form->create('Categorie', array(
                                'url' => array('controller' => 'parametres', 'action' => 'addcategorie'),
                                'class' => 'form-horizontal'
                            ));
                            ?>

                            <!-- Modal body -->
                            <div class="modal-body">

                                <div class="form-group">
<label for="ReseauIp">Nom de la catégorie</label>

                                    <?php
                                    echo $this->Form->text('categorite', array(
                                        'class' => 'form-control',
                                        'required' => true,
                                        'placeholder' => ''
                                    ));
                                    ?>
                                </div>

                               

                            </div>


                            <!-- Modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    Fermer
                                </button>

                                <?php
                                echo $this->Form->submit('Enregistrer', array(
                                    'class' => 'btn btn-primary'
                                ));
                                ?>
                            </div>

                            <!-- FORM END -->
                            <?php echo $this->Form->end(); ?>

                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <!-- Main Table -->
    <div class="col-lg-12 m-t-25">
        <div class="table-responsive table--no-card">
            <table class="table table-bordered text-center table-striped" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom de la catégorie</th>
                        <th>#</th>

                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($categories)) : ?>
                        <?php foreach ($categories as $r) : ?>

                            <!-- MAIN ROW (First Shift) -->
                            <tr>
                                <td>
                                    <?php echo h($r['Categorie']['categorite']); ?>

                                </td>
                                 <td style="min-width: 50px;">
                                    <a href="#" onclick="deleteCategorie(<?php echo $r['Categorie']['id']; ?>)"
                                        title="Delete"
                                        class="delete-link">
                                        <i class="fa-regular fa-trash" style="font-size: 21px; color: #e50946;"></i>
                                    </a>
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
function deleteCategorie(id) {
    if(confirm('Voulez-vous vraiment supprimer cette catégorie ?')) {
        window.location.href = '/parametres/deletecategorie/' + id;
    }
}
</script>