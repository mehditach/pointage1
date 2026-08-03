<?php //debug($datauser); ?>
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
    .bg-warning, .bg-warning>a {
        color: #1f2d3d!important;
    }
    .widget-user-2 .widget-user-image>img {
        float: left;
        height: auto;
        width: 65px;
    }
    .elevation-2 {
        box-shadow: 0 3px 6px rgba(0,0,0,.16),0 3px 6px rgba(0,0,0,.23)!important;
    }
    .img-circle {
        border-radius: 50%;
    }
    .widget-user-2 .widget-user-desc, .widget-user-2 .widget-user-username {
        margin-left: 75px;
    }
    .widget-user-2 .widget-user-username {
        font-size: 25px;
        font-weight: 300;
        margin-bottom: 5px;
        margin-top: 5px;
    }
    .widget-user-2 .widget-user-desc, .widget-user-2 .widget-user-username {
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
        transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;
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
    .search-date{
            display: flex;
    justify-content: center;
    }
    .item-view {
        border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}
</style>
<div class="search-date">
<form action="#" method="get" class="row" style="background: white;margin:20px 0;border-radius:15px;padding: 10px 29px;">
        <div class="graph">
            <div class=" common_date_picker">
                sélectionner une date :
                <input class="datepicker-here  digits" style="width: 524px;border: 1px solid #b3b6b8;" name="date" type="text" data-range="true" data-multiple-dates-separator="/" placeholder="Date" data-language="fr" autocomplete="off">
            </div>
        </div>
        <button class='item item-view' ><i data-feather="search"></i></button>
</form>
</div>
<?php 
        $i=0;
		$totaldpt=array();
		foreach($datas as $name=>$datauser):
			$totaldpt[$name]=array();
		?>
<div class="table-responsive table--no-card " style="margin: 20px 0px;">
		
		<h1><?php echo $name; ?></h1>
        <table class="table table-borderless table-striped table-earning" id="exemple<?php echo $i; ?>">
            <thead class="thead-dark">
                <tr>
                    <th>Mat</th>
                    <th>Nom</th>
					<?php 
					foreach($types as $k=>$v)
							echo "<th>$v($k)</th>"; ?>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
					
                    foreach ($datauser as $user):
						$total=0;
                        ?>
                        <tr>
                            <td><?php echo $user["User"]["mat"]; ?></td>
                            <td><?php echo $user["User"]["name"]; ?></td>
							<?php foreach($types as $k=>$v):
								$nombre=0;
								if(isset($user[$v]))
									$nombre=$user[$v];
								//hada howa dial les heure sup
								$nombre=$nombre*$k;
								$total=$total+$nombre; 
								if(!isset($totaldpt[$name][$v]))
									$totaldpt[$name][$v]=0;
								$totaldpt[$name][$v]=$totaldpt[$name][$v]+$nombre;
								$min=$nombre%60;
								$heure=floor($nombre/60);
								?>
								<td><?php 
								echo "$nombre min";
								if($heure!=0)
									echo "<br>$heure:$min";?>
								</td>
								<?php 
								
							endforeach; ?>
							<td><?php 
							$min=$total%60;
							$heure=floor($total/60);
							echo "$total min";
							if($heure!=0)
								echo "<br>$heure:$min"; ?></td>
                        </tr> 
                        <?php
                endforeach;
                ?>
				<tr>
                    <th>Total</th>
                    <th>-</th>
					<?php 
					$total=0;
					foreach($types as $k=>$v)
					{
						$total=$totaldpt[$name][$v]+$total;
						$min=$totaldpt[$name][$v]%60;
						$heure=floor($totaldpt[$name][$v]/60);
						echo "<th>".$totaldpt[$name][$v]." min";
						if($heure!=0)
							echo "<br>$heure:$min";
						echo "</th>";
					}?>
                    <th><?php 
						$min=$total%60;
						$heure=floor($total/60);
						echo "$total min";
						if($heure!=0)
							echo "<br>$heure:$min"; ?>
					</th>
                </tr>
            </tbody>
        </table>
    </div>
		<?php 
        $i++;
    endforeach; ?>

<div class="table-responsive table--no-card " style="margin: 20px 0px;">
	<h1>TOTAL GENERAL</h1>
        <table class="table table-borderless table-striped table-earning" id="example<?php echo $i; ?>">
            <thead class="thead-dark">
                <tr>
					<?php 
					foreach($types as $k=>$v)
							echo "<th>$v($k)</th>"; ?>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $totalfin=0;
				foreach ($types as $k=>$v): ?>
							<td><?php 
							$total=0;
							foreach($totaldpt as $d)
							{
								foreach($d as $h=>$value)
								{
									if($h==$v)
										$total=$total+$value;
								}
							}
							$totalfin=$totalfin+$total;
							$min=$total%60;
							$heure=floor($total/60);
							echo "$total min";
							if($heure!=0)
								echo "<br>$heure:$min"; ?></td>
                        <?php endforeach; ?>
						<td><?php $min=$totalfin%60;
							$heure=floor($totalfin/60);
							echo "$totalfin min";
							if($heure!=0)
								echo "<br>$heure:$min";
							?></td>
		 </tbody>
        </table>
		
		
    </div>

<script type="text/javascript">
    $(document).ready( function () {
        $('[id^=exemple]').DataTable({
        	dom: 'Bfrtip',
        buttons: [
            'excel'
        ]
        });
    } );
</script>