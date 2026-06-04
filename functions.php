<?php
//cSpell:disable
require_once('./utils/conn.php');

function getAllStudents($conn) {
    $req = $conn->prepare("SELECT * FROM etudiants");
    $req->execute();
    $students = $req->fetchAll();
    return $students;
}

//echo gettype(getAllStudents($conn));


function buildCombo($conn, $tableName, $columnId, $columnLabel, $name = "combo")
{
    $sql = "SELECT $columnId, $columnLabel
            FROM $tableName
            ORDER BY $columnLabel";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $html = "<select name='$name' id='$name' class='form-control' required>";

    $html .= "<option value=''>
                -- Choisir $name --
              </option>";

    while($row = $stmt->fetch(PDO::FETCH_ASSOC))
    {
        $id    = $row[$columnId];
        $label = $row[$columnLabel];

        $html .= "<option value='$label'>
                    $label
                  </option>";
    }

    $html .= "</select>";

    return $html;
}

//echo buildCombo($conn, "etudiants", "idEtd", "nomEtprenom","etudiant");
//echo buildCombo($conn, "users", "idUser", "login","user");
//echo buildCombo($conn, "niveaux", "idNiveau", "niveauAlias","Niveau");




function buildComboModuleEnFctNiveau($conn, $niveau, $name = "module")
{
    $sql = "SELECT idModule, titre
            FROM modules
            WHERE idNiv = ?
            ORDER BY titre";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$niveau]);

    $html = "<select name='$name' id='$name' class='form-control' required>";

    $html .= "<option value=''>-- Choisir module --</option>";

    while($row = $stmt->fetch(PDO::FETCH_ASSOC))
    {
        $id = $row['idModule'];
        $titre = $row['titre'];

        $html .= "<option value='$id'>$titre</option>";
    }

    $html .= "</select>";

    return $html;
}

// echo buildComboModuleEnFctNiveau($conn, 2);


function buildComboModuleNiveau($conn, $name = "module")
{
    $sql = "
        SELECT 
            m.idModule,
            m.titre,
            m.semestre,
            n.niveauAlias
        FROM modules AS m, niveaux AS n
        WHERE m.idNiv = n.idNiveau
        ORDER BY n.niveauAlias, m.semestre, m.titre
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $html = "
        <select 
            name='$name' 
            id='$name' 
            class='form-control'
        >
    ";

    $html .= "
        <option value=''>
            -- Choisir module --
        </option>
    ";

    while($row = $stmt->fetch(PDO::FETCH_ASSOC))
    {
        $id = $row['idModule'];
        $title = $row['titre'];
        $label = $row['titre']
            . " - "
            . $row['niveauAlias']
            . " | "
            . $row['semestre'];

        $html .= "
            <option value='$title'>
                $label
            </option>
        ";
    }

    $html .= "</select>";

    return $html;
}

//echo buildComboModuleNiveau($conn, "Module");


function getDetailAbsenceByStudent($conn, $nomPrenEtd, $nomModule)
{
    $sql = "
        SELECT 
            nom_pren_Etd,
            niveau,
            nom_module,
            dateAbs,
            heureDeb,
            heureFin,
            justification,
            avertissement,
            motif
        FROM absences
        WHERE nom_pren_Etd = ? and nom_module = ?
        ORDER BY dateAbs DESC
    ";

    $stmt = $conn->prepare($sql);
	$params = array($nomPrenEtd, $nomModule);
    $stmt->execute($params);

    // echo "<h3>Détail des absences : $nomPrenEtd</h3>";

    echo "<table class='table table-bordered table-hover'>";



    echo "
        <tr>
            <th>Module</th>
            <th>Date</th>
            <th>Heure Début</th>
            <th>Heure Fin</th>
            <th>Justification</th>
            <th>Avertissement</th>
            <th>Repondre</th>
        </tr>
    ";

    $count = 0;

    while($row = $stmt->fetch(PDO::FETCH_ASSOC))
    {
        $count++;

    $style = "";

    if (!empty($row['avertissement'])) {
        $style = "background-color:red; color:white;";
    }

    $motif = !empty($row['motif']) ? $row['motif'] : "N/A";

        echo "
        <tr>
            <td>{$row['nom_module']}</td>
            <td>{$row['dateAbs']}</td>
            <td>{$row['heureDeb']}</td>
            <td>{$row['heureFin']}</td>
            <td>{$row['justification']}</td>
            <td style='$style'>
                {$row['avertissement']}
            </td> 
            <td>
                <a href='repondreAbsence.php?etd={$row['nom_pren_Etd']}&mod={$row['nom_module']}&date={$row['dateAbs']}&heureDeb={$row['heureDeb']}&heureFin={$row['heureFin']}&niveau={$row['niveau']}' class='btn btn-success btn-sm'>
                    Répondre
                </a>
            </td>
        </tr>
        ";
    }

    if($count == 0)
    {
        echo "
        <tr>
            <td colspan='6' class='text-center'>
                Aucune absence trouvée
            </td>
        </tr>
        ";
    }

    echo "</table>";
}


