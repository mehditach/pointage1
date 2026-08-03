<div class="row">
    <div class="col-md-12">
        <div class="card ">
            <div class="card-header with-elements">
                <h4 class="card-header-title ">La liste des Heursup</h4>
                <div class="card-header-elements ml-auto">
                    			<?php echo $this->Html->link('Editer', array('action' => 'edit',), array('class'=>'btn bg-purple btn-flat'));?>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="table-responsive table--no-card">
                            <table class="table table table-top-campaign">
                                		<tr><th><?php echo 'Id'; ?></th>
		<td>
			<?php echo h($heursup['Heursup']['id']); ?>
			&nbsp;
		</td></tr>
                                    		<tr><th><?php echo 'Name'; ?></th>
		<td>
			<?php echo h($heursup['Heursup']['name']); ?>
			&nbsp;
		</td></tr>
                                    		<tr><th><?php echo 'Heure Debut'; ?></th>
		<td>
			<?php echo h($heursup['Heursup']['heure_debut']); ?>
			&nbsp;
		</td></tr>
                                    		<tr><th><?php echo 'Heure Fin'; ?></th>
		<td>
			<?php echo h($heursup['Heursup']['heure_fin']); ?>
			&nbsp;
		</td></tr>
                                    \n</table>
                                                </div>
                                             </div>
                                             <div class="col-md-4">
                                             <div class="table-responsive table--no-card">
                                             <table class="table table table-top-campaign">		<tr><th><?php echo 'Jour'; ?></th>
		<td>
			<?php echo h($heursup['Heursup']['jour']); ?>
			&nbsp;
		</td></tr>
                                                                </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- mafhamthach  -->


</div>