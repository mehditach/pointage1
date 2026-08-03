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
            padding: 2mm 5mm;
            background: #fff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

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

        .card-top .subheader {
            font-size: 7.5pt;
            font-weight: bold;
            letter-spacing: 1mm;
            color: #000000;
            margin-top: 0.8mm;
        }

        .main-layout {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2mm;
            table-layout: fixed;
        }

        .main-layout td {
            vertical-align: middle;
        }

        .left-cell {
            width: 62%;
        }

        .right-cell {
            width: 38%;
            text-align: center;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .info-table td {
            padding: 0.9mm 0;
            vertical-align: middle;
        }

        .info-table .label {
            width: 14mm;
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

        .qr-frame {
            display: inline-block;
            padding: 1mm;
        }

        .qr-frame img {
            display: block;
        }
    </style>
</head>

<body>

    <?php foreach ($users as $i => $user): ?>
        <?php if ($i > 0): ?><pagebreak /><?php endif; ?>
        <div class="id-card">
            <div class="card-top">
                <img
                    src="<?= $this->Html->url('/img/badges/header-logo.png', true) ?>"
                    alt="logo"
                    width="130"
                    height="30" style="display:block; margin-top:1mm; margin-bottom:1mm;">
                <header>GRAND STADE HASSAN II</header>
                <div class="subheader">CARTE BUS</div>
            </div>

            <table class="main-layout">
                <tr>
                    <td class="left-cell">
                        <table class="info-table">
                            <tr>
                                <td class="label">Matricule</td>
                                <td class="colon">:</td>
                                <td class="value"><?= h(strtoupper($user['User']['mat_client'])) ?></td>
                            </tr>
                            <tr>
                                <td class="label">Nom</td>
                                <td class="colon">:</td>
                                <td class="value"><?= h(strtoupper($user['User']['nom'])) ?></td>
                            </tr>
                            <tr>
                                <td class="label">Prénom</td>
                                <td class="colon">:</td>
                                <td class="value"><?= h(strtoupper($user['User']['prenom'])) ?></td>
                            </tr>
                            <tr>
                                <td class="label">CIN</td>
                                <td class="colon">:</td>
                                <td class="value"><?= h(strtoupper($user['User']['CIN'])) ?></td>
                            </tr>
                        </table>
                    </td>
                    <td class="right-cell">
                        <?php if (!empty($user['qrDataUri'])): ?>
                            <div class="qr-frame">
                                <img src="<?= $user['qrDataUri'] ?>" alt="QR" width="75" height="75">
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        </div>
    <?php endforeach; ?>

</body>

</html>
