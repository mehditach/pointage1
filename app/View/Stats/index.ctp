<!-- Include required CSS -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />

<!-- Include required JS -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.js"></script>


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

    .slash {
        display: none;
    }

    .total {
        width: 133px;
    }

    .ttjr {
        width: 159px;
    }

    .date-filter {
        display: flex;
        justify-content: center;
        width: 100%;
        border-bottom: 0px solid #dedede;
        margin: 10px 0px;
        padding: 0;
    }

    table.dataTable thead th {
        padding: 5px 0px !important;
    }

    table.dataTable td {
        padding: 5px 0px !important;
    }

    /* Double shift row styling */
    .double-shift-row {
        background: #fffbe6 !important;
        border-left: 4px solid #ffc107 !important;
    }

    .double-shift-badge {
        background-color: #ffc107;
        color: #000;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: bold;
        margin-left: 5px;
    }

    /* Ensure tfoot stays at bottom during sorting */
    #exemple tfoot {
        position: sticky;
        bottom: 0;
        z-index: 5;
    }

    #exemple tfoot tr {
        border-top: 2px solid #007bff !important;
    }

    #exemple tfoot td {
        font-weight: bold !important;
        border-bottom: 1px solid #dee2e6 !important;
    }
</style>

<div class="row">
    <div class="col-8">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">Information</h3>
                    </div>
                </div>
            </div>
            <div class="white_card_body">
                <?php foreach ($typerhsAll as $typerh): ?>
                    <span class="badge" style="background: <?php echo $typerh["Typerh"]["color"] ?>;"><?php echo $typerh["Typerh"]["name"] ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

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

    <!-- Filter Modal -->
    <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Filtrer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo $this->Html->url(array("action" => "index")); ?>" method="post">
                    <div class="modal-body">
                        <div class='row form-group filter'>
                            <div class="date-filter">
                                <div class="graph">
                                    <div class="form-group">
                                        <label for="daterange">Select Date Range:</label>
                                        <input type="text" id="daterange" class="form-control" name="daterange" value="<?php echo $date_debut . ' / ' . $date_fin; ?>" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="color_button color_button" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="filter color_button color_button3">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Table -->
    <div class="col-lg-12 m-t-25">
        <div class="table-responsive table--no-card">
            <table class="table table-bordered text-center table-striped" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th>MAT</th>
                        <th>Nom</th>
                        <th>Zone</th>
                        <th>
                            <div class="ttjr">Fonction</div>
                        </th>
                        <th>Cat</th>
                        <th>CIN</th>
                        <?php
                        $jours = array("Fri" => "Ve", "Sat" => "Sa", "Sun" => "Di", "Mon" => "Lu", "Tue" => "Ma", "Wed" => "Me", "Thu" => "Je");
                        for ($i = 0; $i <= $days; $i++) {
                            $datet = date('d', strtotime($date_debut . " + $i days"));
                            echo "<th>$datet</br><span class='slash'> / </span>" . $jours[date('D', strtotime($date_debut . " + $i days"))] . "</th>";
                        }
                        ?>
                        <th>Total</th>
                        <?php
                        foreach ($TYPERH_FOR_REPORT as $typerh) {
                            echo "<th>" . $typerh["name"] . "</th>";
                        }
                        ?>
                    </tr>
                </thead>

                <tbody>
                    <?php

                    // Add these color constants
                    $GREEN = '#03ae4d';
                    $LEMON = '#fff7cc';
                    $GREY = '#7f7f80';
                    // Initialize aggregation arrays
                    $data_total = array();
                    $majachs = array();

                    // Ordered shift codes for aggregation
                    $orderedShiftCodes = ['N', 'M', 'S', 'S1', 'S2', 'S3', 'J'];

                    $usersCount = count($usersView);
                    $uIdx = 0;

                    foreach ($usersView as $user):
                        $currentDeptName = isset($departements[$user['User']['departement_id']])
                            ? trim($departements[$user['User']['departement_id']])
                            : '';
                        $currentPoste = trim($user['User']['Emploi_occupe']);

                        if (!isset($data_total[$currentDeptName])) {
                            $data_total[$currentDeptName] = array();
                        }

                        // Counters for first row
                        $rt = $p = $jfp = $js = 0;
                        $mytotal = 0;
                        $typerhCounts = array();
                    ?>
                        <!-- MAIN ROW (First Shift) -->
                        <tr>
                            <td><?= h($user['User']['mat']); ?></td>
                            <td>
                                <?= $this->Html->link(
                                    $user['User']['name'],
                                    ['controller' => 'users', 'action' => 'view', $user["User"]['id'], $date_debut, $date_fin]
                                ); ?>
                            </td>
                            <td><?= h($currentDeptName); ?></td>
                            <td><?= h($currentPoste); ?></td>
                            <td><?= h(trim($user['User']['categorie'])); ?></td>
                            <td><?= h(trim($user['User']['CIN'])); ?></td>

                            <?php
                            // Day cells for main row

                            for ($i = 0; $i <= $days; $i++) {
                                $dateKey = date('Y-m-d', strtotime($date_debut . " + $i days"));
                                $data = isset($user["Etat"][$dateKey]) ? $user["Etat"][$dateKey] : null;

                                if ($data && isset($data[0])) {
                                    $etat = $data[0]["etat"];
                                    $type = $data[0]["type"];
                                    $manual = isset($data[0]["manual"]) ? (int)$data[0]["manual"] : 0;
                                    $color = "";

                                    // Check if manual entry - override all colors with yellow
                                    if ($manual === 1) {
                                        if (in_array($etat, array('S', 'S1', 'S2', 'S3', 'N', 'M', 'J'))) {
                                            $mytotal++;
                                        }
                                        $color = 'style="background:#fff7cc;color:#000;font-weight:900;font-size:16px;"';
                                    } else {
                                        // Default colors for primary shifts
                                        if (in_array($etat, array('S', 'S1', 'S2', 'S3', 'N', 'M', 'J'))) {
                                            $color = 'style="background-color:#03ae4d;color:#fff"';
                                            $p++;
                                        } elseif ($etat == "P") {
                                            $color = 'style="background-color:#03ae4d;color:#fff"';
                                            $p++;
                                        } elseif ($etat == "RT") {
                                            $color = 'style="background-color:#d4e00c;color:#fff"';
                                            $rt++;
                                        } elseif ($etat == "JFP") {
                                            $color = 'style="background-color:#91d14e;color:#fff"';
                                            $jfp++;
                                        } elseif ($etat == "R") {
                                            $color = 'style="background-color:#7f7f80;color:#fff"';
                                        } elseif ($etat == "JF") {
                                            $color = 'style="background-color:#d9d9d9;color:#fff"';
                                        } elseif ($etat == "C") {
                                            $color = 'style="background:#0207d2;color:#fff"';
                                        }

                                        // Override with typerh colors if applicable (only if not manual)
                                        if (isset($TYPE_COLORS[$etat])) {
                                            $color = 'style="background-color: ' . $TYPE_COLORS[$etat] . ';color:#fff"';
                                        }
                                    }

                                    // Count typerh occurrences (count regardless of manual status)
                                    if (in_array($etat, array('S', 'S1', 'S2', 'S3', 'N', 'M', 'J', 'P')) && $manual !== 1) {
                                        $mytotal++;
                                        if ($etat == "RT") {
                                            $rt++;
                                        } elseif ($etat == "JFP") {
                                            $jfp++;
                                        } else {
                                            $p++;
                                        }
                                    }

                                    if (!isset($typerhCounts[$etat])) {
                                        $typerhCounts[$etat] = 0;
                                    }
                                    $typerhCounts[$etat]++;

                                    // Aggregate for department/function totals
                                    if (isset($data[0]["planing_in"]) && isset($data[0]["planing_out"])) {
                                        $shiftKey = $currentPoste . " shift " . $etat . " : " .
                                            $data[0]["planing_in"] . " " . $data[0]["planing_out"];
                                        if (!isset($data_total[$currentDeptName][$currentPoste][$shiftKey][$i])) {
                                            $data_total[$currentDeptName][$currentPoste][$shiftKey][$i] = 0;
                                        }
                                        $data_total[$currentDeptName][$currentPoste][$shiftKey][$i]++;
                                    }

                                    echo "<td $color>$etat</td>";
                                } else {
                                    echo '<td> </td>';
                                }
                            }

                            // Total for main row
                            $totaljourtravailler = $rt + $jfp + $p;
                            ?>
                            <td><?= $mytotal; ?></td>

                            <?php
                            // Typerh report columns
                            foreach ($TYPERH_FOR_REPORT as $typerh) {
                                $code = $typerh["code"];
                                $val = isset($typerhCounts[$code]) ? $typerhCounts[$code] : 0;
                                echo "<td>$val</td>";
                            }
                            ?>
                        </tr>

                        <?php
                        // DOUBLE SHIFT ROW (Second Shift)
                        if ($user['HasDoubleShift'] && !empty($user['DoubleShiftEtat'])):
                            $doubleShiftWorked = 0;
                            $doubleTyperhCounts = array();
                        ?>
                            <tr class="double-shift-row">
                                <td><?= h($user['User']['mat']); ?></td>
                                <td>
                                    <?= h($user['User']['name']); ?>
                                </td>
                                <td><?= h($currentDeptName); ?></td>
                                <td><?= h($currentPoste); ?></td>
                                <td><?= h($user['User']['categorie']); ?></td>
                                <td><?= h($user['User']['CIN']); ?></td>

                                <?php
                                // Day cells for double shift row
                                for ($i = 0; $i <= $days; $i++) {
                                    $dateKey = date('Y-m-d', strtotime($date_debut . " + $i days"));
                                    $doubleData = isset($user['DoubleShiftEtat'][$dateKey])
                                        ? $user['DoubleShiftEtat'][$dateKey]
                                        : null;

                                    if ($doubleData) {
                                        $etat2 = $doubleData['etat'];
                                        $manual2 = isset($doubleData['manual']) ? (int)$doubleData['manual'] : 0;
                                        $color2 = 'style="background-color:#7f7f80;color:#fff"';

                                        // Check if manual entry - override all colors with yellow
                                        if ($manual2 === 1) {
                                            $color2 = 'style="background:#fff7cc;color:#000;font-weight:900;font-size:16px;"';
                                        } else {
                                            // Check if it's a working shift
                                            if (in_array($etat2, array('S', 'S1', 'S2', 'S3', 'N', 'M', 'J'))) {
                                                $color2 = 'style="background-color:#03ae4d;color:#fff"';
                                                // $doubleShiftWorked++;
                                            } elseif ($etat2 === 'P') {
                                                $color2 = 'style="background-color:#03ae4d;color:#fff"';
                                                // $doubleShiftWorked++;
                                            } elseif ($etat2 === 'C') {
                                                $color2 = 'style="background:#0207d2;color:#fff"';
                                            } elseif ($etat2 === 'A') {
                                                $color2 = 'style="background-color:#800000;color:#fff"';
                                            } elseif ($etat2 === 'JF') {
                                                $color2 = 'style="background-color:#d9d9d9;color:#fff"';
                                            } elseif ($etat2 === 'JFP') {
                                                $color2 = 'style="background-color:#91d14e;color:#fff"';
                                            }

                                            // Override with typerh colors if applicable (only if not manual)
                                            if (isset($TYPE_COLORS[$etat2])) {
                                                $color2 = 'style="background-color: ' . $TYPE_COLORS[$etat2] . ';color:#fff"';
                                            }
                                        }

                                        // Count typerh for double shift (count regardless of manual status)
                                        if (in_array($etat2, array('S', 'S1', 'S2', 'S3', 'N', 'M', 'J', 'P'))) {
                                            $doubleShiftWorked++;
                                        }

                                        if (!isset($doubleTyperhCounts[$etat2])) {
                                            $doubleTyperhCounts[$etat2] = 0;
                                        }
                                        $doubleTyperhCounts[$etat2]++;

                                        // Aggregate double shift for totals
                                        if (isset($doubleData["planing_in"]) && isset($doubleData["planing_out"])) {
                                            $shiftKey2 = $currentPoste . " shift " . $etat2 . " : " .
                                                $doubleData["planing_in"] . " " . $doubleData["planing_out"];
                                            if (!isset($data_total[$currentDeptName][$currentPoste][$shiftKey2][$i])) {
                                                $data_total[$currentDeptName][$currentPoste][$shiftKey2][$i] = 0;
                                            }
                                            $data_total[$currentDeptName][$currentPoste][$shiftKey2][$i]++;
                                        }

                                        echo "<td $color2>$etat2</td>";
                                    } else {
                                        echo '<td style="background-color:#7f7f80;color:#fff">R</td>';
                                    }
                                }
                                ?>

                                <td><?= $doubleShiftWorked; ?></td>

                                <?php
                                // Typerh report columns for double shift
                                foreach ($TYPERH_FOR_REPORT as $typerh) {
                                    $code = $typerh["code"];
                                    $val = isset($doubleTyperhCounts[$code]) ? $doubleTyperhCounts[$code] : 0;
                                    echo "<td>$val</td>";
                                }
                                ?>
                            </tr>
                        <?php endif; // end double shift row 
                        ?>

                    <?php
                        // Check if we need to print totals (end of function or department)
                        $nextDeptName = null;
                        $nextPoste = null;
                        if ($uIdx + 1 < $usersCount) {
                            $nextUser = array_values($usersView)[$uIdx + 1];
                            $nextDeptName = isset($departements[$nextUser['User']['departement_id']])
                                ? trim($departements[$nextUser['User']['departement_id']])
                                : '';
                            $nextPoste = trim($nextUser['User']['Emploi_occupe']);
                        }
                        $endOfFunction = ($nextDeptName !== $currentDeptName) || (strtoupper($nextPoste) !== strtoupper($currentPoste));
                        $endOfDept = ($nextDeptName !== $currentDeptName);

                        // TOTAL SHIFT ROWS (per function)
                        if ($endOfFunction && isset($data_total[$currentDeptName][$currentPoste])) {
                            // Initialize buckets for each shift type
                            $funcBuckets = array();
                            foreach ($orderedShiftCodes as $sc) {
                                $funcBuckets[$sc] = array_fill(0, $days + 1, 0);
                            }

                            // Aggregate all shifts for this function
                            foreach ($data_total[$currentDeptName][$currentPoste] as $kname => $kvals) {
                                // Extract shift code from key name
                                if (preg_match('/shift\s+([A-Z0-9]+)\s*:/i', $kname, $m)) {
                                    $code = strtoupper(trim($m[1]));
                                    if (isset($funcBuckets[$code])) {
                                        for ($i = 0; $i <= $days; $i++) {
                                            if (isset($kvals[$i])) {
                                                $funcBuckets[$code][$i] += (int)$kvals[$i];
                                            }
                                        }
                                    }
                                }
                            }

                            // Print shift totals (only non-zero)
                            foreach ($orderedShiftCodes as $sc) {
                                $grand = array_sum($funcBuckets[$sc]);
                                if ($grand > 0) {
                                    echo '<tr style="background:#e9ecef;font-weight:bold;">';
                                    echo '<td>--</td>';
                                    echo '<td >TOTAL SHIFT ' . $sc . ' - ' . h($currentPoste) . '</td>';
                                    echo '<td>--</td>';
                                    echo '<td>--</td><td>--</td><td>--</td>';
                                    for ($i = 0; $i <= $days; $i++) {
                                        echo "<td>{$funcBuckets[$sc][$i]}</td>";
                                    }
                                    echo "<td>$grand</td>";
                                    foreach ($TYPERH_FOR_REPORT as $typerh) {
                                        echo "<td>--</td>";
                                    }
                                    echo '</tr>';
                                }
                            }

                            // TOTAL FONCTION (all shifts combined)
                            $funcTotals = array_fill(0, $days + 1, 0);
                            foreach ($orderedShiftCodes as $sc) {
                                for ($i = 0; $i <= $days; $i++) {
                                    $funcTotals[$i] += $funcBuckets[$sc][$i];
                                }
                            }
                            $funcGrand = array_sum($funcTotals);

                            echo '<tr style="background-color:#28a745;color:#fff;font-weight:bold;">';
                            echo '<td>--</td>';
                            echo '<td>TOTAL FONCTION - ' . h($currentPoste) . '</td>';
                            echo '<td>--</td>';
                            echo '<td>--</td><td>--</td><td>--</td>';
                            for ($i = 0; $i <= $days; $i++) {
                                echo "<td>{$funcTotals[$i]}</td>";
                            }
                            echo "<td>$funcGrand</td>";
                            foreach ($TYPERH_FOR_REPORT as $typerh) {
                                echo "<td>--</td>";
                            }
                            echo '</tr>';
                        }

                        // TOTAL SHIFT ROWS (per department)
                        if ($endOfDept && isset($data_total[$currentDeptName])) {
                            // Initialize buckets for department
                            $deptBuckets = array();
                            foreach ($orderedShiftCodes as $sc) {
                                $deptBuckets[$sc] = array_fill(0, $days + 1, 0);
                            }

                            // Aggregate all shifts for this department
                            foreach ($data_total[$currentDeptName] as $posteX => $detailX) {
                                foreach ($detailX as $kname => $kvals) {
                                    if (preg_match('/shift\s+([A-Z0-9]+)\s*:/i', $kname, $m)) {
                                        $code = strtoupper(trim($m[1]));
                                        if (isset($deptBuckets[$code])) {
                                            for ($i = 0; $i <= $days; $i++) {
                                                if (isset($kvals[$i])) {
                                                    $deptBuckets[$code][$i] += (int)$kvals[$i];
                                                }
                                            }
                                        }
                                    }
                                }
                            }

                            // Print department shift totals (only non-zero)
                            foreach ($orderedShiftCodes as $sc) {
                                $grand = array_sum($deptBuckets[$sc]);
                                if ($grand > 0) {
                                    echo '<tr style="background:#17a2b8;color:#fff;font-weight:bold;">';
                                    echo '<td>--</td>';
                                    echo '<td>TOTAL SHIFT ' . $sc . ' - ' . h($currentDeptName) . '</td>';
                                    echo '<td>--</td>';
                                    echo '<td>--</td><td>--</td><td>--</td>';
                                    for ($i = 0; $i <= $days; $i++) {
                                        echo "<td>{$deptBuckets[$sc][$i]}</td>";
                                    }
                                    echo "<td>$grand</td>";
                                    foreach ($TYPERH_FOR_REPORT as $typerh) {
                                        echo "<td>--</td>";
                                    }
                                    echo '</tr>';
                                }
                            }

                            // TOTAL DÉPARTEMENT (all shifts combined)
                            $deptTotals = array_fill(0, $days + 1, 0);
                            foreach ($orderedShiftCodes as $sc) {
                                for ($i = 0; $i <= $days; $i++) {
                                    $deptTotals[$i] += $deptBuckets[$sc][$i];
                                }
                            }
                            $deptGrand = array_sum($deptTotals);

                            echo '<tr style="background-color:#dc3545;color:#fff;font-weight:bold;">';
                            echo '<td>--</td>';
                            echo '<td >TOTAL DÉPARTEMENT - ' . h($currentDeptName) . '</td>';
                            echo '<td>--</td>';
                            echo '<td>--</td><td>--</td><td>--</td>';
                            for ($i = 0; $i <= $days; $i++) {
                                echo "<td>{$deptTotals[$i]}</td>";
                            }
                            echo "<td>$deptGrand</td>";
                            foreach ($TYPERH_FOR_REPORT as $typerh) {
                                echo "<td>--</td>";
                            }
                            echo '</tr>';
                        }

                        $uIdx++;
                    endforeach; // end users loop
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- At the bottom of your index.ctp file -->
 
<script>
    $(function() {
        // Initialize date range picker
        $('#daterange').daterangepicker({
            opens: 'left',
            autoApply: false,
            showDropdowns: true,
            locale: {
                format: 'YYYY-MM-DD',
                separator: ' / ',
                applyLabel: 'Appliquer',
                cancelLabel: 'Annuler',
                fromLabel: 'De',
                toLabel: 'À',
                customRangeLabel: 'Plage personnalisée',
                weekLabel: 'S',
                daysOfWeek: ['Di', 'Lu', 'Ma', 'Me', 'Je', 'Ve', 'Sa'],
                monthNames: [
                    'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
                    'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
                ],
                firstDay: 1
            }
        }, function(start, end) {
            $('#daterange').val(start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
        });
    });
</script>