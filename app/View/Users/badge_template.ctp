<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            color: white;
            font-family: "Montserrat", sans-serif;
            font-optical-sizing: auto;
            font-style: normal;
            letter-spacing: 1px;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #9ec4c1;
        }


        .id-card {
            width: 86mm;
            height: 54mm;
            /* ⬅ REQUIRED */
            background-color: #9ec4c1;
            padding: 0 4mm;
            position: relative;
            /* ⬅ REQUIRED */
        }



        /* Top Section */
        .card-top {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-bottom: 2mm;
        }

        .card-top img {
            height: 5mm !important;
            /* ⬅ reduce logo size */
            width: 20mm !important;
            /* ⬅ force max width */
            object-fit: contain;
            margin-bottom: 1mm;
        }


        .card-top header {
            font-size: 10pt;
            font-weight: bold;
            line-height: 1.1;
            letter-spacing: 0.5mm;
            color: #ffffff;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 0.6mm 0;
            /* ⬅ tighter rows */
            vertical-align: middle;
        }

        .info-table .label {
            width: 14mm;
            /* ⬅ closer to value */
            padding-right: 1.5mm;
            /* ⬅ less gap */
            font-size: 4pt;
            font-weight: 800;
            color: #545454;
            text-align: right;
            letter-spacing: 1px;

        }

        .label span {
            transform: translateY(0.6mm);
        }

        .info-table .label,
        .info-table .value {
            line-height: 1.1;
            /* ⬅ reduces vertical space */
        }

        .info-table .value {
            font-size: 6pt;
            font-weight: bold;
            color: #ffffff;
            letter-spacing: 1px;
        }

        .main-layout {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5mm;
            margin-top: 10mm;
        }

        .main-layout td {
            vertical-align: middle;
            /* ⬅ vertical centering */
        }

        .left-cell {
            width: 70%;
        }

        .right-cell {
            width: 30%;
            text-align: right;
            padding-right: 2mm;
        }


        /* Main Content Area */
        .card-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1.5mm;
        }

        /* Text rows */
        .text-row {
            display: flex;
            align-items: flex-start;
            /* important for wrapping */
            line-height: 1.2;
        }

        .label {
            width: 14mm;
            color: #545454;
            font-weight: 800;
            font-size: 4pt;
            white-space: nowrap;
            flex-shrink: 0;
            text-align: end;

            margin-top: 1.2mm;
            /* ⬅ moves label slightly DOWN */
        }



        .value {
            font-size: 7pt;
            font-weight: bold;
            flex: 1;
            /* same value column for all rows */
            word-break: break-word;
        }


        /* Logo Section */
        /* ================= LOGO ================= */
        .card-logo {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 73px;
            /* Largeur fixe */
            height: 73px;
            /* Hauteur fixe - AJOUTÉ */
        }

        .card-logo img {
            width: 100%;
            height: 100%;
            /* MODIFIÉ de auto à 100% */
            object-fit: contain;
            /* AJOUTÉ - garde les proportions sans déformation */
        }

        .card-bottom {
            position: absolute;
            bottom: 5mm;
            /* ⬅ move up/down here */
            left: 0;
            width: 100%;
            text-align: center;

            font-size: 10pt;
            font-weight: bold;
            letter-spacing: 2px;
            color: white;
        }
    </style>
</head>

<body>
    <div class="id-card">
        <div class="card-top">
            <img
                src="<?= $this->Html->url('/img/badges/header-logo.png', true) ?>"
                alt="cup"
                width="130"
                height="30" style="display:block; margin-top:2mm; margin-bottom:2mm;">
            <header>GRAND STADE HASSAN II</header>
        </div>
        <table class="main-layout">
            <tr>
                <!-- LEFT SIDE : TEXT -->
                <td class="left-cell">
                    <table class="info-table">
                        <?php if (!empty($showMatricule)): ?>
                            <tr>
                                <td class="label">MAT</td>
                                <td class="value"><?= h(strtoupper($user['User']['mat_client'])) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td class="label">NOM</td>
                            <td class="value"><?= h(strtoupper($user['User']['nom'])) ?></td>
                        </tr>
                        <tr>
                            <td class="label">PRENOM</td>
                            <td class="value"><?= h(strtoupper($user['User']['prenom'])) ?></td>
                        </tr>
                        <tr>
                            <td class="label">FONCTION</td>
                            <td class="value">
                                <?php echo !empty($user['Poste']['poste']) ? h($user['Poste']['poste']) : '-'; ?>
                            </td>
                        </tr>



                        <tr>
                            <td class="label">ORGANISME</td>
                            <td class="value">
                                <?php
                                switch ($badgeType) {
                                    case 'anep':
                                        echo 'MAITRE D’OUVRAGE DELEGUE';
                                        break;
                                    case 'populous':
                                        echo 'ARCHITECTE ASSOCIE';
                                        break;
                                    case 'oualalou':
                                        echo 'ARCHITECTE MANDATAIRE';
                                        break;
                                    case 'geocoding':
                                        echo 'TOPOGRAPHE EXTERIEUR';
                                        break;
                                    case 'socotec':
                                        echo 'BUREAU DE CONTROLE TECHNIQUE';
                                        break;
                                    case 'maffeis':
                                        echo 'MAITRISE D’OEUVRE STRUCTURE';
                                        break;
                                    case 'lpee':
                                        echo 'LABORATOIRE EXTERIEUR';
                                        break;
                                    case 'me_engineers':
                                        echo 'MAITRISE D’OEUVRE FLUIDES';
                                        break;
                                    case 'rlb':
                                        echo 'ECONOMISTES';
                                        break;
                                    case 'sonarges':
                                        echo 'MAITRE D’OUVRAGE';
                                        break;

                                    case 'sgtm_avec_matricule':
                                    case 'sgtm_sans_matricule':
                                    case 'sgtmv1_avec_matricule':
                                    case 'sgtmv1_sans_matricule':
                                    case 'tgcc_avec_matricule':
                                    case 'tgcc_sans_matricule':
                                        echo 'GROUPEMENT ENTREPRISES LOT N°2';
                                        break;

                                    default:
                                        echo '';
                                }
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>

                <!-- RIGHT SIDE : LOGO -->
                <td class="right-cell">
                    <img
                        src="<?= $this->Html->url($badgeImage, true) ?>"
                        alt="badge"
                        width="70"
                        height="70"
                        style="display:block;">
                </td>
            </tr>
        </table>


        <div class="card-bottom">ACCES</div>
    </div>
</body>

</html>