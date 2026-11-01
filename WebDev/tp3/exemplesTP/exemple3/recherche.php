<?php
    if (isset($_GET["q"])) {
        $mot = $_GET["q"];
        echo "Vous recherchez : $mot";
    }
?>