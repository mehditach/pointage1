<?php
echo $this->Html->css('date-picker');
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style type="text/css">
    .item-view {
        padding: 8px;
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
        border-radius: 8px;
        padding: 10px 22px;
        margin-left: 19px;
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

    .all-form {
        background: white;
        padding: 20px;
        display: flex;
        align-items: center;
        margin: 0 auto;
    }

    .month,
    .years {
        width: 94px;
        display: inline;
        margin: 0 10px;
    }

    .graph {
        padding-top: 13px;
        display: flex;
        width: max-content;
    }

    .div-select {
        display: inline;
        position: relative;
        margin: 0 5px;
    }

    .div-select label {
        top: -25px;
        left: 6px;
    }

    .infos {
        font-size: 12px;
        font-weight: 700;
        display: none;
    }

    .btn-pdf {
        background: #e91e63 !important;
        color: white !important;
        border: 0 !important;
        border-radius: 4px !important;
        padding: 8px 15px !important;
        margin: 2px !important;
        font-size: 12px !important;
    }

    .table-earning {
        font-size: 14px;
        font-weight: 500;
    }

    .td_user {
        width: 150px !important;
    }

    .comment-cell {
        max-width: 200px;
        word-wrap: break-word;
        font-size: 12px;
    }

    .comment-item {
        margin-bottom: 5px;
        padding: 2px 5px;
        background: #fff;
        border-left: 3px solid #17a2b8;
        border-radius: 3px;
    }

    .print-section {
        page-break-after: always;
    }

    .anomalie-header {
        background: #ff9800;
        color: white;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        text-align: center;
    }

    .user-info-cell {
        background-color: #f8f9fa;
        font-size: 12px;
        line-height: 1.4;
        min-width: 200px;
    }

    .user-info-line {
        margin-bottom: 3px;
    }

    .print-btn-cell {
        text-align: center;
        vertical-align: middle;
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

        .btn-pdf {
            display: none;
        }
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text"><?php echo isset($title) ? $title : 'Rapport des Anomalies'; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="anomalie-header">
            <h4><i class="fa fa-exclamation-triangle"></i> Rapport des pointages ajoutés manuellement</h4>
        </div>
    </div>

    <div class="col-md-12">
        <div class="row">
            <div class="col-md-12">
                <form action="<?php echo $this->Html->url(array("action" => "anomalie")); ?>" method="post" class="search-date" style="width:100%" onsubmit="return true;">
                    <div class="all-form row">
                        <div class="col-md-12">
                            <div class="graph">
                                <div class="common_date_picker" style="display: inline;">
                                    Date :
                                    <?php
                                    $date_current = date("Y-m-d");
                                    $date_currents = explode("-", $date_current);
                                    ?>
                                    <div class="div-select">
                                        <label>Mois</label>
                                        <select class="form-control month" name="month">
                                            <?php
                                            $months = array(
                                                '01' => 'Janvier',
                                                '02' => 'Février',
                                                '03' => 'Mars',
                                                '04' => 'Avril',
                                                '05' => 'Mai',
                                                '06' => 'Juin',
                                                '07' => 'Juillet',
                                                '08' => 'Août',
                                                '09' => 'Septembre',
                                                '10' => 'Octobre',
                                                '11' => 'Novembre',
                                                '12' => 'Décembre'
                                            );
                                            foreach ($months as $num => $name) {
                                                $selected = ($num == $date_currents[1]) ? 'selected' : '';
                                                echo "<option value='$num' $selected>$name</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="div-select">
                                        <label>Année</label>
                                        <select class="form-control years" name="year">
                                            <?php
                                            for ($i = Date("Y") - 5; $i <= Date("Y"); $i++) {
                                                $selected = ($i == $date_currents[0]) ? 'selected' : '';
                                                echo "<option value='$i' $selected>$i</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <button class='item item-view color_button color_button2' type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col"></div>
        </div>
    </div>

    <?php if (!empty($all_users)): 

        ?>

        <div class="col-lg-12 m-t-25">
            <div class="mb-3 text-right">
                <button onclick="printAllUsersPV()" class="btn btn-primary btn-lg">
                    <i class="fa fa-print"></i> Imprimer Tous les PVs
                </button>
            </div>
            <div class="table-responsive table--no-card">
                <table class="table table-bordered table-striped table-earning">
                    <thead class="thead-dark">
                        <tr>
                            <th><i class="fa-solid fa-user"></i> Nom & Prénom</th>
                            <th>Fonction</th>
                            <th>Matricule</th>
                            <th>CIN</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_users as $user_index => $all_user) { ?>
                            <tr>
                                <td>
                                    <strong><?php echo $all_user[0]["User"]["nom"] . " " . $all_user[0]["User"]["prenom"]; ?></strong>
                                </td>
                                <td>
                                    <?php echo isset($all_user[0]["User"]["Emploi_occupe"]) ? $all_user[0]["User"]["Emploi_occupe"] : ''; ?>
                                </td>
                                <td>
                                    <?php echo isset($all_user[0]["User"]["mat"]) ? $all_user[0]["User"]["mat"] : ''; ?>
                                </td>
                                <td>
                                    <?php echo isset($all_user[0]["User"]["CIN"]) ? $all_user[0]["User"]["CIN"] : ''; ?>
                                </td>
                                <td class="print-btn-cell">
                                    <button onclick="printUserPV(<?php echo $user_index; ?>)" class="btn-pdf">
                                        <i class="fa fa-print"></i> PV Manque Pointage
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="col-md-12">
            <div class="alert alert-info text-center">
                <h4><i class="fa fa-info-circle"></i> Aucune anomalie trouvée</h4>
                <p>Aucun pointage ajouté manuellement n'a été trouvé pour la période sélectionnée.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<?php echo $this->Html->script('printThis'); ?>
<script type="text/javascript">
    // Create a new Date object with the current date
    const currentDate = new Date();
    const month = currentDate.toLocaleString('default', {
        month: 'long'
    });
    const year = currentDate.getFullYear();
    const formattedDate = `${month} ${year}`;

    // Store user data for PV generation
    const usersData = [
        <?php foreach ($all_users as $user_index => $all_user):  

         ?> {
                nom: "<?php echo isset($all_user[0]['User']['nom']) ? $all_user[0]['User']['nom'] : ''; ?>",
                prenom: "<?php echo isset($all_user[0]['User']['prenom']) ? $all_user[0]['User']['prenom'] : ''; ?>",
                cin: "<?php echo isset($all_user[0]['User']['CIN']) ? $all_user[0]['User']['CIN'] : ''; ?>",
                fonction: "<?php echo isset($all_user[0]['User']['Emploi_occupe']) ? $all_user[0]['User']['Emploi_occupe'] : ''; ?>",
                matricule: "<?php echo isset($all_user[0]['User']['mat']) ? $all_user[0]['User']['mat'] : ''; ?>",
                anomalies: [
                    <?php
                    if (isset($date_debut) && isset($date_fin)) {
                        $days = (strtotime($date_fin) - strtotime($date_debut)) / (60 * 60 * 24);
                        for ($i = 0; $i <= $days; $i++) {
                            $date = date('Y-m-d', strtotime($date_debut . " + $i days"));
                            $datedisplay = date('d/m/Y', strtotime($date));
                            foreach ($all_user as $user) {
                                if (isset($user["Etat"][$date][0])) {
                                    $user_id = $user["User"]["id"];
                                    $hasComments = isset($remarques_data[$user_id][$date]) && !empty($remarques_data[$user_id][$date]);
                                    if (1 == 1) {
                                        $timeStr = isset($user["Etat"][$date][0]["dates"]) ? $user["Etat"][$date][0]["dates"] : '';

                                        $shift = isset($user["Etat"][$date][0]["type"]) ? $user["Etat"][$date][0]["type"] : '';
                                        $zone = isset($user["Etat"][$date][0]["zone"]) ? $user["Etat"][$date][0]["zone"] : '';
                                        $comments = isset($remarques_data[$user_id][$date]) ? implode(' - ', $remarques_data[$user_id][$date]) : '';
                                        if (!empty($timeStr)) {
                                            $times = explode('||', $timeStr);
                                            foreach ($times as $singleTime) {
                                                $singleTime = trim($singleTime);
                                                if (!empty($singleTime)) {
                                                    echo "{";
                                                    echo "date: '$datedisplay',";
                                                    echo "time: '$singleTime',";
                                                    echo "shift: '$shift',";
                                                    echo "zone: '$zone',";
                                                    echo "comment: '" . addslashes($comments) . "'";
                                                    echo "},";
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                    ?>
                ]
            }
            <?php echo ($user_index < count($all_users) - 1) ? ',' : ''; ?>
        <?php endforeach; ?>
    ];

    function printUserPV(userIndex) {
        const user = usersData[userIndex];
        if (!user || user.anomalies.length === 0) {
            alert('Aucune anomalie trouvée pour cet utilisateur');
            return;
        }

        let anomaliesList = '';
        user.anomalies.forEach(function(anomalie) {
            anomaliesList += `<li style="margin-bottom: 8px; font-size: 14px;">
                ${anomalie.date} : ${anomalie.time} : SHIFT : ${anomalie.shift} :COMM : ${anomalie.comment}
            </li>`;
        });

        // Preload the logo
        const logoImg = new Image();
        logoImg.onload = function() {
            generatePV();
        };
        logoImg.onerror = function() {
            // If logo fails to load, generate PV anyway
            generatePV();
        };
        logoImg.src = "https://pointage.ia-performances.com/img/logo1.png";

        function generatePV() {
            const pvContent = `
                <div style="padding: 40px; font-family: Arial, sans-serif; line-height: 1.6;">
                   <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 30px;">
                        <img src="https://pointage.ia-performances.com/img/logo1.png" style="height: 80px; margin-right: 20px;" alt="Logo" onError="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div style="width: 100px; height: 80px; margin-right: 20px; background: #f0f0f0; border: 2px solid #ddd; display: none; align-items: center; justify-content: center; font-size: 12px; color: #666;">
                            LOGO
                        </div>
                        <h2 style="margin: 0; text-decoration: underline; flex: 1; text-align: center;">
                            PROCÈS-VERBAL DE MANQUE DE POINTAGE
                        </h2>
                        <div style="width: 100px;"></div>
                    </div>
                    
                    <div style="margin-bottom: 30px;">
                        <p><strong>Je soussigné :</strong></p>
                        <p><strong>Nom prénom :</strong> ${user.nom.toUpperCase()} ${user.prenom.toUpperCase()}</p>
                        <p><strong>Titulaire de la CIN :</strong> ${user.cin}</p>
                        <p><strong>Fonction :</strong> ${user.fonction.toUpperCase()}</p>
                        <p><strong>Matricule :</strong> ${user.matricule}</p>
                    </div>
                    
                    <p style="margin-bottom: 20px;">
                        <strong>Que j'ai un manque de pointage électronique d'entrée/sortie en date :</strong>
                    </p>
                    
                    <ul style="list-style-type: none; padding-left: 20px; margin-bottom: 40px;">
                        ${anomaliesList}
                    </ul>
                    
                    <div style="margin-top: 60px;">
                        <table style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <tr style="border: 1px solid black;">
                                <th style="border: 1px solid black; padding: 15px; text-align: center; background-color: #f5f5f5;">
                                    Intéressé
                                </th>
                                <th style="border: 1px solid black; padding: 15px; text-align: center; background-color: #f5f5f5;">
                                    Relai RH
                                </th>
                                <th style="border: 1px solid black; padding: 15px; text-align: center; background-color: #f5f5f5;">
                                    Chef de site
                                </th>
                            </tr>
                            <tr style="border: 1px solid black;">
                                <td style="border: 1px solid black; padding: 40px; text-align: center; height: 80px;">
                                    &nbsp;
                                </td>
                                <td style="border: 1px solid black; padding: 40px; text-align: center; height: 80px;">
                                    &nbsp;
                                </td>
                                <td style="border: 1px solid black; padding: 40px; text-align: center; height: 80px;">
                                    &nbsp;
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div style="margin-top: 30px; text-align: center; font-size: 12px; color: #666;">
                        <p>Date d'impression : ${new Date().toLocaleDateString('fr-FR')}</p>
                    </div>
                </div>
            `;

            // Create a new window for printing
            const printWindow = window.open('', '_blank', 'width=800,height=600');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>PV Manque de Pointage - ${user.nom} ${user.prenom}</title>
                        <style>
                            body { margin: 0; padding: 0; }
                            @media print {
                                body { margin: 0; }
                                @page { margin: 1cm; }
                            }
                        </style>
                    </head>
                    <body>
                        ${pvContent}
                    </body>
                </html>
            `);
            printWindow.document.close();

            // Wait a bit for the content to load before printing
            setTimeout(function() {
                printWindow.print();
            }, 500);
        }
    }

    function printAllUsersPV() {
        // Filter users who have anomalies
        const usersWithAnomalies = usersData.filter(user => user.anomalies.length > 0);

        if (usersWithAnomalies.length === 0) {
            alert('Aucune anomalie trouvée pour tous les utilisateurs');
            return;
        }

        // Preload the logo
        const logoImg = new Image();
        logoImg.onload = function() {
            generateAllPVs();
        };
        logoImg.onerror = function() {
            generateAllPVs();
        };
        logoImg.src = "https://pointage.ia-performances.com/img/logo1.png";

        function generateAllPVs() {
            let allPVsContent = '';

            usersWithAnomalies.forEach(function(user, index) {
                let anomaliesList = '';
                user.anomalies.forEach(function(anomalie) {
                    anomaliesList += `<li style="margin-bottom: 8px; font-size: 14px;">
                    ${anomalie.date} : ${anomalie.time} : SHIFT : ${anomalie.shift} :COMM : ${anomalie.comment}
                </li>`;
                });

                const pvContent = `
                <div style="padding: 40px; font-family: Arial, sans-serif; line-height: 1.6; ${index > 0 ? 'page-break-before: always;' : ''}">
                   <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 30px;">
                        <img src="https://pointage.ia-performances.com/img/logo1.png" style="height: 80px; margin-right: 20px;" alt="Logo" onError="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div style="width: 100px; height: 80px; margin-right: 20px; background: #f0f0f0; border: 2px solid #ddd; display: none; align-items: center; justify-content: center; font-size: 12px; color: #666;">
                            LOGO
                        </div>
                        <h2 style="margin: 0; text-decoration: underline; flex: 1; text-align: center;">
                            PROCÈS-VERBAL DE MANQUE DE POINTAGE
                        </h2>
                        <div style="width: 100px;"></div>
                    </div>
                    
                    <div style="margin-bottom: 30px;">
                        <p><strong>Je soussigné :</strong></p>
                        <p><strong>Nom prénom :</strong> ${user.nom.toUpperCase()} ${user.prenom.toUpperCase()}</p>
                        <p><strong>Titulaire de la CIN :</strong> ${user.cin}</p>
                        <p><strong>Fonction :</strong> ${user.fonction.toUpperCase()}</p>
                        <p><strong>Matricule :</strong> ${user.matricule}</p>
                    </div>
                    
                    <p style="margin-bottom: 20px;">
                        <strong>Que j'ai un manque de pointage électronique d'entrée/sortie en date :</strong>
                    </p>
                    
                    <ul style="list-style-type: none; padding-left: 20px; margin-bottom: 40px;">
                        ${anomaliesList}
                    </ul>
                    
                    <div style="margin-top: 60px;">
                        <table style="width: 100%; border-collapse: collapse; border: 2px solid black;">
                            <tr style="border: 1px solid black;">
                                <th style="border: 1px solid black; padding: 15px; text-align: center; background-color: #f5f5f5;">
                                    Intéressé
                                </th>
                                <th style="border: 1px solid black; padding: 15px; text-align: center; background-color: #f5f5f5;">
                                    Relai RH
                                </th>
                                <th style="border: 1px solid black; padding: 15px; text-align: center; background-color: #f5f5f5;">
                                    Chef de site
                                </th>
                            </tr>
                            <tr style="border: 1px solid black;">
                                <td style="border: 1px solid black; padding: 40px; text-align: center; height: 80px;">
                                    &nbsp;
                                </td>
                                <td style="border: 1px solid black; padding: 40px; text-align: center; height: 80px;">
                                    &nbsp;
                                </td>
                                <td style="border: 1px solid black; padding: 40px; text-align: center; height: 80px;">
                                    &nbsp;
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div style="margin-top: 30px; text-align: center; font-size: 12px; color: #666;">
                        <p>Date d'impression : ${new Date().toLocaleDateString('fr-FR')}</p>
                    </div>
                </div>
            `;

                allPVsContent += pvContent;
            });

            // Create a new window for printing all PVs
            const printWindow = window.open('', '_blank', 'width=800,height=600');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Tous les PVs Manque de Pointage</title>
                    <style>
                        body { margin: 0; padding: 0; }
                        @media print {
                            body { margin: 0; }
                            @page { margin: 1cm; }
                        }
                    </style>
                </head>
                <body>
                    ${allPVsContent}
                </body>
            </html>
        `);
            printWindow.document.close();

            // Wait a bit for the content to load before printing
            setTimeout(function() {
                printWindow.print();
            }, 1000);
        }
    }
</script>