<?php require_once('./securiteBySession.php'); ?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des étudiants</title>
    <link rel="icon" href="./static/assets/img/eserviceslogo1.png" type="image/x-icon">
    <link rel="stylesheet" href="./static/css/style.css">

    <!-- <style>
        body {
            background-image: url('./static/assets/img/ensah.png'); /* chemin de votre image de fond */
            background-size: cover;      /* couvre tout l'écran */
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
        }
    </style> -->


    <!-- <style>
    body {
        margin: 0;
        font-family: 'Berlin Sans FB Demi';
    }

    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 99%;
        height: 90%;
       
       margin-top: 6%;
       margin-left: 4%;
       margin-bottom: 20%;



        background-image: url('./static/assets/img/ensah.png');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;

        filter: blur(2px);
        transform: scale(1.1);

        z-index: -1;
    }
    </style> -->



</head>
<body style="font-family: 'Berlin Sans FB Demi'">
    <?php require_once('./includes/navbar.php'); ?>

    <div class="container" style="margin-top: 8%;">
        <div class="jumbotron">
            
            <?php if(session_status()==PHP_SESSION_NONE)
                session_start();
                if(isset($_SESSION['loginSuccess'])){
                    $login = $result = substr($_SESSION['loginSuccess']['login'], 0, -2);

                    echo "<h1>Bienvenue ".$login." </h1>";
                }
                ?>

            <h1>Espace etudiant</h1>      
            <p>Bootstrap is the most popular HTML, CSS, and JS framework for developing responsive, mobile-first projects on the web.</p>
        </div>
        <!-- <p>This is another text.</p>       -->
    </div>

</body>
</html>

