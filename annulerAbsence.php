<?php        
   
    require_once('./utils/conn.php');
   
    if(isset($_GET['etd']) && isset($_GET['mod']) && isset($_GET['date']) && isset($_GET['heureDeb']) && isset($_GET['heureFin']) && isset($_GET['niveau']))
    {
        $etudiant = $_GET['etd'];
        $module = $_GET['mod'];
        $dateAbs = $_GET['date'];
        $heureDeb = $_GET['heureDeb'];
        $heureFin = $_GET['heureFin'];
        $niveau = $_GET['niveau'];

        // echo "etudiant : $etudiant <br> module : $module <br> date : $dateAbs <br> heureDeb : $heureDeb <br> heureFin : $heureFin <br> niveau : $niveau";

        $req = $conn->prepare("DELETE FROM absences WHERE nom_pren_Etd = ? AND nom_module = ? AND dateAbs = ? AND heureDeb = ? AND heureFin = ? AND niveau = ?");
        $params = array($etudiant, $module, $dateAbs, $heureDeb, $heureFin, $niveau);
        $req->execute($params);

        header("location:detailAbsEtd.php?etd={$etudiant}&mod={$module}");
    }
    



?>