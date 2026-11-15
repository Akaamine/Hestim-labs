<?php
    $pdo = new PDO("mysql:host=localhost;dbname=DB_CATALOGUE","root","");

    $stm = $pdo->prepare("INSERT INTO PRODUITS(NOM,PRIX,QUANTITE_STOCK,DESCRIPTION)
    VALUES(?,?,?,?)");
    
    $stm->bindParam(1, $_POST["nom"]);
    $stm->bindParam(2, $_POST["prix"]);
    $stm->bindParam(3, $_POST["quantite"]);
    $stm->bindParam(4, $_POST["description"]);
    $stm->execute();
    header("location:index.php");
?>