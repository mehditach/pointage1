<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: dejavusans, sans-serif;
            color: #000;
        }

        body {
            background: #fff;
            padding: 0;
        }

        .id-card {
            width: 86mm;
            height: 54mm;
            padding: 2mm 5mm 2mm 5mm;
            background: #fff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Top Section */
        .card-top {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-bottom: 1.5mm;
        }

        .card-top img {
            height: 5mm;
            width: 20mm;
            object-fit: contain;
            margin-bottom: 1mm;
        }

        .card-top header {
            font-size: 10pt;
            font-weight: bold;
            line-height: 1.1;
            letter-spacing: 0.5mm;
            color: #000000;
        }

        /* Table takes only what it needs — NO height:100% */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .info-table td {
            padding: 0.35mm 0;
            vertical-align: middle;
        }

        .info-table .label {
            width: 18mm;
            font-size: 10.5px;
        }

        .info-table .colon {
            width: 3mm;
            text-align: center;
            font-size: 10.5px;
        }

        .info-table .value {
            font-weight: bold;
            font-size: 10.5px;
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
        <table class="info-table">
            <?php if (!empty($showMatricule)): ?>
            <tr>
                <td class="label">Matricule</td>
                <td class="colon">:</td>
                <td class="value"><?= h(strtoupper($user['User']['mat_client'] ?? '')) ?></td>
            </tr>
            <?php endif; ?>

            <tr>
                <td class="label">CIN</td>
                <td class="colon">:</td>
                <td class="value"><?= h($user['User']['CIN'] ?? '') ?></td>
            </tr>

            <tr>
                <td class="label">Nom</td>
                <td class="colon">:</td>
                <td class="value"><?= h(strtoupper($user['User']['nom'] . ' ' . $user['User']['prenom'])) ?></td>
            </tr>

            <tr>
                <td class="label">Fonction</td>
                <td class="colon">:</td>
                <td class="value"><?php echo !empty($user['Poste']['poste']) ? h($user['Poste']['poste']) : '-'; ?></td>
            </tr>

            <tr>
                <td class="label">Section</td>
                <td class="colon">:</td>
                <td class="value"><?= h(strtoupper($user['Section']['name'])) ?></td>
            </tr>

            <tr>
                <td class="label">Service</td>
                <td class="colon">:</td>
                <td class="value"><?= h(strtoupper($user['Departement']['name'])) ?></td>
            </tr>

            <tr class="chantier-row">
                <td class="label">Chantier</td>
                <td class="colon">:</td>
                <td class="value" style="width:100%;">
                    <table width="100%" style="border-collapse:collapse;">
                        <tr>
                            <td style="font-weight:bold; font-size:10.5px; vertical-align:middle;">CONSTRUCTION GRAND STADE<br>BENSLIMANE</td>
                            <td style="text-align:right; vertical-align:bottom; white-space:nowrap; padding-bottom:0;">
                                <img src="<?= $this->Html->url('/img/badges/SGTM.png', true) ?>" alt="SGTM" width="62" height="62">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

        </table>
    </div>

</body>

</html>