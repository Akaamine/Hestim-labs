<?php
    $pdo = new PDO("mysql:host=localhost;dbname=DB_CATALOGUE","root","");

    $stm = $pdo->prepare("DELETE FROM PRODUITS WHERE ID_PRODUIT=?");
    $stm->bindParam(1,$_GET["id"]);
    $stm->execute();

    header("location:index.php");
?>