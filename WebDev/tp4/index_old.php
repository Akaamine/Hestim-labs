<?php
    $nom = "DELL";
    $prix = 12000;
    $qte_stock = 8;
    $description = "Petite description 2";

    $pdo = new PDO("mysql:host=localhost;dbname=DB_CATALOGUE","root","");
    /* Insertion:
    $stm = $pdo->prepare("INSERT INTO PRODUITS(NOM,PRIX,QUANTITE_STOCK,DESCRIPTION)
    VALUES(?,?,?,?)");
    
    $stm->execute([$nom,$prix,$qte_stock,$description]);
    */

    /* Alternatively:
    $stm->bindParam(1,$nom);
    ...
    $stm->execute();
    */

    $stm = $pdo->prepare("DELETE FROM PRODUITS WHERE ID_PRODUIT=?");
    $id = 2;
    $stm->execute([$id]);

    echo "Produit ajouté";

?>