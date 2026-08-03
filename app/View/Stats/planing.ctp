<?php
echo $this->Html->css('date-picker'); //debug($users);
?>
<!-- Include required CSS -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />

<!-- Include required JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.js"></script>

<style type="text/css">
    .item-view {
        padding: 8px;
    }

    @media only screen and (max-width: 700px) {
        .datepicker-here {
            width: 287px;
        }
    }
  #popup_add1 {
            z-index: 104;
        }
 
    .search-date {
        display: flex;
        justify-content: center;
        width: 100%;
        padding: 0px 0 20px;

    }

    .item-view {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    table.dataTable thead th {
        border: 1px solid transparent;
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

    .date-filter {
        display: flex;
        justify-content: center;
        width: 100%;
        border-bottom: 1px solid #dedede;
        margin: 8px 10px 39px;
        padding: 0px 0 32px;
    }

    table.dataTable thead th {
        padding: 5px 0px !important;
    }

    table.dataTable td {
        padding: 5px 0px !important;
    }
</style>
<div class="row">
    <div class="col-8">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">Information</h3>
                    </div>
                </div>
            </div>
            <div class="white_card_body">
                <?php foreach ($typerhs as $typerh): ?>
                    <span class="badge " style="background: <?php echo $typerh["Typerh"]["color"] ?>;"><?php echo $typerh["Typerh"]["name"] ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">Information</h3>
                    </div>
                </div>
            </div>
            <div class="white_card_body">
                <span class="badge " style="background: #03ae4d;">1 Retard</span>
                <span class="badge " style="background: #91d14e;">2 Retard</span>
                <span class="badge " style="background: #d4e00c;">3 Retard</span>
                <span class="badge " style="background: #ffcc00;">+3 Retard</span>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text"><?php echo $title; ?></h3>
            </div>
            <?php if (AuthComponent::user('type') != "TMPA"): ?>
                <div class="page_title_right">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#popup_add">Filter</button>
                    <div class=" btn btn-success ml-10" data-toggle="modal" data-target="#popup_add1" aria-expanded="false">
                        Ajouter un planing
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- start modal ajouter planning  -->
    <div class="modal fade" id="popup_add1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Ajouter un planing</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>
                <div class="modal-body">

                    <div class="row form-group" style="justify-content: center;">
                        <div class="alert alert-danger col-12 " role="alert">
                            <h4 class="alert-heading">Attention !</h4>
                            <p>Ce formulaire excel doit être respecté sinon l'importation ne réussira pas.</p>
                        </div>
                        <?php echo $this->Form->create('User', array("url" => array("controller" => "planings", "action" => "add_with_excel"), "type" => "file", "style" => "width: 100%;"));
                        ?> <div class="row-group"> 
                            <div class="col-md-6">
                                <input type="file" name="data[Planing][file]" id="file" class="file">
                            </div>
                            <div class="col-md-6" style="margin-top: 29px;">
                                <label>Date de début</label>
                                <input type="text" name="data[Planing][date]" class="datepicker-here" data-language="fr" style="width: 100%;" autocomplete="off">
                            </div>
                        </div>



                    </div>
                    <div class="modal-footer">
                        <button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
                        <?php echo $this->Form->end(array('label' => 'Envoyer', 'class' => 'color_button color_button2')); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end modal ajouter planning  -->
    <!-- start modal filter  -->

    <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content ">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Filtrer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo $this->Html->url(array("action" => "planing")); ?>" method="post">
                    <div class="modal-body">
                        <!-- form filter -->

                        <div class='row form-group filter'>
                            <div class="date-filter">
                                <div class="graph">
                                    <div class="form-group">
                                        <label for="daterange">Select Date Range:</label>
                                        <!-- <input type="text" id="daterange" class="form-control" name="daterange" value="" /> -->
                                        <input type="text" id="daterange" class="form-control" name="daterange" value="<?php echo $date_debut . ' / ' . $date_fin; ?>" />

                                    </div>
                                </div>
                            </div>


                            <br>
                            <hr>
                            <?php
                            echo $this->Form->input('genre', array('options' => $filtre["genre"], 'class' => 'form-control',  'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('situation_familiale', array("options" => $filtre["situ"], 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));

                            echo $this->Form->input('Emploi_occupe', array("options" => $filtre["Emploi_occupe"], 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));

                            echo $this->Form->input('type_contrat', array("options" => $filtre["type_contrat"], 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));


                            $types = array("0" => "Choisissez", "Employee" => "Employee", "Supervisor" => "Supervisor", "Admin" => "Admin");
                            echo $this->Form->input('type', array("options" => $types, 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('departement_id', array('class' => 'form-control ', 'label' => 'Zone d’affectation', 'div' => array('class' => 'col-md-4 m-b-25')));
                            ?>
                        </div>
                        <!-- end form filter  -->

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="filter color_button color_button3">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- end modal -->

    <div class="col-lg-12 m-t-25">
        <div class="table-responsive table--no-card ">
            <table class="table table-borderless table-striped text-center" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th>MAT</th>
                        <th>Nom</th>
                        <th>Fonction</th>
                        <th>Catégorie</th>
                        <th>CIN</th>
                        <?php
                        $j = 0;
                        $days = (strtotime($date_fin) - strtotime($date_debut)) / (60 * 60 * 24);
                        for ($i = 0; $i <= $days; $i++) {
                            echo "<th>" . date('d', strtotime($date_debut . " + $i days")) . "</br>";

                            $jours = array("Fri" => "Ve", "Sat" => "Sa", "Sun" => "De", "Mon" => "Lu", "Tue" => "Ma", "Wed" => "Me", "Thu" => "Je");
                            $days = (strtotime($date_fin) - strtotime($date_debut)) / (60 * 60 * 24);
                            for ($j; $j <= $days; $i++) {
                                echo  "<span class='slash'> / </span>" . $jours[date('D', strtotime($date_debut . " + $i days"))] . "</th>";
                                $j++;
                                break;
                            }
                        }



                        ?>

                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo h($user['User']['mat']); ?>&nbsp;</td>
                            <td <?php
                                if ($user["datauser"]["etat"]["RT"] == 1)
                                    echo 'style="background-color: #fff3ae; "';
                                if ($user["datauser"]["etat"]["RT"] == 2)
                                    echo 'style="background-color: #ffd900; "';
                                if ($user["datauser"]["etat"]["RT"] = 3)
                                    echo 'style="background-color: #e36b0b; "';
                                if ($user["datauser"]["etat"]["RT"] >= 3)
                                    echo 'style="background-color: red; "';
                                ?>>
                                <?php echo $this->Html->link($user['User']['name'], array('controller' => 'users', 'action' => 'view', $user["User"]['id'], $date_debut, $date_fin)); ?>&nbsp;</td>
                            <td><?php echo h($user['User']['Emploi_occupe']); ?>&nbsp;</td>
                            <td><?php echo h($user['User']['categorie']); ?>&nbsp;</td>
                            <td><?php echo h($user['User']['CIN']); ?></td>
                            <?php
                            $u = array();
                            for ($i = 0; $i <= $days; $i++) {
                                $kain = 0;
                                foreach ($user["Etat"] as $date => $data) {
                                    $jour = date('dmy', strtotime($date));
                                    $ref = " ";
                                    if (date('dmy', strtotime($date_debut . " + $i days")) == $jour) {
                                        $ref = $data[0]["etat"];
                                        $color = "";
                                        if (isset($data[0]["refplanning_id"])) {
                                            if (isset($refplannings[$data[0]["refplanning_id"]]))
                                                $ref = $refplannings[$data[0]["refplanning_id"]];
                                        }

                                        if ($data[0]["etat"] == "P") {
                                            $color = 'style=" background-color: #03ae4d; color: white; "';
                                            //$ref="P";
                                        }
                                        if ($data[0]["etat"] == "RT") {
                                            $col = "#d4e00c";
                                            if ($data[0]["late_in"] >= 120 && $data[0]["late_in"] < 180)
                                                $col = "#ffcc00";
                                            else if ($data[0]["late_in"] >= 180 && $data[0]["late_in"] < 240)
                                                $col = "#f73636";
                                            $color = 'style=" background-color:' . $col . '; color: white;"';
                                        }
                                        
                                        if ($data[0]["etat"] == "JFP") {
                                            $color = 'style=" background-color: #91d14e; color: white; "';
                                            $ref = $ref . 'F';
                                        }
                                        if ($data[0]["etat"] == "JF") {
                                            $color = 'style=" background-color: #d9d9d9; color: white; "';
                                            $ref = 'JF';
                                        }										
										foreach ($typerhs as $typerh) {
                                            if ($data[0]["etat"] == $typerh["Typerh"]["code"]) 
											{
												$ref=$data[0]["etat"];
                                                $color = 'style=" background-color: ' . $typerh["Typerh"]["color"] . '; color: white; "';
                                                break;
                                            }
                                        }
                                        

                                        echo "<td $color >$ref</td>";
                                        $kain = 1;
                                        break;
                                    }
                                }
                                if ($kain == 0)
                                    echo "<td>&nbsp;</td>";
                            }
                            ?>

                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(function() {
        // Initialiser le date range picker en français
        $('#daterange').daterangepicker({
            opens: 'left',
            autoApply: false,
            showDropdowns: true,
            locale: {
                format: 'YYYY-MM-DD',
                separator: ' / ',
                applyLabel: 'Appliquer',
                cancelLabel: 'Annuler',
                fromLabel: 'De',
                toLabel: 'À',
                customRangeLabel: 'Plage personnalisée',
                weekLabel: 'S',
                daysOfWeek: ['Di', 'Lu', 'Ma', 'Me', 'Je', 'Ve', 'Sa'],
                monthNames: [
                    'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
                    'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
                ],
                firstDay: 1
            }
        }, function(start, end) {
            // Définir manuellement la valeur du champ input avec le format personnalisé
            $('#daterange').val(start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
        });
    });
</script>