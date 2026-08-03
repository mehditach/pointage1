<?php
echo $this->Html->css('date-picker'); //debug($users);

?>
<style type="text/css">
    @media only screen and (max-width: 700px) {
        .datepicker-here {
            width: 287px;
        }
    }


    table.dataTable thead th {
        border: 1px solid #7c7c7c;
    }

    .buttons-print {
        padding: 10px 18px !important;
        background: #08569a !important;
        color: white !important;
        border-radius: 5px !important;
        border: 0 solid !important;
    }

    .date-filter {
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
                <h3 class="f_s_25 f_w_700 dark_text"><?php echo $title; ?></h3>

            </div>
            <div class="page_title_right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#popup_add">Filter</button>
            </div>
        </div>
    </div>

    <!-- start modal  -->

    <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content ">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Filtrer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo $this->Html->url(array("action" => "zones")); ?>" method="post" onsubmit="return select_date()" enctype="multipart/form-data">
                    <div class="modal-body">
                        <!-- form filter -->
                        <div class='row form-group filter'>
                            <div class="col-md-12 row">
                                <div class="col-12">
                                    <h4 class="text-center m-b-25">
                                        Date
                                        <?php
                                        $date_current = date("Y-m-d");
                                        $date_currents = explode("-", $date_current);
                                        ?>
                                    </h4>
                                </div>
                                <div class="col-6">
                                    <label>Mois</label>
                                    <select class="form-control month">
                                        <?php
                                        $class = "";
                                        for ($i = 1; $i <= 12; $i++) {
                                            if ($i == $date_currents[1]) {
                                                $class = "selected";
                                            } else {
                                                $class = "";
                                            }
                                            if ($i < 10) {
                                                $zero = "0";
                                            } else {
                                                $zero = "";
                                            }
                                        ?>
                                            <option <?php echo $class; ?> value="<?php echo $zero . $i; ?>"><?php echo $zero . $i; ?></option>
                                        <?php
                                        } ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label>Année</label>
                                    <select class="form-control years">
                                        <?php $class = "";
                                        for ($i = Date("Y") - 5; $i <= Date("Y"); $i++) { ?>
                                            <?php

                                            if ($i == $date_currents[0]) {
                                                $class = "selected";
                                            } else {
                                                $class = "";
                                            }
                                            ?>
                                            <option <?php echo $class; ?> value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" name="date" id='date_select'>
                            <br>
                            <hr>
                            <?php
                            echo $this->Form->input('genre', array('options' => $filtre["genre"], 'class' => 'form-control',  'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('situation_familiale', array("options" => $filtre["situ"], 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));

                            echo $this->Form->input('Emploi_occupe', array("options" => $filtre["Emploi_occupe"], 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));

                            echo $this->Form->input('type_contrat', array("options" => $filtre["type_contrat"], 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));


                            $types = array("0" => "Choisissez", "Employee" => "Employee", "Supervisor" => "Supervisor", "Admin" => "Admin");
                            echo $this->Form->input('type', array("options" => $types, 'class' => 'form-control', 'div' => array('class' => 'col-md-4 m-b-25')));
                            echo $this->Form->input('departement_id', array('class' => 'form-control ', 'label' => 'Zone d’affectation', 'div' => array('class' => 'col-md-4 m-b-25')));
                            ?>
                        </div>
                        <!-- end form filter  -->

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="filter color_button color_button3">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="col-lg-12 m-t-25">
        <?php foreach ($tableau as $dept => $data): ?>
            <div class="table-responsive table--no-card ">
                <h1 class="font-weight-bold text-primary"style=" color: #1a4391 !important; font-size: 24px; ">
                    Nombre d'heures travaillées: <span class="text-dark"><?php echo $dept ?></span>
                </h1>
                <table class="table table-bordered text-center table-striped" id="exemple">
                    <thead class="thead-dark">
                        <tr>
                            <th>Catégorie</th>
                            <?php
                            foreach ($filtre["Emploi_occupe"] as $k => $v) {
                                if (strlen($k) < 3)
                                    continue;
                                echo "<th>$v</th>";
                            }
                            ?>
                            <th>Total</th>
                        </tr>

                    </thead>
                    <tbody>
                        <?php for ($i = 0; $i < 5; $i++) : ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <?php
                                $total = 0;
                                foreach ($filtre["Emploi_occupe"] as $k => $v) {
                                    if (strlen($k) < 3)
                                        continue;
                                    if (!isset($data[$i][$v]))
                                        $data[$i][$v] = 0;
                                    echo "<td>" . $data[$i][$v] . " H</td>";
                                    $total += $data[$i][$v];
                                }
                                ?>
                                <td><?php echo $total; ?> H</td>
                            </tr>
                        <?php endfor; ?>

                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script>
    function select_date() {
        var myyearesStr = $(".years option:selected").val();
        var mymonthStr = $(".month option:selected").val();
        var myyeares = parseInt(myyearesStr);
        var mymonth = parseInt(mymonthStr) - 1;
        var today = new Date();
        var lastDayOfMonth = new Date(myyeares, mymonth + 1, 0).getDate();
        console.log(myyearesStr + '-' + mymonthStr + "-01" + "/" + myyearesStr + '-' + mymonthStr + '-' + lastDayOfMonth);
        $("#date_select").val(myyearesStr + '-' + mymonthStr + "-01" + "/" + myyearesStr + '-' + mymonthStr + '-' + lastDayOfMonth);
    };
</script>