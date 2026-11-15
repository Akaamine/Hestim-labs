<?php
    $search = $_GET["search"];

    $stm = $pdo->query("SELECT ID_PRODUIT, NOM, PRIX, QUANTITE_STOCK, DESCRIPTION FROM PRODUITS WHERE NOM LIKE '*?*' ");
    $stm->bindParam(1,$search);
    $stm->execute();
    $row = $stm->fetchAll();

?>