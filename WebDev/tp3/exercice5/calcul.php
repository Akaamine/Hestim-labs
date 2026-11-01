<?php
    if (isset($_GET["n1"]) && isset($_GET["n2"])) {
        $n1 = $_GET["n1"];
        $n2 = $_GET["n2"];

        if ($n1 === "" || $n2 === "") {
            echo"Les deux champs sont obligatoires";
        } else {
            $somme = $n1+$n2; 
            $diff = $n1-$n2;
            $prod = $n1*$n2;
    
            echo "Somme : $somme<br>";
            echo "Différence : $diff<br>";
            echo "Produit : $prod<br>";

            if ($n2 != 0) {
                $div = $n1/$n2;
                echo "Division : $div<br>";   
            }
        }
    }
?>