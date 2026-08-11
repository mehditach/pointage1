<!DOCTYPE html>

<html lang="en" class="material-style layout-fixed">

<head>

    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>
        <?php if (!isset($title))
            $title = "ATHENA";
        echo $title;
        ?>
    </title>

    <link rel="icon" href="<?php echo $this->Html->url("/img/logo.png"); ?>" type="image/png">


    <?php
    echo $this->Html->css('jquery.datetimepicker');

    echo $this->Html->css('bootstrap.min');
    echo $this->Html->css('themify-icons');
    //pour select
    echo $this->Html->css('nice-select');
    // hadi pour date picker
    echo $this->Html->css('gijgo.min');
    // ADD THIS LINE - Date picker CSS
    echo $this->Html->css('date-picker');
    //fontawesome
    echo $this->Html->css('all.min');
    echo $this->Html->css('tagsinput');
    echo $this->Html->css('scrollable');

    // datatable CSS
    echo $this->Html->css('jquery.dataTables.min');
    echo $this->Html->css('responsive.dataTables.min');
    echo $this->Html->css('buttons.dataTables.min');
    // menu css
    echo $this->Html->css('morris');
    echo $this->Html->css('material-icons');
    echo $this->Html->css('metisMenu');
    // sttyle
    echo $this->Html->css('style');

    echo $this->Html->css('default', array('id' => 'colorSkinCSS'));

    echo $this->Html->script('jquery-3.4.1.min');
    ?>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style type="text/css">
        .percedent {
            width: 20px;
            display: inline;
            color: black;
            float: left;
            margin-right: 12px;
        }

        .btn-primary.disabled,
        .btn-primary:disabled {
            color: #000000;
            background-color: #817f7f73;
            border-color: #817f7f73;
        }

        .modal-body label {
            display: block;
            position: static;
            margin-bottom: 5px;
        }

        /* Disabled button hover style */
        .btn-primary.disabled:hover,
        .btn-primary:disabled:hover {
            color: #000000;
            background-color: #817f7f73;
            border-color: #817f7f73;
        }

        .btn-xml-export {
            background: #889d72 !important;
            color: white !important;
            border: 0 !important;
            border-radius: 4px !important;
            padding: 10px 28px !important;
            margin-bottom: 12px !important;
        }

        .main-title {
            width: 200px;

        }

        #modalPointage {
            z-index: 104;
        }

        #modalShift {
            z-index: 104;
        }

        #modalVisit {
            z-index: 104;
        }

        .main-title button {
            background: transparent;
            border: 0;
        }

        .title_param {
            font-size: 13px !important;
            padding-top: 3px;
        }

        .pad {
            padding: 8px;
        }

        .select2-container .select2-selection--single {

            height: 36px !important;
            padding-top: 3px !important;
            font-size: 15px;
        }

        .placeholder-yellow::placeholder {
            color: #999;
            opacity: 1;
            font-weight: 200;
            font-size: 15px;
        }
    </style>
</head>

