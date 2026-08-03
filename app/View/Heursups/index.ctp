<div class="row">       
    <div class="col"></div>
    <div class="col-lg-11 m-t-25">
        <h2 class="title-1 m-b-25"><?php echo 'Heursups'; ?></h2>
            <div class="float-right">
				<?php echo $this->Html->link("Ajouter",array("action"=>"add")); ?>
             </div>
        <div class="table-responsive table--no-card ">
            <table class="table table-borderless table-striped table-earning" id="example">
                <thead class="thead-dark">
                    <tr>
                                                    <th>Horaire</th>
                                                    <th>Nom</th>
                                                    <th>Heure début</th>
                                                    <th>Heure fin</th>
                                                    <th>jour</th>
                                                <th>#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
					$jours =  array(
							'1' => 'Lundi',
							'2' => 'Mardi',
							'3' => 'Mercredi',
							'4' => 'Jeudi',
							'5' => 'Vendredi',
							'6' => 'Samedi',
							'7' => 'Dimanche'
						);
					foreach ($heursups as $heursup): ?>
	<tr>
		<td><?php 
		if($heursup['Refplanning']['code']==null)
			echo "Jour off";
		else 
			echo $heursup['Refplanning']['code']; ?>&nbsp;</td>
		<td><?php echo h($heursup['Heursup']['name']); ?>&nbsp;</td>
		<td><?php echo h($heursup['Heursup']['heure_debut']); ?>&nbsp;</td>
		<td><?php echo h($heursup['Heursup']['heure_fin']); ?>&nbsp;</td>
		<td><?php echo $jours[$heursup['Heursup']['jour']]; ?>&nbsp;</td>
		<td><div  class="table-data-feature">
			
			<?php echo $this->Form->postLink('', array('action' => 'delete', $heursup['Heursup']['id']),array('class'=>'item item-remove far fa-trash-alt','data-toggle'=>'tooltip','data-placement'=>'top','title'=>'Supprimer'), __('Etes-vous sur de vouloir supprimer ?'));?>
		</div></td>
	</tr>
<?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
    <div class="col"></div>
</div>