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
.red{
    background: red !important;
}
</style>
<div class="row">
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text" ><?php echo $title; ?></h3>
            </div>
			<?php if (AuthComponent::user('type') != "TMPA"): ?>
            <div class="page_title_right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#popup_add" >Filter</button>

            </div>
			<?php endif;?>
        </div>
    </div>

    <!-- start modal ajouter planning  -->
                <div class="modal fade" id="popup_add1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                
                                    
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                
                            </div>
                            <div class="modal-body">

    <div class="row form-group" style="justify-content: center;">
        <div class="alert alert-danger col-12 " role="alert">
                            <h4 class="alert-heading">Attention !</h4>
                            <p>Ce formulaire excel doit être respecté sinon l'importation sne réussira pas.</p>
                          </div>
        <?php echo $this->Form->create('User',array("url"=>array("controller"=>"planings","action"=>"add_with_excel"),"type"=>"file","style"=>"width: 100%;")); 
?>      <div class="row-group">
                <div class="col-md-6">
              <input type="file" name="data[Planing][file]" id="file" class="file">
                </div>
              <div class="col-md-6" style="margin-top: 29px;">
                <label>Date de début</label>
              <input type="text" name="data[Planing][date]"   class="datepicker-here" data-language="fr" style="width: 100%;">
              </div>
          </div>
              


                            </div>
                            <div class="modal-footer">
                                <button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
                                <?php echo $this->Form->end(array('label' => 'Envoyer','class'=>'color_button color_button2')); ?>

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
                <h5 class="modal-title" id="exampleModalLongTitle" >Filtrer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
                <form action="<?php echo $this->Html->url(array("action"=>"heur"));?>" method="post">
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
                            
                            echo $this->Form->input('Emploi_occupe', array("options" => $filtre["Emploi_occupe"],'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));

                            echo $this->Form->input('cat', array("options" => $filtre["cat"],'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));

                            
                            echo $this->Form->input('departement_id', array("options" => $filtre["departements"],'class' => 'form-control ', 'label' => 'Zone d’affectation', 'div' => array('class' => 'col-md-4 m-b-25')));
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
            <table class="table table-borderless table-striped text-center" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th >MAT</th>
                        <th >Nom</th>
                        <th >Département</th>
                        <th >Fonction</th>
                        <th >Catégorie</th>
                        <?php
                        $j = 0;
                        $days = (strtotime($date_fin) - strtotime($date_debut)) / (60 * 60 * 24);
                        for ($i = 0; $i <= $days; $i++){
                            echo "<th>" . date('d', strtotime($date_debut . " + $i days"))."</br>";

                            $jours=array("Fri"=>"Ve","Sat"=>"Sa","Sun"=>"Di","Mon"=>"Lu","Tue"=>"Ma","Wed"=>"Me","Thu"=>"Je");
                        $days = (strtotime($date_fin) - strtotime($date_debut)) / (60 * 60 * 24);
                        for ($j;$j <= $days; $i++){
                            if($jours[date('D', strtotime($date_debut . " + $i days"))] =='De'){
                                $myclass = 'red';
                            }
                            echo  "<span class='slash'> / </span>".$jours[date('D', strtotime($date_debut . " + $i days"))]."</th>" ;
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
                            <td>
								<?php echo $this->Html->link($user['User']['nom']." ".$user['User']['prenom'], array('controller' => 'users', 'action' => 'view', $user["User"]['id'],$date_debut,$date_fin)); ?>&nbsp;</td>
                            <td><?php echo h($departements[$user['User']['departement_id']]); ?>&nbsp;</td>
                            <td><?php echo h($user['User']['Emploi_occupe']); ?>&nbsp;</td>
                            <td><?php echo h($user['User']['cat']); ?>&nbsp;</td>
							<?php
                            for ($i = 0; $i <= $days; $i++) {
                                $kain = 0;
                                $htt=$hs=0;
                                
                                foreach ($user["Etat"] as $date => $data) {

                                    $planing_in=str_replace(":","_",$data[0]["planing_in"]);
                                    $planing_out=str_replace(":","_",$data[0]["planing_out"]);
                                    
                                    $jour = date('dmy', strtotime($date));
                                    if (date('dmy', strtotime($date_debut . " + $i days")) == $jour) 
                                    {
                                        $ref = $data[0]["etat"];
                                        $color = "";

                                        if(isset($data[0]["refplanning_id"]))
                                            {       
                                                $dates=explode("||",$data[0]["dates"]);
                                                if(count($dates) > 1){
                                                    $ref = $dates[0]." --> ".$dates[1];
                                            }                                                       
                                    }
                                                
                                                if($data[0]["etat"]=="P")
                                                {
                                                    $color ='style=" background-color: #03ae4d; color: white; "';
                                                    //$ref="P";
                                                    
                                                    
                                                }

                                                if($data[0]["etat"]=="RT")
                                                {
                                                    $col="#d4e00c";
                                                    if($data[0]["late_in"]>=120 && $data[0]["late_in"]<180)
                                                        $col="#ffcc00";
                                                    else if($data[0]["late_in"]>=180 && $data[0]["late_in"]<240)
                                                        $col="#f73636";
                                                    $color ='style=" background-color:'.$col.'; color: white;"';

                                                    
                                                }





                                                if($data[0]["etat"]=="A" ||$data[0]["etat"]=="")
                                                {
                                                    $ref='A';
                                                    $color ='style=" background-color: #800000; color: white;"';
                                                }
                                                if ($data[0]["etat"] == "R") {
                                                    $color = 'style=" background-color: #7f7f80; color: white;"';
                                                }
                                                if ($data[0]["etat"] == "JFP") {
                                                    $color ='style=" background-color: #91d14e; color: white; "';
                                                    // $ref=$ref.'F';
                                                }
                                                if ($data[0]["etat"] == "JF") {
                                                    $color ='style=" background-color: #d9d9d9; color: white; "';
                                                    // $ref='JF';
                                                } 
                                            
                                             $jours=array("Fri"=>"Ve","Sat"=>"Sa","Sun"=>"Di","Mon"=>"Lu","Tue"=>"Ma","Wed"=>"Me","Thu"=>"Je");
                                                if($jours[date('D', strtotime($date_debut . " + $i days"))] =='Di'){
                                                    $myclass = 'red';
                                                }else{
                                                    $myclass = '';
                                                }
                                                echo "<td class='$myclass' $color >$ref</td>";
                                            if (!isset($majachs[$user["User"]["id"]][$ref]))
                                            $majachs[$user["User"]["id"]][$ref] = 0;
                                        $majachs[$user["User"]["id"]][$ref] = $majachs[$user["User"]["id"]][$ref] + 1;
                                            $kain=1;
                                            break;
                                    }
                                }
                                if ($kain == 0)
                                    echo "<td>&nbsp;</td>";
                            }?>

                                

                        </tr>
                        <?php
                    endforeach;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
