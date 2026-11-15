<?php
    $pdo = new PDO("mysql:host=localhost;dbname=DB_CATALOGUE","root","");
    if(isset($_GET["id"]) && !empty($_GET["id"])) {
        $id = $_GET["id"];
    }

    $pre_stm = $pdo->prepare("SELECT NOM, PRIX, QUANTITE_STOCK, DESCRIPTION FROM PRODUITS WHERE ID_PRODUIT = ?");
    $pre_stm->execute([$id]);
    $row = $pre_stm->fetch();
    
    if(isset($_POST, $_POST["nom"], $_POST["prix"], $_POST["quantite"], $_POST["description"])) {
        $stm = $pdo->prepare("UPDATE PRODUITS SET NOM=?,PRIX=?,QUANTITE_STOCK=?,DESCRIPTION=? WHERE ID_PRODUIT=?");
        $stm->bindParam(1,$_POST["nom"]);
        $stm->bindParam(2,$_POST["prix"]);
        $stm->bindParam(3,$_POST["quantite"]);
        $stm->bindParam(4,$_POST["description"]);
        $stm->bindParam(5,$id);
        $stm->execute();

        header("location:index.php");
    }
?>


<form method="post">
    <label for="nom">Nom :</label>
    <input type="text" name="nom" id="nom" value="<?=$row["NOM"]?>"><br>

    <label for="prix">Prix :</label>
    <input type="number" name="prix" id="prix" value="<?=$row["PRIX"]?>"><br>

    <label for="quantite">Quantité :</label>
    <input type="number" name="quantite" id="quantite" value="<?=$row["QUANTITE_STOCK"]?>"><br>

    <label for="descrption">Description :</label><br>
    <textarea cols= rows=4 name="description" id="description"><?=$row["DESCRIPTION"]?></textarea><br>

    <input type="submit" value="Enregistrer">
    <input type="reset" value="Annuler">
</form>