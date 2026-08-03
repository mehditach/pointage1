<?php
echo $this->Html->css('date-picker');
echo $this->Html->css('styleview');
echo $this->Html->css('jquery.datetimepicker');
echo $this->Html->css('bootstrap.min');
echo $this->Html->css('style');

?>

<style type="text/css">
    .monthly_plan_wraper .single_plan .plan_left .thumb img{
        border-radius: 100px;
    }
    .monthly_plan_wraper .single_plan {
        width: 100%;
    }
    .stat{
        padding: 0px !important; 
    }
    .statin{
        padding-left: 0px !important;
        padding-right: 0px !important;
    }
    .apexcharts-legend{
            bottom: -1px !important;
    }
    .absence-body{
        height: 219px;
    overflow-y: scroll;
    }
    .alert-gray{
        padding: 10px 20px;
        border-radius: 7px;
        background: #e5e5e5;
    }
    .table_users tr:hover{
        cursor: pointer;
        background: #e8e8e8;
    }
    .submit{
        display: inline-block;
    }
    .table td, .table th {
    padding: 9px 3px;
    vertical-align: top;
    border-top: 0 !important;
    font-size: 11px;
}
.modal-body {
    overflow: scroll;
}
</style>
<link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.2.1/css/all.css">

<div class="col-md-12 mt-5">
        <div class="row">
