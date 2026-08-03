<style>
    .departement {
        background: white;
        border-radius: 10px;
        margin-top: 15px;
        font-family: 'Poppins';
    }

    .ville {
        color: #aeb6c1;
        display: flex;
        flex-direction: row;
        align-items: center;
        font-family: 'Poppins';
        font-weight: 500;
        font-size: 17px;
        margin-top: 8px;
    }

    .ville svg {
        margin-right: 6px;
    }

    .flex {
        display: flex;
        font-family: 'Poppins';
        flex-direction: row;
        justify-content: space-between;
        align-items: start;
    }

    .itemflex {
        margin: 10px
    }

    .itemvoir {
        margin-bottom: 0px;
        margin-top: 23px;
    }

    .item-view {
        background: #85e0bf;
        padding: 6px;
        width: 124px;
        text-align: center;
        border-radius: 9px;
        color: white;
        border: 1px solid #35ae4f;
    }

    .personne {
        background: white;
        display: flex;
        border-radius: 10px;
        padding: 15px
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text">Services </h3>

            </div>
            <div class="page_title_right">
                <button class="btn btn-success" data-toggle="modal" data-target="#popup_add" aria-expanded="false">Ajouter</button>
                <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle"><?php echo 'Ajouter departement'; ?></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <?php echo $this->Form->create('Departement', array('url' => array('action' => 'add'))); ?>

                                <div class='row form-group'>
                                    <?php
                                    echo $this->Form->input('name', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Nom', 'div' => array('class' => 'col-md-6 m-b-25')));
                                    echo $this->Form->input('ville', array('label' => false, 'class' => 'form-control', 'placeholder' => 'ville', 'div' => array('class' => 'col-md-6 m-b-25')));
                                    echo $this->Form->input('code', array('label' => false, 'class' => 'form-control', 'placeholder' => 'Code interne', 'div' => array('class' => 'col-md-6 m-b-25')));
                                    echo $this->Form->input('section_id', array(
                                        'label'   => false,
                                        'class'   => 'form-control',
                                        'empty'   => '-- Choisir une section --',
                                        'options' => $sections,
                                        'div'     => array('class' => 'col-md-6 m-b-25')
                                    ));       
                                    echo $this->Form->select("Departement.planing", $refplannings, array('multiple' => 'checkbox', "class" => "form-check"));
                                                                 ?>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
                                <?php echo $this->Form->end(array('label' => 'Ajouter', 'class' => 'color_button color_button2')); ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="row">
            <?php foreach ($departements as $departement): ?>
                <div class="col-12 departement">
                    <div class="row">
                        <div class="col-9" style="border-right: 2px solid #eee;padding: 15px;">
                            <div class="flex">
                                <div style="display:flex">
                                    <div class="itemflex">
                                        <div class="itemdep">

                                            <h3 style="font-size:20px;margin-bottom: 0; font-family:'Poppins';"><?php echo $departement["Departement"]["name"] ?></h3>
                                            <h4 class="ville"><i data-feather="map-pin" width="14"></i> <?php echo $departement["Departement"]["ville"] ?></h4>

                                            <!-- ✅ Section + Code -->
                                            <div style="display:flex;gap:10px;margin-top:5px;flex-wrap:wrap;">
                                                <?php if (!empty($departement["Section"]["name"])): ?>
                                                    <span style="background:#e8f4fd;color:#1a73e8;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:600;">
                                                        <i class="fa fa-layer-group" style="font-size:11px;"></i>
                                                        Section: <?= h($departement["Section"]["name"]) ?>
                                                    </span>
                                                <?php endif; ?>
                                                <?php if (!empty($departement["Departement"]["code"])): ?>
                                                    <span style="background:#f0f0f0;color:#555;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:600;">
                                                        Code: <?= h($departement["Departement"]["code"]) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <?php foreach ($departement["Planingdeprt"] as $k) {
                                                if ($refplannings[$k["refplanning_id"]] == "J")
                                                    $my_classe = "badge_active";
                                                elseif ($refplannings[$k["refplanning_id"]] == "S1")
                                                    $my_classe = "badge_active2";
                                                elseif ($refplannings[$k["refplanning_id"]] == "S2")
                                                    $my_classe = "badge_active3";
                                                elseif ($refplannings[$k["refplanning_id"]] == "M")
                                                    $my_classe = "badge_active4";
                                                elseif ($refplannings[$k["refplanning_id"]] == "S")
                                                    $my_classe = "badge_active";
                                                elseif ($refplannings[$k["refplanning_id"]] == "N")
                                                    $my_classe = "badge_active2";
                                                elseif ($refplannings[$k["refplanning_id"]] == "S3")
                                                    $my_classe = "badge_active3";

                                            ?>
                                                <span class="<?php echo $my_classe; ?>">
                                                    <?php echo $refplannings[$k["refplanning_id"]]; ?></span>
                                            <?php } ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="itemflex">
                                    <h3 style="font-size:17px;margin-bottom: 0;margin-top: 2px;color:#686868; font-family:'Poppins';"><?php echo count($departement["User"]) ?> Employées</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-3" style="display: flex;align-items: center;justify-content: center; font-family:'Poppins';">
                            <?php

                            echo $this->Html->link('Edit', array('action' => 'edit', $departement['Departement']['id']), array('class' => 'btn btn-warning m-1'));
                            echo $this->Form->postLink('Supprimer', array('action' => 'delete', $departement['Departement']['id']), array('class' => 'btn btn-danger m-1', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Supprimer'), __('Etes-vous sur de vouloir supprimer ?'));
                            ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>