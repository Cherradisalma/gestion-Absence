<?php
        $nomComplet = "Mohamed CHERRADI";
        $parts = explode(" ", $nomComplet);
        $prenom = $parts[0] . " " . substr($parts[1], 0, 2);

        echo "".$prenom."";
