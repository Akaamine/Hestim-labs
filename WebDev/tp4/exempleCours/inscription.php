<?php
    // print_r($_POST);

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];
    $naissance = $_POST["naissance"];
    $pays = $_POST["pays"];
    $genre = $_POST["genre"];
    $fillieres = $_POST["fillieres"];
    $comment = $_POST["comment"];

    echo "$nom $prenom $email $tel $naissance $pays $genre Fillières: ";
    foreach($fillieres as $f) {
        echo "$f ";
    }
    echo "$comment ";


?>