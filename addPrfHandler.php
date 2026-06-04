<?php

    require_once('./utils/conn.php');

    if(isset($_POST['submit'])){
        $nomComplet = $_POST['np'];
        $ppr = $_POST['ppr'];

        echo $nomComplet.'---'.$ppr;


        $req = $conn->prepare("INSERT INTO personnels (nomEtpren, ppr) VALUES (?, ?)");
        $params = array($nomComplet, $ppr);
        $req->execute($params);

        // Récupérer l'id généré automatiquement
        $idPrf = $conn->lastInsertId();

        $parts = explode(" ", $nomComplet);
        $prenom = $parts[0] . substr($parts[1], 0, 2);

        $req2 = $conn->prepare("INSERT INTO users (login, password, role, status, idEtudiant, idPersonnel) VALUES (?, ?, ?, ?, ?, ?)");
        $params2 = array($prenom, md5('prof'), 'prof', 1, null, $idPrf);
        $req2->execute($params2);

        header("location:index.php");


    }

?>