function getDetailAbsenceByStudent2($conn, $nomPrenEtd, $nomModule)
{
    $sql = "
        SELECT 
            nom_pren_Etd,
            niveau,
            nom_module,
            dateAbs,
            heureDeb,
            heureFin,
            justification
        FROM absences
        WHERE nom_pren_Etd = ? and nom_module = ?
        ORDER BY dateAbs DESC
    ";

    $stmt = $conn->prepare($sql);
	$params = array($nomPrenEtd, $nomModule);
    $stmt->execute($params);

    // echo "<h3>Détail des absences : $nomPrenEtd</h3>";

    echo "<table class='table table-bordered table-hover'>";

    echo "
        <tr>
            <th>Module</th>
            <th>Date</th>
            <th>Heure Début</th>
            <th>Heure Fin</th>
            <th>Justification</th>
            <th>Annulation</th>
        </tr>
    ";

    $count = 0;

    while($row = $stmt->fetch(PDO::FETCH_ASSOC))
    {
        $count++;



        echo "
        <tr>
            <td>{$row['nom_module']}</td>
            <td>{$row['dateAbs']}</td>
            <td>{$row['heureDeb']}</td>
            <td>{$row['heureFin']}</td>
            <td>{$row['justification']}</td>
            <td>
                <a href='annulerAbsence.php?etd={$row['nom_pren_Etd']}&mod={$row['nom_module']}&date={$row['dateAbs']}&heureDeb={$row['heureDeb']}&heureFin={$row['heureFin']}&niveau={$row['niveau']}' class='btn btn-danger btn-sm'>
                   annuler
                </a>
            </td>
        </tr>
        ";
    }

    if($count == 0)
    {
        echo "
        <tr>
            <td colspan='6' class='text-center'>
                Aucune absence trouvée
            </td>
        </tr>
        ";
    }

    echo "</table>";
}

//if(isset($_GET['etd']))
//{
//    $etudiant = $_GET['etd'];
//
//    getDetailAbsenceByStudent($conn, $etudiant);
//}



function getDetailAvertissementByStudent($conn, $nomPrenEtd, $nomModule)
{
    $sql = "
        SELECT 
            nom_pren_Etd,
            niveau,
            nom_module,
            dateAbs,
            avertissement
        FROM absences
        WHERE nom_pren_Etd = ? 
        AND nom_module = ?
        AND avertissement IS NOT NULL
        ORDER BY dateAbs DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$nomPrenEtd, $nomModule]);

    echo "<table class='table table-bordered table-hover'>";

    echo "
        <tr>
            <th>Module</th>
            <th>Date</th>
            <th>Avertissement</th>
        </tr>
    ";

    $count = 0;

    while($row = $stmt->fetch(PDO::FETCH_ASSOC))
    {
        $count++;

        // 🎨 couleur selon avertissement
        $av = strtolower($row['avertissement']);

        $color = "secondary";

        if (str_contains($av, 'exclu')) {
            $color = "danger";
        }
        elseif (str_contains($av, '2')) {
            $color = "warning";
        }
        elseif (str_contains($av, '1')) {
            $color = "info";
        }
        else {
            $color = "success";
        }

        echo "
        <tr>
            <td>{$row['nom_module']}</td>
            <td>{$row['dateAbs']}</td>
            <td>
                <span class='badge bg-$color'>
                    {$row['avertissement']}
                </span>
            </td>
        </tr>
        ";
    }

    // if($row['avertissement'] != "")
    // {
    //     echo "
    //     <tr>
    //         <td colspan='4' class='text-center'>
    //             Aucun avertissement trouvé
    //         </td>
    //     </tr>
    //     ";
    // }

    echo "</table>";
}

// Exemple de valeurs (remplace par tes vrais noms)
// $nom = "cherradi salma";
// $module = "Architecture des ordinateurs";

// getDetailAvertissementByStudent($conn, $nom, $module);



?>
