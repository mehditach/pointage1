<?php
    echo $this->Html->css('date-picker');
?>
<style type="text/css">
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
    .buttons-print{
	   	padding: 10px 18px !important;
	    background: #08569a !important;
	    color: white !important;
	    border-radius: 5px !important;
	    border: 0 solid !important;
	}
	.slash{
		display: none;
	}
	.total{
		width: 133px;
	}
	.ttjr{
		width: 133px;
	}
	    .date-filter{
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
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text" ><?php echo $title; ?></h3>
            </div>
            <div class="page_title_right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#popup_add" >Filter</button>
            </div>
        </div>
    </div>
        <!-- start modal  -->

    <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content ">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle" >Filtrer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
                <form action="<?php echo $this->Html->url(array("action"=>"rh"));?>" method="post">
                    <div class="modal-body">
                <!-- form filter -->
            
                <div class='row form-group filter'>     
                <div class="date-filter">
                        <div class="graph">
                        <div class=" common_date_picker">
                            sélectionner une date :
                            <input class="datepicker-here  digits" style="width: 524px;border: 1px solid #b3b6b8;"  name="date" type="text" data-range="true" data-multiple-dates-separator="/" placeholder="Date" data-language="fr" autocomplete="off">
                        </div>
                    </div>
                </div>
                

            <br><hr>
                        <?php 
                            echo $this->Form->input('genre', array( 'options' => $filtre["genre"],'class' => 'form-control',  'div' => array('class' => 'col-md-4 m-b-25'))); 
                            echo $this->Form->input('situation_familiale', array("options" => $filtre["situ"],'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));
                            
                            echo $this->Form->input('Emploi_occupe', array("options" => $filtre["Emploi_occupe"],'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));

                            echo $this->Form->input('type_contrat', array("options" => $filtre["type_contrat"],'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));


                            $types = array("0"=>"Choisissez","Employee" => "Employee", "Supervisor" => "Supervisor", "Admin" => "Admin");
                            echo $this->Form->input('type', array("options" => $types, 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('departement_id', array('class' => 'form-control ', 'label' => 'Zone d’affectation', 'div' => array('class' => 'col-md-4 m-b-25')));
                         ?>
                        </div>
                <!-- end form filter  -->

            </div>
            <div class="modal-footer">
                <button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
                <button type="submit" class="filter color_button color_button3" >Filter</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- end modal -->
	
    <div class="col-lg-12 m-t-25">
        <div class="table-responsive table--no-card ">
            <table class="table table-bordered table-striped table-earning text-center" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th >MAT</th>
                        <th >Nom</th>
                        <th >Prenom</th>
                        <th >Code département</th>
                        <th >Libellé département</th>
                        <th >Catégorie</th>
                        <th >JT</th>
						<th >JF</th>
						<th >JC</th>
						<th >HT</th>
						<th >HS 50%</th>
						<th >HS 100%</th>
						<th >HC</th>
						<th>Indémnité de Représentation</th>
						<th>Prime Maitre Chien</th>
						<th>Prime Hotesse d'acceuil</th>
						<th>Prime Chef d'Equipe</th>
						<th>Prime de Poste</th>
						<th>Adjoint Chef d'Equipe</th>
						<th>Indémnité de Transport</th>
						<th>Indémnité de Panier</th>
						<th>Indémnité de Tournée</th>
                    </tr>

                </thead>
                <tbody>
                    <?php foreach ($users as $user):
						foreach($departementss as $dd)
						{
							if($dd["Departement"]["id"]==$user['User']['departement_id'])
								break;
						}
					?>
                        <tr>
                            <td><?php echo h($user['User']['mat']); ?>&nbsp;</td>
                            <td> <?php echo $user['User']['nom']?>&nbsp;</td>
                            <td> <?php echo $user['User']['prenom']?>&nbsp;</td>
                            <td><?php echo $dd["Departement"]["code"]; ?>&nbsp;</td>
                            <td><?php echo $dd["Departement"]["name"]; ?>&nbsp;</td>
                            <td><?php echo h($user['User']['categorie']); ?>&nbsp;</td>
                            <td><?php //echo $user["datauser"]["etat"]["RT"]+$user["datauser"]["etat"]["PRESENT"]; ?>&nbsp;</td>
                            <td><?php //echo $user["datauser"]["etat"]["JF PRESENT"]; ?>&nbsp;</td>
                            <td><?php //echo 0; ?>&nbsp;</td>
							<td><?php 
							$doubleshift=0;
							foreach($doubleshifts as $double)
							{
								if($user['User']['id']==$double["Doubleshift"]["user_id"])
									$doubleshift++;
							}
							
							$temp=$user["datauser"]["etat"]["RT"]+$user["datauser"]["etat"]["P"]+$user["datauser"]["etat"]["JFP"]+$doubleshift;
							
							$temp=$temp*8;
							
							echo $temp; ?></td>
							
							
							<td><?php $sup=0;
						if($user["datauser"]["etat"]["RT"]+$user["datauser"]["etat"]["P"]+$user["datauser"]["etat"]["JFP"]>26)
							$sup=($user["datauser"]["etat"]["RT"]+$user["datauser"]["etat"]["P"]+$user["datauser"]["etat"]["JFP"]-26)*0.5;
						echo $sup*8;?></td>
						<td><?php echo $user["datauser"]["etat"]["JFP"]*8; ?></td>
						<td><?php echo 0; ?>&nbsp;</td>
						<td> <?php echo $user['User']['indemnite_representation']?>&nbsp;</td>	
						<td> <?php echo $user['User']['prime_maitre_chien']?>&nbsp;</td>
						<td> <?php echo $user['User']['prime_hotesse']?>&nbsp;</td>
						<td> <?php echo $user['User']['prime_chef']?>&nbsp;</td>
						<td> <?php echo $user['User']['prime_poste']?>&nbsp;</td>
						<td> <?php echo $user['User']['adjoint_chef']?>&nbsp;</td>
						<td> <?php echo $user['User']['indemnite_transport']?>&nbsp;</td>
						<td> <?php echo $user['User']['indemnite_panier']?>&nbsp;</td>
						<td> <?php echo $user['User']['indemnite_tournee']?>&nbsp;</td>
						
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>
