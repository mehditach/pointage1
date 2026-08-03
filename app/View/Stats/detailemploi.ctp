<?php
echo $this->Html->css('date-picker');
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<style type="text/css">
    .item-view {
        padding: 8px;
    }

    .buttons-pdf {
        display: none !important;
    }

    @media only screen and (max-width: 700px) {
        .datepicker-here {
            width: 287px;
        }
    }

    .search-date {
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

    .buttons-print {
        padding: 10px 18px !important;
        background: #08569a !important;
        color: white !important;
        border-radius: 5px !important;
        border: 0 solid !important;
    }

    .slash {
        display: none;
    }

    .total {
        width: 133px;
    }

    .ttjr {
        width: 133px;
    }

    .date-filter {
        display: flex;
        justify-content: center;
        width: 100%;
        border-bottom: 1px solid #dedede;
        margin: 8px 10px 39px;
        padding: 0px 0 32px;
    }

    .select2-container {
        width: 100% !important;
    }

    th {
        white-space: nowrap;
    }

    @media print {
        .infos {
            display: flex;
        }

        @page {
            size: landscape
        }

        .print_table {
            display: block;
            page-break-after: always;
        }

        .table td,
        .table th {
            padding: 0;
            margin: 0mm !important;
        }

        .table td a {
            text-decoration: none !important;
        }

        .table-earning {
            font-size: 11px;
            font-weight: 500;
        }

    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text"><?php echo $title; ?></h3>
            </div>
            <div class="page_title_right">
                <button onclick="pdfprint()" class="btn btn-danger" style="margin-right: 3px;">Imprimer / PDF</button>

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
                <form action="<?php echo $this->Html->url(array("action" => "detailemploi")); ?>" method="post" onsubmit="return select_date()" enctype="multipart/form-data">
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
                        </div>
                        <input type="hidden" name="date" id='date_select'>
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

    <!-- end modal -->

    <?php
    // ====== نبني لائحة المتأخرين بنفس الداتا المحسوبة ======
    $lateRows = [];

    foreach ($users as $u) {
        $mat  = $u['User']['mat']  ?? '';
        $name = $u['User']['name'] ?? '';
        $dept = $departements[$u['User']['departement_id']] ?? '';

        foreach ($u['Etat'] as $jour => $rowset) {
            if ($jour < $date_debut || $jour > $date_fin) continue;
            if (empty($rowset) || !isset($rowset[0])) continue;

            $r    = $rowset[0];
            // نخدمو على أيام العمل فقط (نفس المنطق ديالك)
            if (!in_array($r['etat'] ?? '', ['P', 'JFP', 'RT'], true)) continue;

            // أول دخول فعلي + دخول نظري
            $dates = isset($r['dates']) ? explode('||', $r['dates']) : [];
            if (count($dates) == 3) array_shift($dates);           // حالة اليوم الأول
            if (empty($dates[0]) || empty($r['planing_in'])) continue;

            $tPlan = strtotime($r['planing_in']);                  // HH:mm[:ss]
            $tReal = strtotime($dates[0]);                         // HH:mm[:ss]

            // شيفت الليل: إلا كان الفرق كبير وبان بحال جا قبل التخطيط بزاف، نزيدو نهار
            if ($tReal < $tPlan && ($tPlan - $tReal) > 12 * 3600) {
                $tReal += 86400;
            }

            $diff = $tReal - $tPlan;                               // بالثواني

            // نحتافظو غير بالمتأخرين من 1h حتى أقل من 5h (R1..R4)
            if ($diff < 3600 || $diff >= 5 * 3600) continue;

            $mins   = (int) floor($diff / 60);
            $dh     = intdiv($mins, 60);
            $dm     = $mins % 60;
            $delay  = sprintf('%dh%02d', $dh, $dm);                // مثال: 1h03
            $plan_s = date('H:i',   $tPlan);
            $real_s = date('H:i:s', $tReal);

            $lateRows[] = [
                'mat'   => $mat,
                'name'  => $name,
                'dept'  => $dept,
                'date'  => $jour,
                'plan'  => $plan_s,
                'real'  => $real_s,
                'delay' => $delay,
            ];
        }
    }

    // ترتيب اختياري
    usort($lateRows, function ($a, $b) {
        if ($a['date'] === $b['date']) return strcmp($a['mat'], $b['mat']);
        return strcmp($a['date'], $b['date']);
    });
    ?>

    <div class="table-responsive table--no-card">
        <table class="table table-bordered table-striped table-earning print_table" id="exemple">
            <thead class="thead-dark">
                <tr>
                    <th>Matricule</th>
                    <th>Nom et Prénom</th>
                    <th>Département</th>
                    <th>Date</th>
                    <th>Entrée prévue</th>
                    <th>Entrée réelle</th>
                    <th>Durée du retard</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($lateRows)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Aucun retard ≥ 1h.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($lateRows as $r): ?>
                        <tr>
                            <td><?= h($r['mat']) ?></td>
                            <td><?= h($r['name']) ?></td>
                            <td><?= h($r['dept']) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['date'])) ?></td>
                            <td><?= h($r['plan']) ?></td>
                            <td><?= h($r['real']) ?></td>
                            <td><?= h($r['delay']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>

        </table>
    </div>


</div>

<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.2.3/js/dataTables.fixedHeader.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.select_multi').select2();
    });
</script>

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

<script>
    $(document).ready(function() {
        // Add filter row
        $('[id^="exemple"] thead tr').clone(true).addClass('filters').appendTo('[id^="exemple"] thead');

        var table = $('[id^="exemple"]');

        // Setup filters for each column
        table.find('thead tr.filters th').each(function(colIdx) {
            var title = $(this).text();
            $(this).html('<input type="text" placeholder="' + title + '" />');

            $('input', this).on('keyup change', function() {
                // Find all rows in the table body
                var searchText = this.value.toLowerCase();
                var columnIndex = colIdx;

                // Filter the table rows
                table.find('tbody tr').each(function() {
                    var cellText = $(this).find('td').eq(columnIndex).text().toLowerCase();
                    if (cellText.indexOf(searchText) > -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
        });
    });
</script>


<script>
    function toggleDebug(id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.style.display = (el.style.display === 'none' || el.style.display === '') ? 'table-row' : 'none';
    }
</script>

<?php
echo $this->Html->script('printThis');
?>
<script type="text/javascript">
    // Create a new Date object with the current date
    const currentDate = new Date();
    const month = currentDate.toLocaleString('default', {
        month: 'long'
    });
    const year = currentDate.getFullYear();
    const formattedDate = `${month} ${year}`;

    function pdfprint() {
        $('.print_table').printThis({
            importStyle: true,
        });
    }
</script>