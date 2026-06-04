<?php

    require_once './utils/conn.php';

    if(isset($_GET['etd']) && isset($_GET['mod'])){
        $etudiant = $_GET['etd'];
        $module = $_GET['mod'];

                        

    $sql = "
            SELECT 
                nom_pren_Etd,
                niveau,
                nom_module,
                dateAbs,
                avertissement, 
                motif
            FROM absences
            WHERE nom_pren_Etd = ? 
            AND nom_module = ?
            AND avertissement IS NOT NULL
            ORDER BY dateAbs DESC
        ";

    
        $req = $conn->prepare($sql);
        $req->execute([$etudiant, $module]);
        $result = $req->fetchAll(PDO::FETCH_ASSOC);
        // var_dump($result);

}

?>


<!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Document</title>
    </head>
    <body>
        <?php require_once('./includes/navbar.php'); ?>

        <div class="container">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel panel-default" style="margin-top: 10%;">
                        <div class="panel-heading">
                            Détail d'avertissement de l'étudiant(e) :
                            <b><span class="label label-primary"> <?= @$_GET['etd'];?> </span></b>
                        </div>
                        <div class="panel-body">
                            <table class="table">
                                <tr>
                                    <th>Nom Module</th>
                                    <th>Date d'avertissement</th>
                                    <th>Avertissement</th>
                                    <th>Motif d'absence</th>
                                </tr>

                                <?php foreach($result as $avert){ ?>
                                    <tr>
                                        <td> <?= $avert['nom_module']; ?> </td>
                                        <td> <?= $avert['dateAbs']; ?> </td>
                                        <td> <?= $avert['avertissement']; ?> </td>
                                        <td> <?= $avert['motif']; ?> </td>
                                    </tr>
                                <?php } ?>
                            </table>
                        </div>
                        <div class="panel-footer">
                            <center>
                                <button class="btn btn-default" onclick="history.back()">
                                    ⬅ Retour
                                </button>
                            </center>

                        </div>
                    </div>
                </div>
            </div>
        </div>


    </body>
    </html>

