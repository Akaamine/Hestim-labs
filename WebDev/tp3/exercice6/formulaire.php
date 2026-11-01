<?php
    $nom = htmlspecialchars($_POST["nom"]);
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email = htmlspecialchars($_POST["email"]);
    $age = htmlspecialchars($_POST["age"]);
    $specialite = htmlspecialchars($_POST["specialite"]);
    $niveau = htmlspecialchars($_POST["niveau"]);

    echo "Nom: $nom<br>";
    echo "Prénom: $prenom<br>";
    echo "Email: $email<br>";
    echo "Âge: $age<br>";
    echo "Spécialité: $specialite<br>";
    echo "Niveau: $niveau<br>";
?>