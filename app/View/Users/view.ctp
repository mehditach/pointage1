<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<?php
echo $this->Html->css('date-picker');
echo $this->Html->css('styleview');

?>
<style>
    .widget-user-2 .widget-user-header {
        border-top-left-radius: .25rem;
        border-top-right-radius: .25rem;
        padding: 1rem;
    }

    .bg-warning,
    .bg-warning>a {
        color: #1f2d3d !important;
    }

    .elevation-2 {
        box-shadow: 0 3px 6px rgba(0, 0, 0, .16), 0 3px 6px rgba(0, 0, 0, .23) !important;
    }

    .img-circle {
        border-radius: 50%;
    }

    .widget-user-2 .widget-user-desc,
    .widget-user-2 .widget-user-username {
        margin-left: 75px;
    }

    .widget-user-2 .widget-user-username {
        font-size: 25px;
        font-weight: 300;
        margin-bottom: 5px;
        margin-top: 5px;
    }

    .widget-user-2 .widget-user-desc,
    .widget-user-2 .widget-user-username {
        margin-left: 75px;
    }

    .widget-user-2 .widget-user-desc {
        margin-top: 0;
    }

    .badge {
        display: inline-block;
        padding: 7px 10px;
        font-size: 80%;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: .25rem;
        transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }

    .color_button {
        padding: 5px 20px;
        margin: 0px 5px 6px 5px
    }

    .item-view {
        padding: 8px;
    }

    @media only screen and (max-width: 700px) {
        .datepicker-here {
            width: 287px;
        }
    }

    .search-date {
        display: flex;
        justify-content: center;
    }

    .item-view {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    table.dataTable tbody td {
        padding: 10px 7px;

    }

    .user-header-flex {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* PHOTO */
    .user-photo-rect {
        width: 80px;
        height: 80px;
        border-radius: 6px;
        overflow: hidden;
        background: #f5f5f5;
        border: 2px solid rgba(255, 255, 255, 0.4);
        flex-shrink: 0;
    }

    .user-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* USER INFO */
    .user-info {
        margin-left: 15px;
        flex-grow: 1;
    }

    .user-info h3,
    .user-info h5 {
        color: #fff;
        margin: 0;
    }

    /* ACTION BUTTONS */
    .user-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .user-actions .color_button,
    .user-actions .btn {
        margin: 0;
    }


    .name_class {
        display: inline-block;
    }

    .name_class h3,
    .name_class h5 {
        color: white;
    }

    .column {
        border-right: 1px solid #eeeeee;
    }

    /*btn show more and less*/
    .show_more,
    .show_less {
        padding: 3px 8px;
        float: right;
        position: absolute;
        bottom: 0;
        right: 0;
        opacity: 0.5;
        padding: 0px 4px;
    }

    .show_less {
        display: none;
    }

    .rem {
        width: 200px;
        height: 43px;
        overflow: hidden;
        position: relative;
    }

    .btn-reset {
        display: inline-block;
        text-align: center;
        display: block;
        color: #fff;
        line-height: 40px;
        background: #65b8ff;
        font-size: 15px;
        -webkit-transition: 0.3s;
        -moz-transition: 0.3s;
        -ms-transition: 0.3s;
        -o-transition: 0.3s;
        transition: 0.3s;
        -webkit-box-shadow: 0px 10px 20px 0px rgba(76, 110, 248, 0.4);
        -moz-box-shadow: 0px 10px 20px 0px rgba(76, 110, 248, 0.4);
        box-shadow: 0px 10px 20px 0px rgba(76, 110, 248, 0.4);
        position: fixed;
        z-index: 1000;
        bottom: 20px;
    }

    .btn-reset:hover {
        color: #fff;
        line-height: 40px;
        background: #3499f1ff;
    }
</style>
<?php
$present = array();
$absent = array();
if (isset($user["datauser"]["etat"])) {
    foreach ($user["datauser"]["etat"] as $key => $value) {
        if ($key == "P") {
            $present[$key]["value"] = $value;
            $present[$key]["color"] = "#00bf79";
        }
        if ($key == "R") {
            $present[$key]["value"] = $value;
            $present[$key]["color"] = "red";
        }
        if ($key == "C") {
            $absent[$key]["value"] = $value;
            $absent[$key]["color"] = "#ff9124";
        }
        if ($key == "JF") {
            $absent[$key]["value"] = $value;
            $absent[$key]["color"] = "#ffc233";
        }
        if ($key == "A") {
            $absent[$key]["value"] = $value;
            $absent[$key]["color"] = "#ff3d67";
        }
    }
}
?>
<a class="btn btn-reset" href="<?php echo $this->Html->Url(array('action' => 'reset_pointage_user', $user['User']['id'])); ?>">
    <i class="fa-solid fa-arrow-rotate-right"></i> Traiter
</a>
<div class="search-date">
    <form action="#" method="get" class="row" style="background: white;margin:20px 0;border-radius:15px;padding: 10px 29px;">
        <div class="graph">
            <div class=" common_date_picker">
                sélectionner une date :
<input class="datepicker-here  digits" style="width: 524px;border: 1px solid #b3b6b8;" name="date" type="text" data-range="true" data-multiple-dates-separator=" - " placeholder="Date" data-language="fr" autocomplete="off">            </div>
        </div>
        <button class='item item-view'><i data-feather="search"></i></button>
    </form>
</div>

<!-- modal archiver -->
<div class="modal fade" id="modalarchiver" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Archiver</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger" role="alert">
                    Voulez-vous archiver cet utilisateur ?
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Non fermer</button>
                <?php echo $this->Html->link('Archiver', array('action' => 'archive', $user['User']['id'], -1), array('class' => 'btn btn-success')); ?>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ajouter une remarque</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php echo $this->Form->create('Remarque', array("url" => array("controller" => "remarques", "action" => "add"))); ?>
                <div class='row form-group'>
                    <?php echo $this->Form->input('com', array('label' => "Remarque", 'class' => 'form-control', 'div' => array('class' => 'col-md-12 m-b-25')));
                    echo $this->Form->hidden('user_id', array('value' => $user["User"]["id"]));
                    ?>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                <?php echo $this->Form->end(array('label' => 'Envoyer', 'class' => 'btn btn-success')); ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 row" style="margin-top:10px;">
        <div class="col-md-6">
            <!-- Widget: user widget style 2 -->
            <div class="card card-widget widget-user-2">
                <div class="widget-user-header bg-primary user-header-flex">

                    <!-- LEFT: photo -->
                    <div class="user-photo-rect">
                        <?php if (!empty($user['User']['photo'])): ?>
                            <img
                                src="<?= $this->webroot ?>photos/<?= h($user['User']['photo']) ?>"
                                alt="Photo"
                                class="user-photo">
                        <?php else: ?>
                            <img
                                src="<?= $this->webroot ?>photos/default.jpg"
                                alt="No photo"
                                class="user-photo">
                        <?php endif; ?>
                    </div>

                    <!-- CENTER: name -->
                    <div class="user-info">
                        <h3 class="widget-user-username"><?php echo h($user['User']['name']); ?></h3>
                        <h5 class="widget-user-desc"><?php echo h($user['User']['type']); ?></h5>
                    </div>

                    <!-- RIGHT: actions -->
                    <div class="user-actions">
                        <?php
                        echo $this->Html->link(
                            'Modifier',
                            ['action' => 'edit', $user['User']['id']],
                            ['class' => 'color_button color_button3']
                        );

                        echo $this->Html->link(
                            'Vider planing',
                            ['controller' => 'planings', 'action' => 'deleteallplainig', $user['User']['id'], $date_debut, $date_fin],
                            ['class' => 'color_button color_button3']
                        );

                        if ($user["User"]["archive"] != 1) {
                            echo $this->Html->link(
                                'Activer',
                                ['action' => 'archive', $user['User']['id'], 1],
                                ['class' => 'color_button color_button2']
                            );
                        } else {
                        ?>
                            <button type="button" class="color_button color_button2" data-toggle="modal" data-target="#modalarchiver">
                                Archiver
                            </button>
                        <?php } ?>

                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                            Ajouter une remarque
                        </button>
                    </div>

                </div>

                <div class="card-body  p-2">
                    <div class="row">
                        <?php $k = 0; ?>
                        <div class="col-md-6 column">
                            <ul class="nav flex-column ul_<?php echo $k++; ?>">
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link">
                                        Matricule <span class="float-right badge"><?php echo h($user['User']['mat']); ?></span>
                                    </a>
                                </li>

                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link">
                                        Identifiant <span class="float-right badge"><?php echo h($user['User']['username']); ?></span>
                                    </a>
                                </li>
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link">
                                        Genre <span class="float-right badge"><?php echo h($user['User']['genre']); ?></span>
                                    </a>
                                </li>
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link"> CIN <span class="float-right badge"><?php echo h($user['User']['CIN']); ?></span></a>
                                </li>
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link"> N° CNSS <span class="float-right badge"><?php echo h($user['User']['CNSS']); ?></span></a>
                                </li>

                                <!-- <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link"> Age/Lieu <span class="float-right badge">
                                            <?php
                                            $age = floor((time() - strtotime($user['User']['date_naissance'])) / (60 * 60 * 24 * 365));
                                            echo $age . " an (" . $user['User']['lieu_naissance'] . ")"; ?></span></a>
                                </li> -->
                            </ul>
                            <!-- <ul class="nav flex-column">
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link"> Situation familiale<span class="float-right badge"><?php echo $user['User']['situation_familiale'] . " (" . $user['User']['nbenfants'] . ")"; ?></span></a>
                                </li>


                            </ul> -->
                        </div>
                        <div class="col-md-6 column">

                            <ul class="nav flex-column">
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link"> Departement <span class="float-right badge"><?php echo $user['Departement']['name']; ?></span></a>
                                </li>
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link">Emploi occupé<span class="float-right badge"><?php echo h($user['User']['Emploi_occupe']); ?></span></a>
                                </li>
                                <!-- <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link">Type de contrat<span class="float-right badge"><?php echo h($user['User']['type_contrat']); ?></span></a>
                                </li> -->

                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link"> Date d'embauche<span class="float-right badge"><?php echo h($user['User']['date_emboche']); ?></span></a>
                                </li>
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link"> Date fin contrat<span class="float-right badge"><?php echo h($user['User']['date_fincontrat']); ?></span></a>
                                </li>

                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link">
                                        Heure travaille <span class="float-right badge  bg-danger"><?php echo $this->requestAction("parms/get_heure_from_min/" . $user["datauser"]["heure_travail"]); ?></span>
                                    </a>
                                </li>
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link">
                                        Heure travaille théorique <span class="float-right badge  bg-success"><?php echo $this->requestAction("parms/get_heure_from_min/" . $user["datauser"]['heure_travail_theorique']); ?></span>
                                    </a>
                                </li>
                                <li class="nav-item <?php echo $k++; ?>">
                                    <a class="nav-link" style="display:block;">
                                        Couleur pointage (etat)
                                        <span class="float-right" style="margin-top:4px;">
                                            <span class="positive_cls" style="font-size:11px;">IN (1)</span>
                                            <span class="nigative_cls" style="font-size:11px;">OUT (0)</span>
                                            <span class="dynamic_cls" style="font-size:11px;">Dyn (-1)</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- /.widget-user -->
            </div>
        </div>
        <div class="col-md-6" style="margin:0px 0">
            <div class="row">
                <div class="col-md-12" style="margin-top:10px;">
                    <div class="graph mb-3" style="padding: 23px 10px;">
                        <canvas id="presence" width="200" height="200"></canvas>
                        <div class="data">
                            <div class="colorsetat">
                                <?php
                                foreach ($present as $key => $value) {
                                    $color = $present[$key]["color"];
                                    echo "<h4 class='detail' style='margin-right: 17px;'><span class='circle' style=background:$color></span>" . $key . "</h4>";
                                }
                                ?>
                            </div>
                            <div class="colorspersonne">
                                <?php
                                foreach ($present as $key => $value) {
                                    $nb = $present[$key]["value"];
                                    $color = $present[$key]["color"];
                                    echo "<h4 class='detail' style='color:#5c5c5c;margin-right: 25px;font-size: 19px;'><i data-feather='clock' style=color:$color></i> $nb Jours</h4>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-md-12" style="margin-top:10px;">
                    <div class="graph mb-3" style="padding: 23px 10px;">
                        <canvas id="absent" width="200" height="200"></canvas>
                        <div class="data">
                            <div class="colorsetat">
                                <?php
                                foreach ($absent as $key => $value) {
                                    $color = $absent[$key]["color"];
                                    echo "<h4 class='detail' style='margin-right: 25px;'><span class='circle' style=background:$color></span>" . $key . "</h4>";
                                }
                                ?>
                            </div>
                            <div class="colorspersonne">
                                <?php
                                foreach ($absent as $key => $value) {
                                    $nb = $absent[$key]["value"];
                                    $color = $absent[$key]["color"];
                                    echo "<h4 class='detail' style='color:#5c5c5c;margin-right: 25px;font-size: 19px;'><i data-feather='clock' style=color:$color></i> $nb Jours</h4>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-6 info-box mb-3">
                            <span class="info-box-icon bg-success elevation-1"><i data-feather="clock"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">Retard</span>
                                <span class="info-box-number"> <?php
                                                                echo "<span>" . $user["datauser"]["retard_in"] . " Min  </span>";
                                                                echo "<span>Moyenne  :" . ceil($user["datauser"]["retard_in"] / $user["datauser"]["totalpresent"]) . " Min </span>";
                                                                ?></span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <div class="col-6 info-box mb-3">
                            <span class="info-box-icon bg-danger elevation-1"><i data-feather="clock"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">Départ anticipé</span>
                                <span class="info-box-number"><?php
                                                                echo "<span>" . $user["datauser"]["retard_out"] . " Min </span>";
                                                                echo "<span>Moyenne  :" . ceil($user["datauser"]["retard_out"] / $user["datauser"]["totalpresent"]) . " Min </span>";
                                                                ?></span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php if (isset($user['Etat'])) : ?>
        <div class="table-responsive table--no-card " style="margin: 20px 0px;">
            <div>
                <button></button>
            </div>
            <table class="table table-borderless table-striped table-earning" id="exemple1">
                <thead class="thead-dark">
                    <tr>
                        <th width="9%">Date</th>
                        <th>Type</th>
                        <th>P IN</th>
                        <th>P OUT</th>
                        <th>Etat</th>
                        <th>IN</th>
                        <th>OUT</th>
                        <th>Date pointage</th>
                        <th>H T</th>
                        <th>Remarque</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //debug($user["Etat"]);exit();
                    $j = 0;
                    foreach ($user['Etat'] as $date => $planings) :

                        foreach ($planings as $planing) :
                    ?>
                            <tr>
                                <td>
                                    <a href="#modalDate" class="date_change" data-toggle="modal" data-target="#modalDate" data-date="<?php echo h($date); ?>"><?php
                                        $joursFr = [
                                            'Monday' => 'Lundi', 'Tuesday' => 'Mardi', 'Wednesday' => 'Mercredi',
                                            'Thursday' => 'Jeudi', 'Friday' => 'Vendredi', 'Saturday' => 'Samedi', 'Sunday' => 'Dimanche'
                                        ];
                                        $jourEn = date('l', strtotime($date));
                                        echo h($date . ' ' . (isset($joursFr[$jourEn]) ? $joursFr[$jourEn] : $jourEn));
                                    ?></a>
                                </td>
                                <td><?php if (isset($planing['type'])) echo $planing['type']; ?>&nbsp;</td>
                                <td><?php echo $planing['planing_in']; ?>&nbsp;</td>
                                <td><?php echo $planing['planing_out']; ?>&nbsp;</td>
                                <td><?php echo $planing['etat']; ?>&nbsp;</td>
                                <td><?php
                                    echo $planing['in'];
                                    $myclass = "positive_cls";
                                    if ($planing['late_in'] != "") {
                                        if ($planing['late_in'] > -1)
                                            $myclass = "nigative_cls";
                                    ?><span class=" <?php echo $myclass; ?>">
                                            <?php echo $planing['late_in'] . 'min'; ?></span>
                                    <?php } ?></td>
                                <td><?php
                                    echo $planing['out'];
                                    if ($planing['late_out'] != "") {
                                        $myclass = "nigative_cls";
                                        if ($planing['late_out'] > -1)
                                            $myclass = "positive_cls";
                                    ?><span class="<?php echo $myclass; ?>"><?php echo $planing['late_out'] . 'min'; ?></span>
                                    <?php } ?>
                                </td>
                                <td><?php
                                    $dates = explode("||", $planing['dates']);
                                    $etatsPunch = isset($planing['dates_etat'])
                                        ? explode("||", $planing['dates_etat'])
                                        : [];
                                    $i = 0;
                                    foreach ($dates as $d) {
                                        if ($d === '' || $d === null) {
                                            $i++;
                                            continue;
                                        }
                                        $punchEtat = isset($etatsPunch[$i]) ? (int)$etatsPunch[$i] : null;
                                        if ($punchEtat === 1) {
                                            $myclass = "positive_cls"; // green = IN
                                        } elseif ($punchEtat === 0) {
                                            $myclass = "nigative_cls"; // red = OUT
                                        } elseif ($punchEtat === -1) {
                                            $myclass = "dynamic_cls"; // blue = dynamic
                                        } else {
                                            // fallback: position (odd/even)
                                            $myclass = ($i % 2 == 1) ? "nigative_cls" : "positive_cls";
                                        }
                                        $i++;
                                        echo "<span class='$myclass'>$d";
                                        if (AuthComponent::user("type") == "Admin")
                                            echo $this->Html->link("-", array("action" => "deletepointage", $user["User"]["id"], $date . " " . str_replace(":", "_", $d)));
                                        echo "</span>";
                                    }
                                    ?>&nbsp;</td>
                                <td><?php $heure_travail = $this->requestAction("parms/get_heure_from_min/" . $planing['heure_travail']);
                                    echo $heure_travail; ?></td>

                                <td>
                                    <div class="rem rem<?php echo $j; ?>">
                                        <?php $rem = "";
                                        foreach ($remarques as $r) {
                                            if ($r["Remarque"]["date_pointage"] == $date) {
                                                $rem = $rem . $r["Remarque"]["com"] . "<br>";
                                            }
                                        }
                                        echo $rem;
                                        if (str_word_count($rem) > 7) { ?>
                                            <button onclick="show_more(<?php echo $j; ?>)" class="show_more show_more<?php echo $j; ?> btn btn-primary" type="button"><i class="ti-plus"></i></button>
                                            <button onclick="show_less(<?php echo $j; ?>)" class="show_less show_less<?php echo $j; ?> btn btn-primary" type="button"><i class="ti-minus"></i></button>
                                        <?php }

                                        ?>
                                    </div>
                                </td>
                            </tr>
                    <?php
                        endforeach;
                        $j++;
                    endforeach;
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php
    if (isset($remarques)) : ?>
        <div class="table-responsive table--no-card " style="margin: 20px 0px;">
            <table class="table table-borderless table-striped table-earning">
                <thead class="thead-dark">
                    <tr>
                        <th>Responsable</th>
                        <th>Remarque</th>
                        <th>Date</th>
                        <th>#</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($remarques as $remarque) : ?>
                        <tr>
                            <td><?php echo $remarque["Remarque"]['responsable']; ?>&nbsp;</td>
                            <td><?php echo $remarque["Remarque"]['com']; ?>&nbsp;</td>
                            <td><?php echo $remarque["Remarque"]['created']; ?>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
</div>
<?php endif; ?>

<script src="https://unpkg.com/feather-icons"></script>
<?php
echo $this->Html->script('apex-chart2');
echo $this->Html->script('apex_dashboard');

?>
<script>
    feather.replace()
</script>
<script>
    var ctx = document.getElementById('presence');
    var myChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [
                    <?php
                    $present_data = "";
                    foreach ($present as $key => $value) {
                        $present_data .= $present[$key]["value"] . ",";
                    }
                    echo rtrim($present_data, ",");
                    ?>
                ],
                borderWidth: 2,
                backgroundColor: [
                    <?php
                    $present_data = "";
                    foreach ($present as $key => $value) {
                        $color = $present[$key]['color'];
                        $present_data .= "'$color'" . ",";
                    }
                    echo rtrim($present_data, ",");
                    ?>
                ],
            }, ],
            labels: [<?php
                        $present_data = "";
                        foreach ($present as $key => $value) {
                            $present_data .= "'$key'" . ",";
                        }
                        echo rtrim($present_data, ",");
                        ?>],
        },
        options: {
            cutoutPercentage: 60,
            legend: {
                display: false
            },
            title: {
                display: true,
                text: "La présence",
                fontSize: 30,
            },
            tooltips: {
                titleFontSize: 25,
                bodyFontSize: 30,
                xPadding: 8,
                yPadding: 8
            }
        }
    });
    var ctx = document.getElementById('absent');
    var myChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                label: '# of Votes',
                data: [<?php
                        $absent_data = "";
                        foreach ($absent as $key => $value) {
                            $absent_data .= $absent[$key]["value"] . ",";
                        }
                        echo rtrim($absent_data, ",");
                        ?>],
                borderWidth: 2,
                backgroundColor: [<?php
                                    $absent_data = "";
                                    foreach ($absent as $key => $value) {
                                        $color = $absent[$key]['color'];
                                        $absent_data .= "'$color'" . ",";
                                    }
                                    echo rtrim($absent_data, ",");
                                    ?>],

            }, ],
            labels: [<?php
                        $absent_data = "";
                        foreach ($absent as $key => $value) {
                            $absent_data .= "'$key'" . ",";
                        }
                        echo rtrim($absent_data, ",");
                        ?>],
        },
        options: {
            responsive: true,
            cutoutPercentage: 60,
            legend: {
                display: false,
            },
            title: {
                display: true,
                text: "L'absences",
                fontSize: 30,
            },
            tooltips: {
                titleFontSize: 25,
                bodyFontSize: 30,
                xPadding: 8,
                yPadding: 8
            }
        }
    });
