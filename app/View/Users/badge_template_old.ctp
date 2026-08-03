<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>ANEP</title>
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
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .id-card {
            width: 86mm;
            height: 54mm;
            padding: 1mm 3mm 2mm 3mm;
            background-color: #9ec4c1;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Top Section */
        .card-top {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-bottom: 3mm;
        }

        .card-top img {
            height: 8mm;
            width: auto;
            margin-bottom: 1mm;
        }

        .card-top header {
            font-size: 10pt;
            font-weight: bold;
            line-height: 1.1;
        }

        /* Content wrapper */
       .card-content-sup {
    display: flex;
    gap: 4mm;
    margin-bottom: 0mm;
    justify-content: space-between;
    align-items: flex-start;
    flex: 1;
    padding-top: 8px;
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
    align-items: flex-start; /* important for wrapping */
    line-height: 1.2;
}

.label {
    width: 14mm;
    color: #545454;
    font-weight: 600;
    font-size: 4pt;
    white-space: nowrap;
    flex-shrink: 0;
    text-align: end;

    margin-top: 1.2mm; /* ⬅ moves label slightly DOWN */
}



        .value {
    font-size: 7pt;
    font-weight: bold;
    flex: 1;                  /* same value column for all rows */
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
            padding: 1mm;
            border-radius: 2mm;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 10pt;
            font-weight: bold;
            letter-spacing: 2px;
            text-align: center;
        }

      
    
    </style>
</head>

<body>
    <div class="id-card">
        <div class="card-top">
            <img src="<?= $this->Html->url('/img/badges/header-logo.png', true) ?>" alt="cup" class="header-logo">
            <header>GRAND STADE HASSAN II</header>
        </div>
        <div class="card-content-sup">
            <div class="card-content">
                <div class="text-row">
                    <div class="label">NOM</div>
                    <div class="value"><?= h(strtoupper($user['User']['nom'])) ?></div>
                </div>
                <div class="text-row">
                    <div class="label">PRENOM</div>
                    <div class="value"><?= h(strtoupper($user['User']['prenom'])) ?></div>
                </div>
                <div class="text-row">
                    <div class="label">FONCTION</div>
                    <div class="value"><?= !empty($user['Poste']['poste']) ? h(strtoupper($user['Poste']['poste'])) : '' ?></div>
                </div>
                <?php if (!empty($showMatricule)): ?>
                    <div class="text-row">
                        <div class="label">MATRICULE</div>
                        <div class="value"><?= !empty($user['User']['mat']) ? h(strtoupper($user['User']['mat'])) : '' ?></div>
                    </div>
                <?php endif; ?>
                <div class="text-row">
                    <div class="label">ORGANISME</div>
                    <div class="value"><?= !empty($user['Departement']['name']) ? h(strtoupper($user['Departement']['name'])) : '' ?></div>
                </div>
            </div>
            <div class="card-logo">
                <img
                    src="<?= $this->Html->url($badgeImage, true) ?>"
                    alt="badge"
                    class="<?= h($badgeClass); ?>">
            </div>
        </div>
        <div class="card-bottom">ACCES</div>
    </div>
</body>

</html>