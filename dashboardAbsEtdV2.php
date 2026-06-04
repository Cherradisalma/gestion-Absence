<?php require_once('./securiteBySession.php'); ?>

<?php
// cSpell:disable s

$idC =  $_SESSION['loginSuccess']['idEtudiant'];

require_once('./utils/conn.php');

$sqlQuery = "SELECT nomEtprenom	 FROM etudiants WHERE idEtd = ?";
$req = $conn->prepare($sqlQuery);
$params = array($idC);
$req->execute($params);
$result = $req->fetch(PDO::FETCH_ASSOC);

$nomPren =  $result['nomEtprenom'];
// echo $nomPren;

$req2 = $conn->prepare("SELECT * FROM absences WHERE nom_pren_Etd = ? GROUP BY nom_pren_Etd, nom_module");
$params2 = array($nomPren);
$req2->execute($params2);
$res = $req2->fetchAll(PDO::FETCH_ASSOC);


// var_dump($res);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des étudiants</title>
    <link rel="icon" href="./static/assets/img/eserviceslogo1.png" type="image/x-icon">
    <link rel="stylesheet" href="./static/css/style.css">
</head>
<body>
<?php require_once('./includes/navbar.php'); ?>

<div class="container">
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-info">
                <div class="panel-heading">La liste de mes absences</div>
                <div class="panel-body">
                    <table class="table">
                        <tr>
                            <th>#ID</th> <th>Nom & Prénom Etudiant</th> <th>Niveau</th> <th>Nom Module</th> <th>Description</th>
                        </tr>
                        <?php foreach($res as $etd){ ?>
                            <tr>
                                <td> <?php echo $etd['idAbs']; ?> </td>
                                <td> <?php echo $etd['nom_pren_Etd']; ?> </td>
                                <td> <?php echo $etd['niveau']; ?> </td>
                                <td> <?php echo $etd['nom_module']; ?> </td>
                                <?php
                                    if(session_status()==PHP_SESSION_NONE)
                                        session_start();
                                    if(isset($_SESSION['loginSuccess'])){
                                        if($_SESSION['loginSuccess']['role']=="prof"){?>
                                        <td>
                                            <a href="detailAbsEtd.php?etd=<?= $etd['nom_pren_Etd']; ?>&mod=<?= $etd['nom_module']; ?>" class="btn btn-success">Détails</a>
                                        </td>
                                        <?php } else {?>
                                        <td>
                                            <a href="detailAbsEtdOld.php?etd=<?= $etd['nom_pren_Etd']; ?>&mod=<?= $etd['nom_module']; ?>" class="btn btn-success">Détails</a>
                                        </td>
                                        <?php } }?>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>