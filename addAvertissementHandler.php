<?php

    require_once('./utils/conn.php');

    if(isset($_POST['submit'])){
        $etd = $_POST['etd'];
        $mod = $_POST['mod'];
        $avert = $_POST['avert'];
        // echo $etd."--".$mod."--".$phtName;


        $req = $conn->prepare("UPDATE absences SET avertissement=? WHERE nom_pren_Etd=? and nom_module=?");
        $params = array($avert, $etd, $mod);
        $req->execute($params);
       

        header("location:dashboardAbsEtd.php");
        
    }