</script>


<script type="text/javascript">
    $(".date_change").click(function(event) {
        var ahref = $(this).data('date') || $.trim($(this).text()).split(' ')[0];
        $("#datetimepicker").val(ahref + " " + "00:00:00")
        console.log(ahref);
    });
</script>
<div class="modal" id="modalDate" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un pointage</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php echo $this->Form->create('User', array("url" => array("action" => "addpointage"))); ?>
                <div class='row form-group'>
                    <?php
                    echo $this->Form->hidden('user_id', array('value' => $user["User"]["id"]));
                    echo $this->Form->hidden('add_by', array('value' => AuthComponent::user("id")));
                    ?>
                    <div class="col-md-12">
                        <?php echo $this->Form->input('pointeuse_id', array("label" => false, 'class' => "form-control", "options" => $pointeuses)); ?>

                    </div>
                    <div class="col-md-12">
                        <?php
                        echo $this->Form->input('com', array("label" => false, 'class' => "form-control", "type" => "textarea"));
                        ?>
                    </div>
                    <div class="col-md-12">
                       <?php
                        echo $this->Form->text('date', [
                               'class' => 'form-control datetimepicker placeholder-yellow',

                            'autocomplete' => 'off',
                            'placeholder' => 'Choisir une date'
                        ]);
                        ?>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <?php echo $this->Form->end(array('label' => 'Confirm', 'class' => 'btn btn-success')); ?>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>


<?php
echo $this->Html->css('jquery.datetimepicker.full');
?>
<script type="text/javascript">
    jQuery(document).ready(function() {
        'use strict';
        var count = <?php echo $k; ?>;

        for (var i = 0; i <= count; i++) {
            var element = $("." + i + " a span").text();
            if (element == "") {
                $("." + i).remove();

            }
            if ($("." + i).parent() == "") {
                $("." + i).parent().parent().remove();
            }


        }
    });
</script>



<script type="text/javascript">
    function show_more(des_id) {
        $('.rem' + des_id).css('height', 'auto');
        $('.show_less' + des_id).css('display', 'block');
        $('.show_more' + des_id).css('display', 'none');
    }

    function show_less(des_id) {
        $('.rem' + des_id).css('height', '43px');
        $('.show_less' + des_id).css('display', 'none');
        $('.show_more' + des_id).css('display', 'block');
    }
</script>