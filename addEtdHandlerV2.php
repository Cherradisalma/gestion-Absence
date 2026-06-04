<?php

    require_once('./utils/conn.php');

    if(isset($_POST['submit'])){
        $nomComplet = $_POST['np'];
        $phtName = $_FILES['pht']['name'];
        $phtPath = $_FILES['pht']['tmp_name'];

        // echo $nomComplet."---".$phtName."---".$phtPath;

        move_uploaded_file($phtPath, "./uploads/$phtName");

        $req = $conn->prepare("INSERT INTO etudiants (nomEtprenom, pht) VALUES (?, ?)");
        $params = array($nomComplet, $phtName);
        $req->execute($params);

        // Récupérer l'id généré automatiquement
        $idEtd = $conn->lastInsertId();

        $parts = explode(" ", $nomComplet);
        $prenom = $parts[0] . substr($parts[1], 0, 2);

        $req2 = $conn->prepare("INSERT INTO users (login, password, role, status, idEtudiant, idPersonnel) VALUES (?, ?, ?, ?, ?, ?)");
        $params2 = array($prenom, md5('etudiant'), 'etd', 1, $idEtd, null);
        $req2->execute($params2);

        header("location:index.php");


    }

?>