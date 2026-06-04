<?php

    require_once('./utils/conn.php');


    if(isset($_POST['etd']) && isset($_POST['mod']) && isset($_POST['date']) && isset($_POST['heureDeb']) && isset($_POST['heureFin']) && isset($_POST['niveau'])) {

    $etudiant = $_POST['etd'];
    $module = $_POST['mod'];
    $dateAbs = $_POST['date'];
    $heureDeb = $_POST['heureDeb'];
    $heureFin = $_POST['heureFin']; 
    $niveau = $_POST['niveau'];

    $motif = $_POST['motif'];

    // echo $etudiant . " - " . $module . " - " . $dateAbs . " - " . $heureDeb . " - " . $heureFin . " - " . $niveau. " - " . $motif;



    $quer = "UPDATE absences 
            SET motif = ?
            WHERE nom_pren_Etd = ? AND nom_module = ? AND dateAbs = ? AND heureDeb = ? AND heureFin = ? AND niveau = ?";
    
    $req = $conn->prepare($quer);
    $req->execute([$motif, $etudiant, $module, $dateAbs, $heureDeb, $heureFin, $niveau]);
    header("Location: detailAbsEtdOld.php?etd=$etudiant&mod=$module&date=$dateAbs&heureDeb=$heureDeb&heureFin=$heureFin&niveau=$niveau");

    }

?>