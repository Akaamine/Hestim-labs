<?php
    if (isset($_POST["nom"],$_POST["prenom"],$_POST["email"],$_POST["age"],$_POST["specialite"],$_POST["niveau"],$_POST["competences"],$_POST["motivation"])) {
        if (!empty($_POST["nom"]) && !empty($_POST["prenom"]) && !empty($_POST["email"])) {
            $nom = htmlspecialchars($_POST["nom"]);
            $prenom = htmlspecialchars($_POST["prenom"]);
            $email = htmlspecialchars($_POST["email"]);
            $age = htmlspecialchars($_POST["age"]);
            $specialite = htmlspecialchars($_POST["specialite"]);
            $niveau = htmlspecialchars($_POST["niveau"]);
            $motivation = htmlspecialchars($_POST["motivation"]);

            echo "Nom: $nom<br>";
            echo "Prénom: $prenom<br>";
            echo "Email: $email<br>";
            echo "Âge: $age<br>";
            echo "Spécialité: $specialite<br>";
            echo "Niveau: $niveau<br>";
            echo "Compétences: ";
            foreach($_POST["competences"] as $competences) {
                echo "$competences ";
            }
            echo "<br>Motivation: <br>$motivation";
        }  else {
            echo "Veuillez bien remplir les champs obligatoires(nom/prénom/email)";
        }
    }
?>