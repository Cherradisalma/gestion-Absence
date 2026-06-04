<?php

    require_once("./utils/conn.php");

    if(isset($_GET['etd']) && isset($_GET['mod']) && isset($_GET['date']) && isset($_GET['heureDeb']) && isset($_GET['heureFin']) && isset($_GET['niveau']))
    {
        $etudiant = $_GET['etd'];
        $module = $_GET['mod'];
        $dateAbs = $_GET['date'];
        $heureDeb = $_GET['heureDeb'];
        $heureFin = $_GET['heureFin'];
        $niveau = $_GET['niveau'];

        // echo $etudiant . " - " . $module . " - " . $dateAbs . " - " . $heureDeb . " - " . $heureFin . " - " . $niveau;
        
    }

    ?>


<?php require_once('./securiteBySession.php'); ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="./static/css/style.css">
</head>
<body>
    <?php require_once('./includes/navbar.php'); ?>

    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-success">
                    <div class="panel-heading">
                        Repondre a l'avertissement :
                    </div>
                    <div class="panel-body">
                        <form action="reponseAbsenceHandler.php" method="post">
                            <input type="hidden" name="etd" value="<?= $_GET['etd']; ?>">
                            <input type="hidden" name="mod" value="<?= $_GET['mod']; ?>">   
                            <input type="hidden" name="date" value="<?= $_GET['date']; ?>">   
                            <input type="hidden" name="heureDeb" value="<?= $_GET['heureDeb']; ?>">   
                            <input type="hidden" name="heureFin" value="<?= $_GET['heureFin']; ?>">   
                            <input type="hidden" name="niveau" value="<?= $_GET['niveau']; ?>">   
                            <div class="form-group">
                                <textarea name="motif" placeholder="Ecrire le motif  d'absence ...." rows="20" cols="70" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <input type="submit" name="submit" class="form-control btn btn-success" value="Repondre">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>