<!--             <div class="col-md-12">
                <div class="row justify-content-md-center">
                    <div class="col col-lg-4">
                     <?php echo $this->Form->create('Parm',array("url"=>array("action"=>"dashboard"))); ?>
                            <input type="text" name="date" id="datetimepicker" class="form-control" autocomplete="off" style="width: 50%; display: inline-block; height: 36px;">
                        <?php  echo $this->Form->end(array('label' => 'filtrer','class' => 'btn btn-success')); ?>
                    </div>
                </div>
            </div> -->
    <div class="col">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">Personnes ne sont pas pointées la sortie</h3>
                        <span><?php echo count($users_non_pointu_sortie); ?></span>
                    </div>
                </div>
            </div>
            <div class="white_card_body" style="position: relative;">
                <?php if(!isset($users_non_pointu_sortie)){?>
                    <div class="alert-gray">
                    <h4>il n'y a aucun personne non pointée</h4>
                </div>
                <?php } ?>
                
                <div class="monthly_plan_wraper">
                    <?php foreach ($users_non_pointu_sortie as $key => $user): ?>
                    <div class="single_plan d-flex align-items-center justify-content-between">
                        <div class="plan_left d-flex align-items-center">
                            <div class="thumb">
                                <i class="fa-duotone fa-user-large"></i>
                            </div>
                            <div>
                                <b><?php echo $user['name']; ?></b>
                            </div>
                        </div>
                    </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>

    </div>
    <div class="col-md-8">
        <div class="row">
            <?php
            $i=0;
             foreach ($userspresent as $key => $value) { 
                ?>
            <div class="col-xl-6">
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h3 class="m-0"><?php echo $key; ?></h3>
                                        <span><?php echo $value['total']; ?> Total</span>
                                    </div>
                                </div>
                            </div>
                            <div class="white_card_body" style="position: relative;">
                                <div class="monthly_plan_wraper">
                                    <div class="single_plan d-flex align-items-center justify-content-between">
                                        <div class="plan_left d-flex align-items-center">
                                            <div class="thumb">
                                                <i class="fa-duotone fa-user-tie"></i>
                                            </div>
                                            <div>
                                                <a href="#Modal<?php echo $i; ?>" data-toggle="modal" data-target="#Modal<?php echo $i; ?>"><b>ADJ superviseur</b></a>
                                                
                                            </div>
                                            <div class="modal fade" id="Modal<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="ModalLabel<?php echo $i++; ?>" aria-hidden="true">
                                              <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="ModalLabel<?php echo $i; ?>">ADJ superviseur</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <?php if(isset($value['ADJ superviseur']['users'])){ ?>
                                                    <table class="table table_users">
                                                        <?php foreach ($value['ADJ superviseur']['users'] as $user) {?>
                                                                <tr >
                                                                
                                                        <td><i class="fa-duotone fa-user-large"></i></td>
                                                        <td><?php echo $user['name']; ?></td>
                                                        <td><?php
                                                        $minutes=$user['min'];
                                                        $hours = intdiv($minutes, 60).':'. ($minutes % 60);
                                                         echo $hours.' min'; ?></td>
                                                        <td><?php echo $user['in']; ?></td>
                                                        <tr>
                                                    <?php } ?>
                                                    </table>
                                                    <?php }else{ ?>
                                                    <div class="alert-gray">
                                                        <h4>Il n'y a personne dans ce département </h4>
                                                    </div>
                                                    <?php } ?>
                                                  </div>
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>

                                        </div>
                                        <span class="brouser_btn"><?php 
                                        if(!isset($value['ADJ superviseur']))
                                        $value['ADJ superviseur']['nbr']=0;
                                        echo $value['ADJ superviseur']['nbr']; ?></span>
                                    </div>
                                    <div class="single_plan d-flex align-items-center justify-content-between">
                                        <div class="plan_left d-flex align-items-center">
                                            <div class="thumb">
                                                <i class="fa-duotone fa-user-shield"></i>
                                            </div>
                                            <div>
                                                <a href="#Modal<?php echo $i; ?>" data-toggle="modal" data-target="#Modal<?php echo $i; ?>"><b>Chef de poste</b></a>
                                            </div>
                                                                                        <div class="modal fade" id="Modal<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="ModalLabel<?php echo $i++; ?>" aria-hidden="true">
                                              <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="ModalLabel<?php echo $i; ?>">Chef de poste</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <?php if(isset($value['Chef de poste']['users'])){ ?>
                                                    <table class="table table_users">
                                                        <?php foreach ($value['Chef de poste']['users'] as $user) {?>
                                                                <tr >
                                                                
                                                        <td><i class="fa-duotone fa-user-large"></i></td>
                                                        <td><?php echo $user['name']; ?></td>
                                                        <td><?php
                                                        $minutes=$value['Chef de poste']['min'];
                                                        $hours = intdiv($minutes, 60).':'. ($minutes % 60);
                                                         echo $hours.' min'; ?></td>
                                                    <td><?php echo $user['in']; ?></td>
                                                        <tr>
                                                    <?php } ?>
                                                    </table>
                                                    <?php }else{ ?>
                                                    <div class="alert-gray">
                                                        <h4>Il n'y a personne dans ce département </h4>
                                                    </div>
                                                    <?php } ?>
                                                  </div>
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                        </div>
                                        <span class="brouser_btn"><?php
                                        if(!isset($value['Chef de poste']))
                                        $value['Chef de poste']['nbr']=0;
                                         echo $value['Chef de poste']['nbr']; ?></span>
                                    </div>
                                    <div class="single_plan d-flex align-items-center justify-content-between">
                                        <div class="plan_left d-flex align-items-center">
                                            <div class="thumb">
                                                <i class="fa-duotone fa-dog-leashed"></i>
                                            </div>
                                            <div>
                                                <a href="#Modal<?php echo $i; ?>" data-toggle="modal" data-target="#Modal<?php echo $i; ?>"><b>Conducteur du chien</b></a>
                                            </div>
                                            <div class="modal fade" id="Modal<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="ModalLabel<?php echo $i++; ?>" aria-hidden="true">
                                              <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="ModalLabel<?php echo $i; ?>">Conducteur du chien</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <?php if(isset($value['Conducteur du chien']['users'])){ ?>
                                                    <table class="table table_users">
                                                        <?php foreach ($value['Conducteur du chien']['users'] as $user) {?>
                                                                <tr >
                                                                
                                                        <td><i class="fa-duotone fa-user-large"></i></td>
                                                        <td><?php echo $user['name']; ?></td>
                                                        <td><?php
                                                        $minutes=$user['min'];
                                                        $hours = intdiv($minutes, 60).':'. ($minutes % 60);
                                                         echo $hours.' min'; ?></td>
                                                         <td><?php echo $user['in'] ?></td>
                                                        <tr>
                                                    <?php } ?>
                                                    </table>
                                                    <?php }else{ ?>
                                                    <div class="alert-gray">
                                                        <h4>Il n'y a personne dans ce département </h4>
                                                    </div>
                                                    <?php } ?>
                                                  </div>
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                        </div>
                                        <span class="brouser_btn"><?php
                                        if(!isset($value['Conducteur du chien']))
                                        $value['Conducteur du chien']['nbr']=0;
                                         echo $value['Conducteur du chien']['nbr']; ?></span>
                                    </div>
                                    <div class="single_plan d-flex align-items-center justify-content-between">
                                        <div class="plan_left d-flex align-items-center">
                                            <div class="thumb">
                                                <i class="fa-duotone fa-user-gear"></i>
                                            </div>
                                            <div>
                                                <a href="#Modal<?php echo $i; ?>" data-toggle="modal" data-target="#Modal<?php echo $i; ?>"><b>Operateur</b></a>
                                            </div>
                                                                                        <div class="modal fade" id="Modal<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="ModalLabel<?php echo $i++; ?>" aria-hidden="true">
                                              <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="ModalLabel<?php echo $i; ?>">Operateur</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <?php if(isset($value['Operateur']['users'])){ ?>
                                                    <table class="table table_users">
                                                        <?php foreach ($value['Operateur']['users'] as $user) {?>
                                                                <tr  >
                                                                
                                                        <td><i class="fa-duotone fa-user-large"></i></td>
                                                        <td ><?php echo $user['name']; ?></td>
                                                        <td><?php
                                                        $minutes=$user['min'];
                                                        $hours = intdiv($minutes, 60).':'. ($minutes % 60);
                                                         echo $hours.' min'; ?></td>
                                                         <td><?php echo $user['in']; ?></td>
                                                        <tr>
                                                    <?php } ?>
                                                    </table>
                                                    <?php }else{ ?>
                                                    <div class="alert-gray">
                                                        <h4>Il n'y a personne dans ce département </h4>
                                                    </div>
                                                    <?php } ?>
                                                  </div>
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                        </div>
                                        <span class="brouser_btn"><?php
                                        if(!isset($value['Operateur']))
                                        $value['Operateur']['nbr']=0;
                                         echo $value['Operateur']['nbr']; ?></span>
                                    </div>
                                    <div class="single_plan d-flex align-items-center justify-content-between">
                                        <div class="plan_left d-flex align-items-center">
                                            <div class="thumb">
                                                <i class="fa-duotone fa-user-large"></i>
                                            </div>
                                            <div>
                                                <a href="#Modal<?php echo $i; ?>" data-toggle="modal" data-target="#Modal<?php echo $i; ?>"><b>Superviseur</b></a>
                                            </div>
                                                                                        <div class="modal fade" id="Modal<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="ModalLabel<?php echo $i++; ?>" aria-hidden="true">
                                              <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="ModalLabel<?php echo $i; ?>">Superviseur</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <?php if(isset($value['Superviseur']['users'])){ ?>
                                                    <table class="table table_users">
                                                        <?php foreach ($value['Superviseur']['users'] as $user) {?>
                                                                <tr >
                                                                
                                                        <td><i class="fa-duotone fa-user-large"></i></td>
                                                        <td><?php echo $user['name']; ?></td>
                                                        <td><?php
                                                        $minutes=$user['min'];
                                                        $hours = intdiv($minutes, 60).':'. ($minutes % 60);
                                                         echo $hours.' min'; ?></td>
                                                         <td><?php echo $user['in']; ?></td>
                                                        <tr>
                                                    <?php } ?>
                                                    </table>
                                                    <?php }else{ ?>
                                                    <div class="alert-gray">
                                                        <h4>Il n'y a personne dans ce département </h4>
                                                    </div>
                                                    <?php } ?>
                                                  </div>
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                        </div>
                                        <span class="brouser_btn"><?php
                                        if(!isset($value['Superviseur']))
                                        $value['Superviseur']['nbr']=0;
                                         echo $value['Superviseur']['nbr']; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php 
                $i++;
            } ?>
        </div>
    </div>



    </div>
</div>

<?php
        

        echo $this->Html->script('jquery-3.4.1.min');
        echo $this->Html->script('jquery.datetimepicker.full');        
        echo $this->Html->script('popper.min');
        echo $this->Html->script('bootstrap.min');
?>



        <script>
            /*jslint browser:true*/
            /*global jQuery, document*/
            $.datetimepicker.setLocale('fr');
            jQuery(document).ready(function () {
                'use strict';

                jQuery('#datetimepicker').datetimepicker({
                 format:'Y-m-d H:i:s'
                });
            });
        </script>