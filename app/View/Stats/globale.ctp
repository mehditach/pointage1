<?php echo $this->Html->css('date-picker');?>
<style type="text/css">
    @media only screen and (max-width: 700px) {
        .datepicker-here {
            width: 287px;
        }
    }


		table.dataTable thead th {
		    border: 1px solid #7c7c7c;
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
.filters th input{
	width: 70px;
}
</style>



<div class="row">
	<div class="col-8">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">Inofrmation</h3>
                    </div>
                </div>
            </div>
            <div class="white_card_body">
                <span class="badge " style="background: #03ae4d;">Présent</span>
                <span class="badge " style="background: #91d14e;">Présent Jour férié</span>
                <span class="badge " style="background: #d4e00c;">RT : Niveau 1</span>
                <span class="badge " style="background: #ffcc00;">RT : Niveau 2</span>
                <span class="badge " style="background: #f73636;">RT : Niveau 3</span>
                <span class="badge " style="background: #011f62; color: white;">MA : Maladie</span>
                <span class="badge " style="background: #ff9a66;">AT : Accident de travail</span>
                <span class="badge " style="background: #800000;color: white;">A : Absent</span>
                <span class="badge " style="background: #712fa2;color: white;" >MP : Mise à pied</span>
                <span class="badge " style="background: #808080;" >R : Repos</span>
                <span class="badge bg-light" style="background: #d9d9d9;" >JF : Jour férié</span>
            </div>
        </div>
    </div>
</div>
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
			 	<form action="<?php echo $this->Html->url(array("action"=>"globale"));?>" method="post">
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

							echo $this->Form->input('refplannings', array('class' => 'form-control ', 'label' => 'Shift', 'div' => array('class' => 'col-md-4 m-b-25')));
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
            <table class="table table-bordered text-center table-striped" id="example">
                <thead class="thead-dark">
                    <tr>
                        <th >MAT</th>
                        <th >Nom</th>
                        <th >Fonction</th>
                        <?php
							foreach($allplanings as $k=>$v)
								echo "<th>$v</th>";
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
					$u=array();
					foreach ($users as $user):
							foreach($user["Etat"] as $date=>$data)
							{
								if(isset($data[0]["type"]))
								{
									if(!isset($user["datauser"]["etat"][$data[0]["type"]]))
									{
										$user["datauser"]["etat"][$data[0]["type"]]=0;
									}
									$user["datauser"]["etat"][$data[0]["type"]]=$user["datauser"]["etat"][$data[0]["type"]]+1;
								}
							} ?>
                        <tr>
                            <td><?php echo h($user['User']['mat']); ?>&nbsp;</td>
                            <td> <?php echo $this->Html->link($user['User']['name'], array('controller' => 'users', 'action' => 'view', $user["User"]['id'],$date_debut,$date_fin)); ?>&nbsp;</td>
                            <td><?php echo h($user['User']['Emploi_occupe']); ?>&nbsp;</td>
							<?php
								foreach($allplanings as $kk=>$vv)
								{
									foreach($user["datauser"]["etat"] as $k=>$v)
									{
										$kain=0;
										if($kk==$k)
										{
											if(!isset($u[$k]))
											{
												$u[$k]=0;
											}
											$u[$k]=$u[$k]+$v;
											echo "<td>$v</td>";
											$kain=1;
											break;
										}
									}
									if($kain==0)
										echo "<td>0</td>";
								}
									
							?>
                        </tr>
                    <?php endforeach; ?>
					<tr>
                        <th >Total</th>
                        <th >-</th>
                        <th >-</th>
                        <?php
                        
							foreach($allplanings as $k=>$v)
							{
								if(isset($u[$k]))
									echo "<th>".$u[$k]."</th>";
								else
									echo "<th>0</th>";
							}

                        ?>
						
                    </tr>
                </tbody>

            </table>
        </div>
    </div>
</div>
<script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.2.3/js/dataTables.fixedHeader.min.js"></script>

<script type="text/javascript">
	$(document).ready(function () {
    // Setup - add a text input to each footer cell
    $('#example thead tr')
        .clone(true)
        .addClass('filters')
        .appendTo('#example thead');
 
    var table = $('#example').DataTable( {
                dom: 'Bfrtip',
                "paging": false,
                buttons: [
                    'excel'
                ],
        initComplete: function () {
            var api = this.api();
 
            // For each column
            api
                .columns()
                .eq(0)
                .each(function (colIdx) {
                    // Set the header cell to contain the input element
                    var cell = $('.filters th').eq(
                        $(api.column(colIdx).header()).index()
                    );
                    var title = $(cell).text();
                    $(cell).html('<input type="text" placeholder="' + title + '" />');
 
                    // On every keypress in this input
                    $(
                        'input',
                        $('.filters th').eq($(api.column(colIdx).header()).index())
                    )
                        .off('keyup change')
                        .on('change', function (e) {
                            // Get the search value
                            $(this).attr('title', $(this).val());
                            var regexr = '({search})'; //$(this).parents('th').find('select').val();
 
                            var cursorPosition = this.selectionStart;
                            // Search the column for that value
                            api
                                .column(colIdx)
                                .search(
                                    this.value != ''
                                        ? regexr.replace('{search}', '(((' + this.value + ')))')
                                        : '',
                                    this.value != '',
                                    this.value == ''
                                )
                                .draw();
                        })
                        .on('keyup', function (e) {
                            e.stopPropagation();
 
                            $(this).trigger('change');
                            $(this)
                                .focus()[0]
                                .setSelectionRange(cursorPosition, cursorPosition);
                        });
                });
        },
    });
    new $.fn.dataTable.FixedHeader( table );
});
</script>

