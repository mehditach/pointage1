<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BADGE SGTM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <style>
        /* ================= RESET ================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Lora", serif;
            color: #000;
        }

        /* ================= BODY ================= */
        body {
            background: #fff;
            padding: 0;
        }

        /* ================= CARD ================= */
        .id-card {
            /* width: 86mm;
            height: 54mm; */
            padding: 0mm 4mm 0mm 3mm;
            background: #fff;
            border: 1px solid #e9e2e2;
            /* overflow: hidden; */
        }

        /* ================= LAYOUT ================= */
        .card-content-sup {
            display: block;
        }

        /* ================= LOGO ================= */
        .card-logo {
            float: right;
            width: 40px;
            /* Largeur fixe */
            height: 40px;
            /* Hauteur fixe - AJOUTÉ */
            margin-left: 10px;
            margin-top: 2px;
        }

        .card-logo img {
            width: 100%;
            height: 100%;
            /* MODIFIÉ de auto à 100% */
            object-fit: contain;
            /* AJOUTÉ - garde les proportions sans déformation */
        }

        /* ================= TEXT ================= */
        .card-content {
            font-size: 12px;
            line-height: 1.6;
            padding-top: 30px;
        }

        /* Clear float */
        .card-content::after {
            content: "";
            display: block;
            clear: both;
        }


        /* ================= ROWS ================= */
        .text-row {
            width: 100%;
            font-size: 12px;
            line-height: 1.6;
        }

        /* Label + colon column */
        .label,
        .colon {
            display: table-cell;
            vertical-align: top;
        }

        .label {
            width: 55px;
            font-size: 10px;
            white-space: nowrap;
        }

        .colon {
            width: 10px;
            text-align: center;
        }

        /* Value column */
        .value {
            display: table-cell;
            font-size: 10px;
            font-weight: bold;
            white-space: normal;
            word-break: break-word;
        }
    </style>
</head>

<body>

    <div class="id-card">
        <div class="card-content-sup">

            <!-- LOGO MUST COME FIRST -->
            <div class="card-logo">
                <img
                    src="<?= $this->Html->url($badgeImage, true) ?>"
                    alt="badge"
                    class="<?= h($badgeClass); ?>">
            </div>

            <div class="card-content">
                <?php if (!empty($showMatricule)): ?>
                    <div class="text-row">
                        <span class="label">Matricule</span>
                        <span class="colon">:</span>
                        <span class="value"><?= h(strtoupper($user['User']['mat'])) ?></span>
                    </div>
                <?php endif; ?>

                <div class="text-row">
                    <span class="label">CIN</span>
                    <span class="colon">:</span>
                    <span class="value">A681385</span>
                </div>

                <div class="text-row">
                    <span class="label">Nom</span>
                    <span class="colon">:</span>
                    <span class="value"><?= h(strtoupper($user['User']['nom'] . ' ' . $user['User']['prenom'])) ?></span>
                </div>

                <div class="text-row">
                    <span class="label">Fonction</span>
                    <span class="colon">:</span>
                    <span class="value"><?= h(strtoupper($user['Poste']['poste'])) ?></span>
                </div>

                <div class="text-row">
                    <span class="label">Section</span>
                    <span class="colon">:</span>
                    <span class="value"><?= h(strtoupper($user['Section']['section'])) ?></span>
                </div>

                <div class="text-row">
                    <span class="label">Chantier</span>
                    <span class="colon">:</span>
                    <span class="value">CONSTRUCTION GRAND STADE BENSLIMANE</span>
                </div>
            </div>

        </div>
    </div>


</body>

</html>