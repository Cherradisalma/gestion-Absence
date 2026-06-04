<?php require_once('./securiteBySession.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des étudiants</title>

    <link rel="icon" href="./static/assets/img/eserviceslogo1.png" type="image/x-icon">
    <link rel="stylesheet" href="./static/css/style.css">

    <!-- Bootstrap (si pas déjà inclus dans ton projet) -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

</head>

<body style="font-family:'Berlin Sans FB Demi'; background:#f5f6fa;">

<?php require_once('./includes/navbar.php'); ?>

<div class="container" style="margin-top:8%;">

    <!-- HEADER -->
    <div class="jumbotron text-center" style="
        background: linear-gradient(120deg,#2c3e50,#3498db);
        color:white;
        border-radius:12px;
        padding:35px;
        box-shadow:0 8px 20px rgba(0,0,0,0.15);
    ">

        <?php
            if(session_status()==PHP_SESSION_NONE){
                session_start();
            }

            if(isset($_SESSION['loginSuccess'])){
                $login = substr($_SESSION['loginSuccess']['login'], 0, -2);

                echo "<h2 style='font-weight:600; letter-spacing:1px;'>
                        👋 Bienvenue <span style='color:#f1c40f;'>$login</span>
                      </h2>";
            } else {
                echo "<h2>👋 Bienvenue</h2>";
            }
        ?>

        <p style="
            font-size:16px;
            opacity:0.9;
            margin-top:10px;
            letter-spacing:0.5px;
        ">
            Espace Étudiant — Suivi des absences & parcours académique
        </p>

        <div style="margin-top:15px;">
            <span style="
                display:inline-block;
                padding:6px 12px;
                background:rgba(255,255,255,0.15);
                border-radius:20px;
                font-size:12px;
            ">
                🎓 Plateforme ENSAH
            </span>
        </div>

    </div>

    <!-- SIMPLE INFO BLOCK -->
    <div class="row text-center">

        <!-- <div class="col-md-4">
            <div class="panel panel-default" style="
                border-radius:10px;
                box-shadow:0 5px 15px rgba(0,0,0,0.08);
                transition:0.3s;
            ">
                <div class="panel-body">
                    📚 <b>Modules</b><br>
                    <small>Consulter vos cours</small>
                </div>
            </div>
        </div> -->

        <div class="col-md-4 col-md-offset-4">
            <div class="panel panel-default" style="
                border-radius:10px;
                box-shadow:0 5px 15px rgba(0,0,0,0.08);
                transition:0.3s;
            ">
                <div class="panel-body">
                    <a href="dashboardAbsEtdV2.php" style="text-decoration:none; color:inherit;">
                        📊 <b>Absences</b><br>
                        <small>Suivi académique</small>
                    </a>
                </div>
            </div>
        </div>

        <!-- <div class="col-md-4">
            <div class="panel panel-default" style="
                border-radius:10px;
                box-shadow:0 5px 15px rgba(0,0,0,0.08);
                transition:0.3s;
            ">
                <div class="panel-body">
                    ⚠️ <b>Avertissements</b><br>
                    <small>Historique complet</small>
                </div>
            </div>
        </div> -->

    </div>

</div>

</body>
</html>