<?php
    if(empty($_POST["nom"]) || empty($_POST["prenom"]) || empty($_POST["email"])) {
        echo "Tous les champs sont obligatoires";
    } else {

        $nom = htmlspecialchars($_POST["nom"]);
        $prenom = htmlspecialchars($_POST["prenom"]);
        $email = htmlspecialchars($_POST["email"]);

        echo "Inscription effectuée avec succès<br>";
        echo "Nom: $nom<br>";
        echo "Prénom: $prenom<br>";
        echo "Email: $email<br>";
    }
?>