<body>

    <!-- sidebar  -->
    <div class="all_nav">
        <nav class="sidebar">
            <ul id="sidebar_menu">
                <li class="my_menu">
                    <a class="menu_btn">
                        <i class="ti-menu-alt"></i>
                        <div class="text">
                            Menu
                        </div>
                    </a>
                </li>

                <li>
                    <a href="#"><?php echo $this->Html->image("logo.png", array('class' => 'logo')); ?></a>
                </li>

                <!-- <li>
                    <a class="pad" href="#modalShift" class="date_change" data-toggle="modal"
                        data-target="#modalShift">Affectation shift</a>
                </li> -->
                <!-- <li>
                    <a class="pad" href="#modalPointage" class="date_change" data-toggle="modal"
                        data-target="#modalPointage">Pointage manuel</a>
                </li>

                <li>
                    <a class="pad" href="#modalVisit" class="date_change" data-toggle="modal"
                        data-target="#modalVisit">Accès visiteurs</a>
                </li>
                <li>
                    <a href="#modalAutorisation"
                        class="pad date_change"
                        data-toggle="modal"
                        data-target="#modalAutorisation">
                        Autorisation de sortie
                    </a>

                </li> -->
                <li>
                    <a class="pad" href="#" id="btn_generer_calculs">Générer</a>
                </li>

                <li style="float: right;">
                    <a href="<?php echo $this->Html->url(array("controller" => "users", "action" => "logout")) ?>"><i
                            class="ti-shift-right"></i></a>
                </li>
                <!-- <li style="float: right;">
                    <a href="<?php echo $this->Html->url(array("controller" => "users", "action" => "view")) ?>">
                        <i class="ti-user"></i></a>
                </li>
                <li style="float: right;">
                    <a href="<?php echo $this->Html->url(array("controller" => "users", "action" => "edit")) ?>"> <i
                            class="ti-settings"></i></a>
                </li> -->

            </ul>
        </nav>

        <div class="header-nav white_card mb_30 card_height_100">
            <div class="tous_menu">
                <div class="menupricipe">
                    <div class="white_card_header">
                        <div class="box_header m-0">
                            <div class="main-title">
                                <h3 class="m-0">Menu</h3>
                            </div>
                        </div>
                        <div class="close float-lg-right float-none common_tab_btn2 justify-content-end">
                            <i class="fa-thin fa-xmark fa-fw"></i>
                        </div>
                    </div>
                    <div class="white_card_body" style="position: relative;">
                        <div class="list_menu">
                            <div class="cadr_menu">
                                <?php if (AuthComponent::user("type") == "Admin"): ?>
                                    <a href="<?php echo $this->Html->url(array('controller' => "parms", "action" => "dashboard")); ?>"
                                        aria-expanded="false">
                                        <div class="nav_icon_small">
                                            <i class="ti-dashboard"></i>
                                        </div>
                                        <div class="nav_title">
                                            <span>Dashboard</span>
                                        </div>
                                    </a>
                            </div>
                        <?php endif; ?>

                        <div class="cadr_menu">
                            <a class="has-arrow" href="javascript:void(0)" onclick="change_sousmenu('sous_menu_3');"
                                aria-expanded="false">
                                <div class="nav_icon_small">
                                    <i class="ti-bar-chart-alt"></i>
                                </div>
                                <div class="nav_title">
                                    <span>Rapports</span>
                                </div>
                            </a>
                        </div>
                        <div class="cadr_menu">
                            <a href="javascript:void(0)" onclick="change_sousmenu('sous_menu_4');">
                                <div class="nav_icon_small">
                                    <i class="ti-settings"></i>
                                </div>
                                <div class="nav_title">
                                    <span>Paramétrage</span>
                                </div>
                            </a>
                        </div>



                        <div class="cadr_menu">
                            <a href="javascript:void(0)" onclick="change_sousmenu('sous_menu_2');">
                                <div class="nav_icon_small">
                                    <?php echo $this->Html->image("menu-icon/utilisateurs.png"); ?>
                                </div>
                                <div class="nav_title">
                                    <span>Gestion RH</span>
                                </div>
                            </a>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="listsoumenu">
                    <div class="sous_menu sous_menu_2">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <h3 class="m-0">Gestion RH</h3>
                                </div>
                            </div>
                        </div>
                        <ul>

                            <?php if (AuthComponent::user("type") == "Admin"): ?>
                                <a href="<?php echo $this->Html->url(array('controller' => "societes", "action" => "index")); ?>">
                                    Sociétés <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                                </a>
                                <a href="<?php echo $this->Html->url(array('controller' => "chantiers", "action" => "index")); ?>">
                                    Chantiers <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                                </a>
                                <a href="<?php echo $this->Html->url(array('controller' => "sections", "action" => "index")); ?>">
                                    Sections <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                                </a>
                                <a href="<?php echo $this->Html->url(array('controller' => "departements", "action" => "index")); ?>">
                                    Services <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                                </a>
                                <a href="<?php echo $this->Html->url(array('controller' => "buses", "action" => "index")); ?>">
                                    Bus <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                                </a>
                            <?php endif; ?>

                            <a href="<?php echo $this->Html->url(array('controller' => "users", "action" => "index")); ?>">Personnel
                                <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>
                            <a href="<?php echo $this->Html->url(array('controller' => "users", "action" => "upload_image")); ?>">Import image de personne
                                <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>


                            <a href="<?php echo $this->Html->url(array('controller' => "planings", "action" => "other")); ?>">Planning
                                et Les demandes RH<i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>
                            <a href="<?php echo $this->Html->url(array('controller' => "users", "action" => "archive")); ?>">Archives<i
                                    class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>

                        </ul>
                    </div>

                    <div class="sous_menu sous_menu_3">

                        <ul>
                            <a
                                href="<?php echo $this->Html->url(array('controller' => "stats", "action" => "statwithhour")); ?>">Heures de travail<i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "stats", "action" => "statwithhour2")); ?>">Horaires avancés 21 jusqu'au 04<i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "stats", "action" => "statwithhour3")); ?>">Anomalies de repos <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "stats", "action" => "statanomalies")); ?>">Les anomalies <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "stats", "action" => "statpresence")); ?>">Présences et absences <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "stats", "action" => "rapport_jour")); ?>">Heurs prolongées <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "taches", "action" => "index")); ?>">Taches <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "heursups", "action" => "index")); ?>">Heures sup <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "poste_nuits", "action" => "index")); ?>">
                                Postes Nuit <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>
                        </ul>
                    </div>

                    <div class="sous_menu sous_menu_4">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <h3 class="m-0">Paramétrage</h3>
                                </div>
                            </div>
                        </div>
                        <ul>
                            <a href="javascript:void(0)" onclick="change_sousmenu('sous_menu_5');">Généralités<i
                                    class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="javascript:void(0)" onclick="change_sousmenu('sous_menu_6');">Réglages<i
                                    class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                        </ul>
                    </div>

                    <div class="sous_menu sous_menu_5">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <button href="javascript:void(0)" class="percedent"
                                        onclick="change_sousmenu('sous_menu_4');"><i class="ti-arrow-left"></i></button>
                                    <h3 class="m-0 title_param">Paramétrage / Généralités</h3>
                                </div>
                            </div>
                        </div>
                        <ul>
                            <a
                                href="<?php echo $this->Html->url(array('controller' => "droits", "action" => "gestion")); ?>">Droits<i
                                    class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a
                                href="<?php echo $this->Html->url(array('controller' => "pointeuses", "action" => "index")); ?>">Pointeuses<i
                                    class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "parametres", "action" => "index")); ?>">Paramètres réseau<i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "parametres", "action" => "device")); ?>">Paramètres d'accès<i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                            <a href="<?php echo $this->Html->url(array('controller' => "parametres", "action" => "level")); ?>">Paramètres de niveau d'accès<i class="text-right fa-thin fa-arrow-right-long fa-fw"></i></a>
                        </ul>
                    </div>

                    <div class="sous_menu sous_menu_6">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <button href="javascript:void(0)" class="percedent"
                                        onclick="change_sousmenu('sous_menu_4');"><i class="ti-arrow-left"></i></button>
                                    <h3 class="m-0 title_param">Paramétrage / Réglages</h3>
                                </div>
                            </div>
                        </div>
                        <ul>
                            <a href="<?php echo $this->Html->url(array('controller' => "departements", "action" => "index")); ?>">
                                Les Services<i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>
                            <a href="<?php echo $this->Html->url(['controller' => 'parametres', 'action' => 'categories']); ?>">
                                Liste des catégories <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>

                            <a href="<?php echo $this->Html->url(['controller' => 'parametres', 'action' => 'postes']); ?>">
                                Liste des postes <i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>
                            <a href="<?php echo $this->Html->url(array('controller' => "refplannings", "action" => "index")); ?>">Horaires<i
                                    class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>
                            <a href="<?php echo $this->Html->url(array('controller' => "dayoffs", "action" => "index")); ?>">Jours
                                fériés<i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>
                            <a href="<?php echo $this->Html->url(array('controller' => "typerhs", "action" => "index")); ?>">Type
                                RH<i class="text-right fa-thin fa-arrow-right-long fa-fw"></i>
                            </a>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ sidebar  -->
    <div class="modal" id="modalPointage" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un pointage</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo $this->Form->create('Pointage', array("url" => array("action" => "addpointagemanuel"))); ?>
                    <div class='row form-group'>

                        <?php
                        echo $this->Form->hidden('add_by', array('value' => AuthComponent::user("id")));
                        ?>
                        <div class="col-md-12 mb-4">
                            <?php
                            echo $this->Form->input('user_id', array(
                                'label' => 'Utilisateurs',
                                'multiple' => true,
                                'class' => "form-control user-global",
                                'options' => $userOptions,
                                'name' => 'data[Pointage][user_id][]'
                            ));
                            ?>
                        </div>
                        <div class="col-md-12">
                            <label for="multi_dates">Dates</label>
                            <input type="text" name="data[Pointage][date]" id="multi_dates"
                                class="form-control datepicker-here" autocomplete="off"
                                placeholder="Choisir plusieurs dates" />
                        </div>

                        <div class="col-md-12">
                            <label for="heure">Heure</label>
                            <input type="time" name="data[Pointage][time]" class="form-control" step="1" />
                        </div>

                        <div class="col-md-12">
                            <?php
                            echo $this->Form->input('etat', array(
                                'label' => 'Type',
                                'type' => 'select',
                                'options' => array('1' => 'Entrée', '0' => 'Sortie'),
                                'class' => 'form-control'
                            ));
                            ?>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <?php echo $this->Form->end(['label' => 'Enregistrer', 'class' => 'btn btn-success']); ?>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="modalShift" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter une Affectation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <?php echo $this->Form->create('Planing', ['url' => ['action' => 'addshift']]); ?>

                    <div class="row form-group">
                        <div class="col-md-12 mb-4">
                            <?php
                            echo $this->Form->input('user_id', [
                                'label' => 'Utilisateur',
                                'multiple' => false,
                                'class' => "form-control user-global",
                                'options' => $userOptions,
                                'empty' => '-- Choisir un utilisateur --',
                                'id' => 'PlaningUserId'
                            ]);
                            ?>
                        </div>

                        <div class="col-md-12">
                            <label for="single_date">Date</label>
                            <input type="text" name="data[Planing][date]" id="single_date"
                                class="form-control datepicker-here" autocomplete="off"
                                placeholder="Choisir une date" />
                        </div>

                        <?php echo $this->Form->input('refplanning_id', [
                            'type' => 'hidden',
                            'id' => 'PlaningRefplanningId'
                        ]); ?>

                        <div class="col-md-12 mt-3">
                            <div id="shiftInfoContainer" style="margin-top:10px;"></div>
                            <div id="shiftAllContainer" style="margin-top:20px;"></div>

                        </div>
                    </div>
                    <?php echo $this->Form->end(); ?>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="modalVisit" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un visiteur</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <?php
                    echo $this->Form->create('Visiteur', array(
                        'url' => array('controller' => 'parametres', 'action' => 'addvisite'),
                        'class' => 'form-horizontal'
                    ));
                    ?>
                    <div class="form-group">
                        <label for="VisiteurNom">Nom complet</label>
                        <?php
                        echo $this->Form->text('nom_complet', [
                            'class' => 'form-control placeholder-yellow',
                            'required' => true,
                            'placeholder' => 'Nom et prénom'
                        ]);
                        ?>
                    </div>

                    <div class="form-group">
                        <label for="VisiteurCin">CIN / Passeport</label>
                        <?php
                        echo $this->Form->text('cin', [
                            'class' => 'form-control placeholder-yellow',
                            'placeholder' => 'CIN ou numéro de passeport'
                        ]);
                        ?>
                    </div>



                    <div class="form-group">
                        <label for="VisiteurUserId">Utilisateur à visiter</label>
                        <?php
                        echo $this->Form->select('user_id', $userOptions, [
                            'class' => 'form-control user-global',
                            'empty' => '-- Choisir un utilisateur --'
                        ]);
                        ?>
                    </div>
                    <div class="form-group">
                        <label>Date d’entrée</label>
                        <?php
                        echo $this->Form->text('date_entree', [
                            'id' => 'date_entree',
                            'class' => 'form-control datepicker-here placeholder-yellow',
                            'autocomplete' => 'off',
                            'placeholder' => 'Choisir une date'
                        ]);
                        ?>
                    </div>

                    <div class="form-group">
                        <label>Date de fin</label>
                        <?php
                        echo $this->Form->text('date_fin', [
                            'id' => 'date_fin',
                            'class' => 'form-control datepicker-here placeholder-yellow',
                            'autocomplete' => 'off',
                            'placeholder' => 'Choisir une date'
                        ]);
                        ?>
                    </div>


                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    </div>
                    <?= $this->Form->end(); ?>
                </div>



            </div>
        </div>
    </div>
    <div class="modal" id="modalAutorisation" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle autorisation de sortie</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <?php
                    echo $this->Form->create('Autorisation', array(
                        'url' => array('controller' => 'autorisations', 'action' => 'add'),
                        'class' => 'form-horizontal'
                    ));
                    ?>
                    <div class="form-group">
                        <label for="VisiteurNom">Nom complet</label>

                        <?php
                        echo $this->Form->select('nom_complet', $userOptions, [
                            'class' => 'form-control user-global',
                            'empty' => '-- Choisir un utilisateur --'
                        ]);
                        ?>
                    </div>

                    <div class="form-group">
                        <label for="VisiteurUserId">Sélectionner une personne à autoriser</label>
                        <?php
                        echo $this->Form->select('user_id', $userOptions, [
                            'class' => 'form-control user-global',
                            'empty' => '-- Choisir un utilisateur --'
                        ]);
                        ?>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <?php
                        echo $this->Form->text('date', [
                            'class' => 'form-control datetimepicker placeholder-yellow',

                            'autocomplete' => 'off',
                            'placeholder' => 'Choisir une date'
                        ]);
                        ?>
                    </div>
                    <div class="form-group">
                        <?php echo $this->Form->label('motif', 'Motif'); ?>
                        <?php echo $this->Form->textarea('motif', array(
                            'class' => 'form-control',
                            'rows' => 4,
                            'required' => true
                        )); ?>
                    </div>



                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    </div>
                    <?= $this->Form->end(); ?>
                </div>



            </div>
        </div>
    </div>
    <section class="main_content dashboard_part large_header_bg">

        <div class="main_content_iner overly_inner ">
            <div class="container-fluid p-0 ">
                <!-- page title  -->
                <div class="row ">
                    <div class="col-md-12">

                        <?php
                        echo $this->Session->flash();
                        echo $this->fetch('content');
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- footer part -->
        <div class="footer_part">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="footer_iner text-center">
                            <p><?php echo date("Y"); ?> IA PERFORMANCE<a href="#"></a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- main content part end -->



    <div id="back-top">
        <a title="Go to Top" href="#">
            <i class="ti-angle-up"></i>
        </a>
    </div>




    <?php

    echo $this->Html->script('popper.min');
    echo $this->Html->script('bootstrap.min');
    echo $this->Html->script('metisMenu');
    echo $this->Html->script('jquery.waypoints.min');
    echo $this->Html->script('chart.min');
    echo $this->Html->script('jquery.counterup.min');
    echo $this->Html->script('jquery.nice-select.min'); ?>

    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/fixedheader/3.2.4/js/dataTables.fixedHeader.min.js"></script>

    <?php echo $this->Html->script('dataTables.responsive.min');
    echo $this->Html->script('dataTables.buttons.min');
    echo $this->Html->script('buttons.flash.min');
    echo $this->Html->script('jszip.min');
    echo $this->Html->script('pdfmake.min');
    echo $this->Html->script('vfs_fonts');
    echo $this->Html->script('buttons.html5.min');
    echo $this->Html->script('buttons.print.min');

    echo $this->Html->script('jquery.datetimepicker.full');



    echo $this->Html->script('datepicker');
    echo $this->Html->script('datepicker.fr');
    echo $this->Html->script('datepicker.custom');
    echo $this->Html->script('chart.min');
    echo $this->Html->script('roundedBar.min');

    echo $this->Html->script('jquery.barfiller');
    echo $this->Html->script('tagsinput');
    echo $this->Html->script('perfect-scrollbar.min');
    echo $this->Html->script('scrollable-custom');
    echo $this->Html->script('apex-chart2');

    echo $this->Html->script('echarts.min');
    echo $this->Html->script('core');
    echo $this->Html->script('charts');
    echo $this->Html->script('animated');
    echo $this->Html->script('kelly');
    echo $this->Html->script('chart-custom');
    echo $this->Html->script('apex_dashboard');


    // echo $this->Html->script('dashboard_init');
    echo $this->Html->script('custom');
    echo $this->Html->script('script_graph');
    ?>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(function() {
            var getShiftUrl = "<?php echo $this->Html->url(['controller' => 'planings', 'action' => 'getShiftInfo']); ?>";
            var getAllUrl = "<?php echo $this->Html->url(['controller' => 'planings', 'action' => 'getAllRefPlannings']); ?>";
            var deleteUrl = "<?php echo $this->Html->url(['controller' => 'planings', 'action' => 'deleteShift'], true); ?>";

            function showLoader(container) {
                $(container).html('<div class="text-center py-2">Recherche...</div>');
            }

            function loadAllRefPlannings(disabledIds = []) {
                var userId = $("#PlaningUserId").val();
                var rawDate = $("#single_date").val();
                if (!userId || !rawDate) {
                    $('#shiftAllContainer').html('');
                    return;
                }

                showLoader('#shiftAllContainer');

                $.ajax({
                    url: getAllUrl,
                    type: "POST",
                    dataType: "json",
                    success: function(res) {
                        if (res.success && res.data.length) {
                            var html = '<table class="table table-bordered table-striped"><thead><tr>' +
                                '<th>Code</th><th>Heure début</th><th>Heure fin</th><th>Actions</th>' +
                                '</tr></thead><tbody>';

                            res.data.forEach(function(r) {
                                var disabled = disabledIds.includes(r.id) ? 'disabled' : '';
                                html += '<tr data-ref-id="' + r.id + '">' +
                                    '<td>' + (r.code || '') + '</td>' +
                                    '<td>' + (r.start_hour || '') + '</td>' +
                                    '<td>' + (r.endhour || '') + '</td>' +
                                    '<td><button type="button" class="btn btn-sm btn-primary btnAddShift" data-id="' + r.id + '" ' + disabled + '>Ajouter</button></td>' +
                                    '</tr>';
                            });

                            html += '</tbody></table>';
                            $('#shiftAllContainer').html(html);
                        } else {
                            $('#shiftAllContainer').html('<div class="alert alert-light">Aucune donnée trouvée dans refplaning.</div>');
                        }
                    }
                });
            }

            function loadShiftInfo() {
                var userId = $("#PlaningUserId").val();
                var rawDate = $("#single_date").val();
                if (!userId || !rawDate) {
                    $("#shiftInfoContainer").html('');
                    $('#shiftAllContainer').html('');
                    return;
                }

                var parts = rawDate.split("/");
                if (parts.length !== 3) return;
                var dateForDb = parts[2] + "-" + parts[1] + "-" + parts[0];

                showLoader('#shiftInfoContainer');

                $.ajax({
                    url: getShiftUrl,
                    type: "POST",
                    dataType: "json",
                    data: {
                        user_id: userId,
                        date: dateForDb
                    },
                    success: function(response) {
                        if (response.success && response.data.length) {
                            var html = '';
                            var assignedRefIds = [];

                            response.data.forEach(function(shift) {
                                html += "<div class='alert alert-info'>" +
                                    "Code: " + (shift.code || '') + "<br>" +
                                    "Heure début: " + (shift.start_hour || '') + "<br>" +
                                    "Heure fin: " + (shift.endhour || '') + "<br>" +
                                    "<button type='button' class='btn btn-danger btn-sm mt-2 btnDeleteShift' data-id='" + shift.planing_id + "'>Supprimer</button>" +
                                    "</div>";

                                assignedRefIds.push(shift.refplanning_id);
                            });

                            $("#shiftInfoContainer").html(html);

                            // Attach delete events
                            $(".btnDeleteShift").off('click').on('click', function() {
                                var shiftId = $(this).data('id');
                                if (!confirm("Voulez-vous vraiment supprimer cette affectation ?")) return;

                                // In your delete AJAX call, update the error handling:
                                // Update your delete AJAX call:
                                $.ajax({
                                    url: deleteUrl,
                                    type: "POST",
                                    dataType: "json", // ensures jQuery parses JSON
                                    data: {
                                        shift_id: shiftId
                                    },
                                    success: function(res) {
                                        if (res.success) {
                                            loadShiftInfo();
                                        } else {
                                            alert(res.error || 'Erreur');
                                        }
                                    },
                                    error: function(xhr) {
                                        console.error(xhr.responseText); // logs HTML if JSON fails
                                    }
                                });

                            });

                            // Disable already assigned refplanning in the table
                            loadAllRefPlannings(assignedRefIds);

                        } else {
                            $("#shiftInfoContainer").html("<div class='alert alert-warning'>Aucune affectation trouvée pour cette date.</div>");
                            loadAllRefPlannings([]);
                        }
                    },
                    error: function(xhr, status, err) {
                        console.error("❌ getShiftInfo AJAX error:", status, err);
                    }
                });
            }

            // Event: user selection change
            $(document).on("change", "#PlaningUserId", loadShiftInfo);

            // Event: date selection
            $('#single_date').datepicker({
                autoClose: true, // optional but fine
                onSelect: function(fd, d, picker) {

                    $("#single_date").val(fd);

                    loadShiftInfo();

                    // ✅ CLOSE calendar after day click
                    picker.hide();
                }
            });


            // Load table when modal opens
            $('#modalShift').on('shown.bs.modal', function() {
                loadAllRefPlannings();
            });

            // Add shift button
            $(document).on("click", ".btnAddShift", function() {
                if ($(this).prop('disabled')) return;

                var refId = $(this).data("id");
                var userId = $("#PlaningUserId").val();
                var rawDate = $("#single_date").val();

                if (!userId || !rawDate) {
                    alert("Veuillez sélectionner un utilisateur et une date.");
                    return;
                }

                if (!confirm("Vous êtes sûr de vouloir ajouter ce shift ?")) return;

                var parts = rawDate.split("/");
                if (parts.length !== 3) return;
                var dateForDb = parts[2] + "-" + parts[1] + "-" + parts[0];

                var row = $(this).closest("tr");
                var code = row.find("td:nth-child(1)").text();
                var startHour = row.find("td:nth-child(2)").text();
                var endHour = row.find("td:nth-child(3)").text();

                $.ajax({
                    url: "<?php echo $this->Html->url(['controller' => 'planings', 'action' => 'addShift']); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                        user_id: userId,
                        refplanning_id: refId,
                        date: dateForDb,
                        type: code,
                        heure_debut1: startHour,
                        heure_fin1: endHour
                    },
                    success: function(res) {
                        if (res.success) {
                            alert("Shift ajouté avec succès !");
                            loadShiftInfo(); // refresh shifts and table
                        } else {
                            alert("Erreur : " + (res.error || "Impossible d'ajouter le shift."));
                        }
                    },
                    error: function(xhr, status, err) {
                        alert("Erreur lors de l'ajout du shift.");
                    }
                });
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            'use strict';

            $.datetimepicker.setLocale('fr');

            $('.datetimepicker').datetimepicker({
                format: 'Y-m-d H:i:s',
                timepicker: true,
                datepicker: true,

                closeOnDateSelect: false, // ✅ keep open after date
                closeOnTimeSelect: false, // ✅ keep open after time

                onShow: function() {

                    setTimeout(function() {

                        var picker = $('.xdsoft_datetimepicker:visible');

                        if (picker.find('.xdsoft_validate_btn').length === 0) {
                            picker.append(
                                '<div class="xdsoft_validate_btn" style="text-align:center;padding:10px;border-top:1px solid #ddd;">' +
                                '<button type="button" class="btn btn-primary btn-sm">Valider</button>' +
                                '</div>'
                            );
                        }

                        picker.find('.xdsoft_validate_btn button')
                            .off('click')
                            .on('click', function() {
                                picker.hide(); // ✅ closes ONLY when Valider clicked
                            });

                    }, 50);

                }
            });
        });
    </script>

    <script>
        $(function() {
            var multiPicker = $('#multi_dates').datepicker({
                language: 'fr',
                multipleDates: true,
                multipleDatesSeparator: ',',
                dateFormat: 'dd/mm/yyyy',

                onSelect: function() {
                    // ✅ close after selecting a day
                    multiPicker.hide();
                }
            }).data('datepicker');

        });
    </script>
    <script>
        $(document).on('shown.bs.modal', '.modal', function() {

            $(this).find('.user-global').select2({
                placeholder: "Choisir les utilisateurs",
                allowClear: true,
                width: '100%',
                dropdownParent: $(this)
            });

        });

        $('.date-single').datepicker();

        var entreePicker = $('#date_entree').datepicker({
            onSelect: function(formattedDate, date) {

                // ✅ CLOSE calendar when clicking a day
                entreePicker.hide();

                // ✅ update min date for end picker
                finPicker.update({
                    minDate: date
                });
            }
        }).data('datepicker');


        var finPicker = $('#date_fin').datepicker({
            autoClose: true
        }).data('datepicker');
    </script>

    <script>
        $(document).ready(function() {
            // Fix datepicker z-index in modals
            $(document).on('focus', '.datepicker-here', function() {
                var $datepicker = $(this).data('datepicker');
                if ($datepicker) {
                    setTimeout(function() {
                        $('.datepicker').css('z-index', '99999');
                    }, 10);
                }
            });

            // Additional fix when modals are shown
            $('#modalPointage, #modalShift').on('shown.bs.modal', function() {
                $('.datepicker').css('z-index', '99999');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.user-global').select2({
                placeholder: "Choisir les utilisateurs",
                allowClear: true,
                width: '100%' // fits bootstrap form
            });
        });
    </script>

    <script type="text/javascript">
        $('.my_menu').click(function() {
            $('.header-nav').css('display', 'inline-table');
        });
        $(document).mouseup(function(e) {
            var container = $('.header-nav');

            // if the target of the click isn't the container nor a descendant of the container
            if (!container.is(e.target) && container.has(e.target).length === 0) {
                container.hide();
            }
        });
        $('.close').click(function() {
            $('.header-nav').css('display', 'none');
        });

        $('.sous_menu  a').mouseenter(function() {
            $(this).children().css('color', '#0a75e3')
        });
        $('.sous_menu  a').mouseleave(function() {
            $(this).children().css('color', '#FFFFFF')
        });

        function change_sousmenu(sous_menu) {
            $(".listsoumenu .sous_menu").hide();
            $("." + sous_menu).toggle("slide");
        }
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            // Helper function to convert RGB to Hex
            function rgbToHex(rgb) {
                if (!rgb) return null;

                // Handle rgb(r, g, b) format
                var rgbMatch = rgb.match(/^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/);
                if (rgbMatch) {
                    var r = parseInt(rgbMatch[1]);
                    var g = parseInt(rgbMatch[2]);
                    var b = parseInt(rgbMatch[3]);
                    return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
                }

                // Handle rgba(r, g, b, a) format
                var rgbaMatch = rgb.match(/^rgba\((\d+),\s*(\d+),\s*(\d+),\s*[\d.]+\)$/);
                if (rgbaMatch) {
                    var r = parseInt(rgbaMatch[1]);
                    var g = parseInt(rgbaMatch[2]);
                    var b = parseInt(rgbaMatch[3]);
                    return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
                }

                return null;
            }

            function getExportCellText(node) {

                var badgeSpan = $(node).find('.badge-value');

                if (badgeSpan.length) {
                    return badgeSpan.text().trim();
                }

                return $(node).text().trim();
            }
            var table = $('[id^="exemple"]').DataTable({
                dom: 'Bfrtip',
                paging: false,
                ordering: false,
                order: [],
                columnDefs: [{
                    targets: '_all',
                    orderable: false
                }],

                buttons: [{
                        extend: 'excelHtml5',
                        text: 'Export Excel',
                        <?php if ($this->request->params['controller'] === 'users'): ?>
                            action: function(e, dt, button, config) {
                                var url = '<?php echo $this->Html->url(['controller' => 'users', 'action' => 'export']); ?>?format=excel';
                                var search = new URLSearchParams(window.location.search).get('search');
                                if (search) url += '&search=' + encodeURIComponent(search);
                                window.location.href = url;
                            }
                        <?php else: ?>
                            exportOptions: {
                                format: {
                                    body: function(data, row, column, node) {
                                        return getExportCellText(node);
                                    }
                                }
                            },
                            customize: function(xlsx) {
                                var sheet = xlsx.xl.worksheets['sheet1.xml'];
                                var footerRows = $('#exemple tfoot tr');
                                footerRows.each(function() {
                                    var rowXml = '<row>';
                                    $(this).find('td').each(function() {
                                        var value = $(this).text().trim();
                                        rowXml += '<c t="inlineStr"><is><t>' + value + '</t></is></c>';
                                    });
                                    rowXml += '</row>';
                                    sheet.childNodes[0].childNodes[1].innerHTML += rowXml;
                                });
                            }
                        <?php endif; ?>
                    },
                    {
                        text: 'Export XML',
                        className: 'btn-xml-export',
                        action: function(e, dt, button, config) {
                            <?php if ($this->request->params['controller'] === 'users'): ?>
                                var url = '<?php echo $this->Html->url(['controller' => 'users', 'action' => 'export']); ?>?format=xml';
                                var search = new URLSearchParams(window.location.search).get('search');
                                if (search) url += '&search=' + encodeURIComponent(search);
                                window.location.href = url;
                            <?php else: ?>
                                var data = dt.buttons.exportData({
                                    modifier: {
                                        page: 'all',
                                        search: 'none'
                                    },
                                    footer: false,
                                    format: {
                                        body: function(data, row, column, node) {
                                            return getExportCellText(node);
                                        }
                                    }
                                });
                                var xml = '<' + '?xml version="1.0" encoding="UTF-8"?' + '>\n<root>\n';
                                var headerNames = data.header.map(function(h, i) {
                                    var name = sanitizeXmlElementName(h);
                                    if (!name.match(/^[a-zA-Z]/)) name = 'col_' + i;
                                    return name;
                                });
                                data.body.forEach(function(row) {
                                    xml += '  <row>\n';
                                    row.forEach(function(val, j) {
                                        xml += '    <' + headerNames[j] + '>' + escapeXml(String(val)) + '</' + headerNames[j] + '>\n';
                                    });
                                    xml += '  </row>\n';
                                });
                                var $tfootRows = $('#exemple tfoot tr');
                                if ($tfootRows.length) {
                                    xml += '  <tfoot>\n';
                                    $tfootRows.each(function() {
                                        xml += '    <summaryRow>\n';
                                        $(this).find('td').each(function(index) {
                                            var content = escapeXml($(this).text().trim());
                                            var tag = headerNames[index] || 'col_' + index;
                                            xml += '      <' + tag + '>' + content + '</' + tag + '>\n';
                                        });
                                        xml += '    </summaryRow>\n';
                                    });
                                    xml += '  </tfoot>\n';
                                }
                                xml += '</root>';
                                var fileName = sanitizeFileName(getPageTitle());
                                var blob = new Blob([xml], {
                                    type: 'application/xml'
                                });
                                var url = URL.createObjectURL(blob);
                                var a = document.createElement('a');
                                a.href = url;
                                a.download = fileName + '.xml';
                                document.body.appendChild(a);
                                a.click();
                                setTimeout(() => {
                                    document.body.removeChild(a);
                                    URL.revokeObjectURL(url);
                                }, 0);
                            <?php endif; ?>
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        text: 'Export PDF',
                        <?php if ($this->request->params['controller'] === 'users'): ?>
                            action: function(e, dt, button, config) {
                                var url = '<?php echo $this->Html->url(['controller' => 'users', 'action' => 'export']); ?>?format=pdf';
                                var search = new URLSearchParams(window.location.search).get('search');
                                if (search) url += '&search=' + encodeURIComponent(search);
                                $('#pdf-print-frame').remove();
                                $('<iframe>', {
                                    id: 'pdf-print-frame',
                                    src: url
                                }).css({
                                    position: 'fixed',
                                    top: 0,
                                    left: 0,
                                    width: '0px',
                                    height: '0px',
                                    border: 'none',
                                    visibility: 'hidden'
                                }).appendTo('body');
                            }
                        <?php else: ?>
                            orientation: 'portrait',
                            pageSize: 'A4',
                            exportOptions: {
                                footer: true,
                                format: {
                                    body: function(data, row, column, node) {
                                        return getExportCellText(node);
                                    }
                                }
                            },
                            customize: function(doc) {
                                doc.content[0].alignment = 'center';
                                doc.content[0].fontSize = 14;
                                doc.content[0].margin = [0, 0, 0, 10];
                                var tableNode;
                                doc.content.forEach(function(item) {
                                    if (item.table) tableNode = item;
                                });
                                if (!tableNode) return;
                                var colCount = tableNode.table.body[0].length;
                                tableNode.table.widths = Array(colCount).fill('*');
                                doc.pageMargins = [10, 20, 10, 15];
                                tableNode.table.body[0].forEach(function(cell) {
                                    cell.fillColor = '#343a40';
                                    cell.color = '#ffffff';
                                    cell.bold = true;
                                });
                                tableNode.layout = {
                                    paddingLeft: function() {
                                        return 3;
                                    },
                                    paddingRight: function() {
                                        return 3;
                                    },
                                    paddingTop: function() {
                                        return 2;
                                    },
                                    paddingBottom: function() {
                                        return 2;
                                    },
                                    hLineWidth: function() {
                                        return 0.5;
                                    },
                                    vLineWidth: function() {
                                        return 0.5;
                                    },
                                    hLineColor: function() {
                                        return '#cccccc';
                                    },
                                    vLineColor: function() {
                                        return '#cccccc';
                                    }
                                };
                                var $table = $('#exemple');
                                $table.find('thead tr').each(function(headerIndex) {
                                    $(this).find('th').each(function(cellIndex) {
                                        if (doc.content[1].table.body[headerIndex] && doc.content[1].table.body[headerIndex][cellIndex]) {
                                            var pdfCell = doc.content[1].table.body[headerIndex][cellIndex];
                                            if (typeof pdfCell === 'string') {
                                                pdfCell = {
                                                    text: pdfCell
                                                };
                                                doc.content[1].table.body[headerIndex][cellIndex] = pdfCell;
                                            }
                                            pdfCell.fillColor = '#343a40';
                                            pdfCell.color = '#ffffff';
                                            pdfCell.bold = true;
                                        }
                                    });
                                });
                                $table.find('tbody tr').each(function(rowIndex) {
                                    var $row = $(this);
                                    $row.find('td').each(function(cellIndex) {
                                        var $cell = $(this);
                                        var pdfRowIndex = rowIndex + 1;
                                        if (doc.content[1].table.body[pdfRowIndex] && doc.content[1].table.body[pdfRowIndex][cellIndex]) {
                                            var pdfCell = doc.content[1].table.body[pdfRowIndex][cellIndex];
                                            if (typeof pdfCell === 'string') {
                                                pdfCell = {
                                                    text: pdfCell
                                                };
                                                doc.content[1].table.body[pdfRowIndex][cellIndex] = pdfCell;
                                            }
                                            var computedStyle = window.getComputedStyle($cell[0]);
                                            var bgColor = computedStyle.backgroundColor;
                                            var textColor = computedStyle.color;
                                            var styleAttr = $cell.attr('style');
                                            if (styleAttr) {
                                                var bgMatch = styleAttr.match(/background-color\s*:\s*([^;]+)/i);
                                                if (bgMatch) bgColor = bgMatch[1].trim();
                                                var colorMatch = styleAttr.match(/(?:^|;)\s*color\s*:\s*([^;]+)/i);
                                                if (colorMatch) textColor = colorMatch[1].trim();
                                            }
                                            if (bgColor && bgColor !== 'rgba(0, 0, 0, 0)' && bgColor !== 'transparent') {
                                                var finalBgColor = bgColor.startsWith('#') ? bgColor : rgbToHex(bgColor);
                                                if (finalBgColor) pdfCell.fillColor = finalBgColor;
                                            }
                                            if (textColor && textColor !== 'rgba(0, 0, 0, 0)') {
                                                var finalTextColor = textColor.startsWith('#') ? textColor : (textColor.startsWith('rgb') ? rgbToHex(textColor) : (textColor === 'white' ? '#ffffff' : (textColor === 'black' ? '#000000' : null)));
                                                if (finalTextColor) pdfCell.color = finalTextColor;
                                            }
                                            if (!pdfCell.color) pdfCell.color = pdfCell.fillColor ? '#ffffff' : '#666666';
                                        }
                                    });
                                });
                                var footerStartIndex = $table.find('thead tr').length + $table.find('tbody tr').length;
                                $table.find('tfoot tr').each(function(footerRowIndex) {
                                    var $row = $(this);
                                    var pdfRowIndex = footerStartIndex + footerRowIndex;
                                    while (doc.content[1].table.body.length <= pdfRowIndex) {
                                        var newRow = [];
                                        for (var i = 0; i < colCount; i++) newRow.push('');
                                        doc.content[1].table.body.push(newRow);
                                    }
                                    $row.find('td, th').each(function(cellIndex) {
                                        var $cell = $(this);
                                        var colspan = parseInt($cell.attr('colspan') || 1);
                                        for (var span = 0; span < colspan; span++) {
                                            var actualCellIndex = cellIndex + span;
                                            if (doc.content[1].table.body[pdfRowIndex] && actualCellIndex < colCount) {
                                                var pdfCell = doc.content[1].table.body[pdfRowIndex][actualCellIndex];
                                                if (typeof pdfCell === 'string') {
                                                    pdfCell = {
                                                        text: span === 0 ? $cell.text().trim() : ''
                                                    };
                                                    doc.content[1].table.body[pdfRowIndex][actualCellIndex] = pdfCell;
                                                } else pdfCell.text = span === 0 ? $cell.text().trim() : '';
                                                pdfCell.bold = true;
                                                pdfCell.color = pdfCell.fillColor ? '#ffffff' : '#666666';
                                            }
                                        }
                                    });
                                });
                                var tableNode2 = doc.content.find(c => c.table);
                                tableNode2.table.body.forEach(function(row, rowIndex) {
                                    row.forEach(function(cell, colIndex) {
                                        if (typeof cell === 'string') {
                                            row[colIndex] = {
                                                text: cell,
                                                fontSize: 11,
                                                bold: rowIndex === 0
                                            };
                                        } else {
                                            cell.fontSize = 11;
                                            if (rowIndex === 0) cell.bold = true;
                                        }
                                    });
                                });
                                var hiddenIndexes = [];
                                $('#exemple thead th').each(function(index) {
                                    if ($(this).hasClass('hide-pdf') || $(this).data('hide-pdf')) hiddenIndexes.push(index);
                                });
                                hiddenIndexes.sort((a, b) => b - a);
                                hiddenIndexes.forEach(function(index) {
                                    tableNode2.table.body.forEach(function(row) {
                                        row.splice(index, 1);
                                    });
                                    if (tableNode2.table.widths) tableNode2.table.widths.splice(index, 1);
                                });
                            }
                        <?php endif; ?>
                    }
                ]
            });

            new $.fn.dataTable.FixedHeader(table);

            function getPageTitle() {
                var title = $('.f_s_25.f_w_700.dark_text').text().trim();
                return title || document.title || 'tableData';
            }

            function sanitizeFileName(name) {
                return name.replace(/[\/\\:*?"<>|]/g, '_').replace(/\s+/g, '_') || 'tableData';
            }

            function sanitizeXmlElementName(name) {
                if (!name) return 'empty';
                return String(name).replace(/[^a-zA-Z0-9]/g, '_') || 'column';
            }

            function escapeXml(unsafe) {
                return unsafe
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&apos;');
            }
        });
    </script>

    <!-- Générer progress overlay -->
    <div id="generer_overlay" style="display:none;position:fixed;inset:0;z-index:99999;background:rgba(15,23,42,.72);align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:12px;padding:28px 32px;width:min(420px,92vw);box-shadow:0 20px 50px rgba(0,0,0,.35);text-align:center;font-family:inherit;">
            <div style="font-size:18px;font-weight:700;color:#0f172a;margin-bottom:6px;">Génération en cours</div>
            <div id="generer_phase" style="font-size:13px;color:#64748b;margin-bottom:16px;">Préparation…</div>
            <div style="height:12px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin-bottom:10px;">
                <div id="generer_bar" style="height:100%;width:0%;background:linear-gradient(90deg,#2563eb,#06b6d4);transition:width .25s ease;"></div>
            </div>
            <div id="generer_stats" style="font-size:14px;font-weight:600;color:#1e293b;">Users 0/0 (0%)</div>
            <div id="generer_timer" style="font-size:12px;color:#94a3b8;margin-top:8px;">00:00</div>
            <div id="generer_error" style="display:none;margin-top:12px;color:#dc2626;font-size:13px;"></div>
        </div>
    </div>
    <script>
    (function() {
        var overlay = document.getElementById('generer_overlay');
        var phaseEl = document.getElementById('generer_phase');
        var barEl = document.getElementById('generer_bar');
        var statsEl = document.getElementById('generer_stats');
        var timerEl = document.getElementById('generer_timer');
        var errEl = document.getElementById('generer_error');
        var running = false;
        var timerInt = null;
        var startedAt = 0;

        var urlInit = <?php echo json_encode($this->Html->url(['controller' => 'calculs', 'action' => 'progress_init'])); ?>;
        var urlBatch = <?php echo json_encode($this->Html->url(['controller' => 'calculs', 'action' => 'progress_batch'])); ?>;

        function fmtTime(sec) {
            var m = Math.floor(sec / 60);
            var s = sec % 60;
            return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        }

        function setProgress(done, total, percent) {
            barEl.style.width = Math.max(0, Math.min(100, percent)) + '%';
            statsEl.textContent = 'Users ' + done + '/' + total + ' (' + percent + '%)';
        }

        function showOverlay() {
            errEl.style.display = 'none';
            errEl.textContent = '';
            phaseEl.textContent = 'Mise à jour du planning…';
            setProgress(0, 0, 0);
            overlay.style.display = 'flex';
            startedAt = Date.now();
            if (timerInt) clearInterval(timerInt);
            timerInt = setInterval(function() {
                timerEl.textContent = fmtTime(Math.floor((Date.now() - startedAt) / 1000));
            }, 500);
        }

        function hideOverlaySoon() {
            if (timerInt) clearInterval(timerInt);
            setTimeout(function() {
                overlay.style.display = 'none';
                running = false;
            }, 1200);
        }

        function postJson(url, data) {
            return fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: Object.keys(data || {}).map(function(k) {
                    return encodeURIComponent(k) + '=' + encodeURIComponent(data[k]);
                }).join('&'),
                credentials: 'same-origin'
            }).then(function(r) { return r.json(); });
        }

        function runBatches(offset, total) {
            phaseEl.textContent = 'Calcul des heures…';
            return postJson(urlBatch, { offset: offset }).then(function(res) {
                if (!res || !res.success) {
                    throw new Error((res && res.message) || 'Erreur batch');
                }
                setProgress(res.done, res.total, res.percent);
                if (res.finished) {
                    phaseEl.textContent = 'Terminé ✔';
                    setProgress(res.total, res.total, 100);
                    hideOverlaySoon();
                    return;
                }
                return runBatches(res.next_offset, res.total);
            });
        }

        document.addEventListener('click', function(e) {
            var a = e.target.closest ? e.target.closest('#btn_generer_calculs') : null;
            if (!a) return;
            e.preventDefault();
            if (running) return;
            running = true;
            showOverlay();

            postJson(urlInit, {})
                .then(function(res) {
                    if (!res || !res.success) {
                        throw new Error((res && res.message) || 'Erreur initialisation');
                    }
                    phaseEl.textContent = 'Calcul des heures…';
                    setProgress(0, res.total, 0);
                    if (!res.total) {
                        phaseEl.textContent = 'Aucun utilisateur';
                        setProgress(0, 0, 100);
                        hideOverlaySoon();
                        return;
                    }
                    return runBatches(0, res.total);
                })
                .catch(function(err) {
                    phaseEl.textContent = 'Erreur';
                    errEl.style.display = 'block';
                    errEl.textContent = err.message || String(err);
                    running = false;
                    if (timerInt) clearInterval(timerInt);
                });
        });
    })();
    </script>

</body>

</html>