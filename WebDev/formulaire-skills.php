<?php
    if (isset($_POST["competences"])) {
        foreach($_POST["competences"] as $competences) {
            echo "$competences<br>";
        }
    }
?>