<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<?php
echo $this->Html->css('date-picker');
echo $this->Html->css('styleview');
//debug($data);
$present = array();
$absent = array();
if (isset($data["etat"])) {
    foreach ($data["etat"] as $key => $value) {
        if (strtolower($key) == "present") {
            $present[$key]["value"] = $value;
            $present[$key]["color"] = "#00bf79";
        }
        if (strtolower($key) == "retard") {
            $present[$key]["value"] = $value;
            $present[$key]["color"] = "red";
        }
        if (strtolower($key) == "off") {
            $absent[$key]["value"] = $value;
            $absent[$key]["color"] = "#ff9124";
        }
        if (strtolower($key) == "holidays") {
            $absent[$key]["value"] = $value;
            $absent[$key]["color"] = "#ffc233";
        }
        if (strtolower($key) == "absent") {
            $absent[$key]["value"] = $value;
            $absent[$key]["color"] = "#ff3d67";
        }
    }
}
?>


<style>
    body{
        font-family: Poppins;
    }

    .common_date_picker
    {
        display: flex;
        font-size: 17px;
        flex-direction: row;
        align-items:center;
        justify-content: space-between;
        width: 100%;
    }
    table.dataTable thead th, table.dataTable thead td {
        padding: 8px 9px;
        text-align: center;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text" ><?php echo h($departement['Departement']['name']); ?></h3>
                <ol class="breadcrumb page_bradcam mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);"> Gestion de d'épatement</a></li>
                    <li class="breadcrumb-item active"><?php echo h($departement['Departement']['name']); ?></li>
                </ol>
            </div>
            <div class="page_title_right">
                <div class="dropdown common_bootstrap_button ">
                    <span class="dropdown-toggle" id="dropdownMenuButton" data-toggle="dropdown" aria-expanded="false">
                        action
                    </span>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton" >
                        <a class="dropdown-item f_s_16 f_w_600" href="<?php echo $this->Html->url(array('action' => 'edit', $departement['Departement']['id'])); ?>"> Modifié</a>
                        <?php echo $this->Form->postLink('Supprimer', array('action' => 'delete', $departement['Departement']['id']), array('class' => 'dropdown-item f_s_16 f_w_600'), __('Etes-vous sur de vouloir supprimer ?')); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-md-12" style="margin:20px 0">
    <form action="<?php echo $this->Html->url(array("action" => "view", $departement["Departement"]["id"])); ?>" method="get" class="row" style="width:100%">
        <div class="col-md-11">
            <div class="graph">
                <div class=" common_date_picker">
                    Pour des statistiques d'une période précise,veuillez sélectionner une date :
                    <input class="datepicker-here  digits" style="width: 380px;border: 1px solid #b3b6b8;" name="date" type="text" data-range="true" data-multiple-dates-separator="/" placeholder="Date" data-language="fr" autocomplete="off">
                </div>
            </div>
        </div>
        <div class="col-md-1" style="display:flex;align-items:center;flex-direction:row;justify-content: center">
            <button class='item item-view' ><i data-feather="search"></i></button>
        </div>
    </form>
</div>
<div class="col-md-12" style="margin:20px 0">
    <div class="row">
        <div class="col-md-4">
            <div class="graph" style="padding: 23px 10px;">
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
        <div class="col-md-4">
            <div class="graph" style="padding: 23px 10px;">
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
        <div class="col-md-4">
            <div class="row" style="padding:10px">
                <div class="col-12 col-sm-12 col-md-12">
                    <div class="info-box mb-3">
                    <span class="info-box-icon bg-success elevation-1"><i data-feather="clock"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Retard in</span>
                        <span class="info-box-number"> <?php echo $data["retard_in"] . " Min ";?></span>
                    </div>
                    <!-- /.info-box-content -->
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-12">
                    <div class="info-box mb-3">
                    <span class="info-box-icon bg-danger elevation-1"><i data-feather="clock"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Retard out</span>
                        <span class="info-box-number"><?php echo $data["retard_out"] . " Min";?></span>
                    </div>
                    <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-md-12">
    <?php if (!empty($departement['User'])): ?>
        <div class="table-responsive table--no-card ">
            <table class="table " id="example">
                <thead class="thead-dark">
                    <tr>
                        <th>Type</th>
                        <th>Nom</th>
                        <th>MAT</th>
                        <th>Retard</th>
                        <th>Moyenne de Retard</th>
                        <th>Depart anticipée</th>
                        <th>Moyenne anticipée</th>
                        <th>PRESENT</th>
                        <th>RETARD</th>
                        <th>ABSENT</th>
                        <th>OFF</th>
                        <th>Congé</th>
                        <th>HT</th>
                        <th>HTT</th>
                        <th>#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    foreach ($users as $user): $datauser=$user["datauser"];
                        ?>
                        <tr>
                            <td><?php echo $user["User"]['type']; ?></td>
                            <td><?php echo $user["User"]['name']; ?></td>
                            <td><?php echo $user["User"]['mat']; ?></td>
                            <td><?php echo abs($datauser["retard_in"]) . " Min"; ?></td>
                            <td><?php echo abs(ceil($datauser["retard_in"] / $datauser["total"])) . " Min"; ?></td>
                            <td><?php echo $datauser["retard_out"]." Min"; ?></td>
                            <td><?php echo abs(ceil($datauser["retard_out"] / $datauser["total"])) . " Min"; ?></td>
                            <td><?php
                                if (isset($datauser["etat"]["PRESENT"]))
                                    echo $datauser["etat"]["PRESENT"];
                                else
                                    echo 0;
                                ?></td>
                            <td><?php
                                if (isset($datauser["etat"]["RETARD"]))
                                    echo $datauser["etat"]["RETARD"];
                                else
                                    echo 0;
                                ?></td>
                            <td><?php
                                if (isset($datauser["etat"]["ABSENT"]))
                                    echo $datauser["etat"]["ABSENT"];
                                else
                                    echo 0;
                                ?></td>
							 <td><?php
                                if (isset($datauser["etat"]["OFF"]))
                                    echo $datauser["etat"]["OFF"];
                                else
                                    echo 0;
                                ?></td>
                            
                            <td><?php
                                if (isset($datauser["etat"]["HOLI"]))
                                    echo $datauser["etat"]["HOLI"];
                                else
                                    echo 0;
                                ?></td>
							<td><?php echo floor($datauser["heure_travail"]/60)."H".$datauser["heure_travail"]%60 ."min"; ?></td>
							<td><?php echo floor($datauser["heure_travail_theorique"]/60)."H".$datauser["heure_travail_theorique"]%60 ."min"; ?></td>
                            <td>
                                <a class='btn btn-info' href="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'view', $user["User"]['id'])); ?>?date=<?php echo $date_debut."%2F".$date_fin; ?>">Voir</a>
                            </td>
							
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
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
            datasets: [
                {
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
                },
            ],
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
            datasets: [
                {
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

                },
            ],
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
    $(document).ready(function() {
    $('#example').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ]
    } );
} );
</script>