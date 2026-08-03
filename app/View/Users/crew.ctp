<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js" ></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.js" ></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.css"/>
<?php
    echo $this->Html->css('date-picker');
?>
<style>
    body{
        font-family: Poppins;
    }
    .table-responsive{
        background: white;
        border-radius: 20px;
    }
    .graph{
        background:white;
        border-radius:15px;
        padding:10px;
        display: flex;
        flex-direction: row;
    }
    .item-view{
        background: #85e0bf;
        padding: 15px;
        width: 60px;
        text-align: center;
        border-radius: 10px;
        color: white;
        border: 1px solid #35ae4f;
    }
    #presence,#absent{
        height: 150px!important;
        width: 150px!important;
    }
    .table td{
        vertical-align: middle;
    }
    .data{
        display: flex;
        margin-top: 14px;
        flex-direction: column;
        margin-left: 20px;
    }
    .detail{
        font-size: 13px;
        display: flex;
        flex-direction: row;
        font-family: "Poppins";
        color:#888888;
        font-weight: 500;
    }
    .colorsetat{
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
    }
    .colorspersonne{
        display: flex;
        flex-direction: column;   
        margin-top: 8%;
    }
    .circle{
        width:10px;
        height:10px;
        margin-right:5px;
        border-radius:50%;
    }
    .detail svg{
        margin-right:7px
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
    padding: 16px 12px;
    }
</style>

    <div class="col-12" style="margin:20px">
        <form action="<?php echo $this->Html->url(array("action"=>"crew"));?>" method="post" class="row" style="width:100%">
            <div class="col-md-11">
                <div class="graph">
                    <div class=" common_date_picker">
                        Pour des statistiques d'une période précise,veuillez sélectionner une date :
                        <input class="datepicker-here  digits" style="width: 524px;border: 1px solid #b3b6b8;" value="<?php echo "$date_debut/$date_fin"; ?>" name="date" type="text" data-range="true" data-multiple-dates-separator="/" placeholder="Date" data-language="fr" autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="col-md-1" style="display:flex;align-items:center;flex-direction:row;justify-content: center">
                <button class='item item-view' ><i data-feather="search"></i></button>
            </div>
        </form>
    </div>

<div class="col-md-12">
    <?php if (!empty($users)): ?>
        <div class="table-responsive table--no-card ">
            <table class="table table-borderless table-striped table-earning" id="example">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Mat</th>
                        <th>Retard</th>
                        <th>JT</th>
                        <th>JF</th>
                        <th>R</th>
                        <th>A</th>
                        <th>OFF</th>
                        <th>Congé</th>
                        <th>JTT</th>
                        <th>JTT avec sup</th>
                        <th>HT</th>
                        <th>#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    foreach ($users as $user):
						$totaljourtravailler=$user["datauser"]["etat"]["RETARD"]+$user["datauser"]["etat"]["JF PRESENT"]+$user["datauser"]["etat"]["PRESENT"];
						$sup=0;
						if($user["datauser"]["etat"]["RETARD"]+$user["datauser"]["etat"]["PRESENT"]>26)
							$sup=($user["datauser"]["etat"]["RETARD"]+$user["datauser"]["etat"]["PRESENT"]-26)*1.5;
						$totaljourtravaillerS=$user["datauser"]["etat"]["RETARD"]+$user["datauser"]["etat"]["JF PRESENT"]*2+$user["datauser"]["etat"]["PRESENT"]+$sup;
                        ?>
                        <tr>
                            <td><?php echo $user["User"]['name']; ?></td>
                            <td><?php echo $user["User"]['mat']; ?></td>
                            <td><?php echo abs($user["datauser"]["retard_in"]) . " Min"; ?></td>
                            <td><?php echo $user["datauser"]["etat"]["PRESENT"]+$user["datauser"]["etat"]["RETARD"]."J";?></td>
							<td><?php echo $user["datauser"]["etat"]["JF PRESENT"]."J";?></td>
                            <td
							<?php if($user["datauser"]["etat"]["RETARD"]==1) echo 'style="background-color: yellow; "';
								  if($user["datauser"]["etat"]["RETARD"]==2) echo 'style="background-color: orange; "';
								  if($user["datauser"]["etat"]["RETARD"]>=3) echo 'style="background-color: red; "'; ?>
							><?php echo $user["datauser"]["etat"]["RETARD"]."J";?></td>
                            <td><?php echo $user["datauser"]["etat"]["ABSENT"]."J";?></td>
                            <td><?php echo $user["datauser"]["etat"]["OFF"]."J";?></td>
                            <td><?php echo $user["datauser"]["etat"]["HOLIDAYS"]."J"; ?></td>
							<td><?php echo $totaljourtravailler."J"; ?></td>
							<td><?php echo $totaljourtravaillerS."J"; ?></td>
							<td><?php echo $this->requestAction("parms/get_heure_from_min/".$user["datauser"]["heure_travail"]); ?></td>
                            <td>
                                <?php echo $this->Html->link('Voir', array('controller' => 'users', 'action' => 'view', $user["User"]['id'],$date_debut,$date_fin), array('class' => 'btn btn-info')); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<script src="https://unpkg.com/feather-icons"></script>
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
            responsive: true,
            cutoutPercentage: 80,
            legend: {
                display: false
            },
            plugins: {
                title: {
                    display: true,
                    text: 'La présence',
                    padding: {
                        top: 10,
                        bottom: 30
                    }
                },
                datalabels: {
                    formatter: (value) => {
                        return value + '%';
                    }
                }
            }
        }
    });
    var ctx = document.getElementById('absent');
    var myChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [
                {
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
            cutoutPercentage: 80,
            legend: {
                display: false,
            },
            plugins: {
                datalabels: {
                    formatter: (value) => {
                        return value + '%';
                    }
                }
            },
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