<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style.css">
    <title>Produits</title>
</head>
<body>
    <h3>Liste des produits</h3>
    <a href="product_form.html">Nouveau produit</a><br>
    <form method="get">
        <input type="search" placeholder="Rechercher" id="search" name="search"></label>
        <button>Rechercher</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantite</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $pdo = new PDO("mysql:host=localhost;dbname=DB_CATALOGUE","root","");
            /*
            $rows = $pdo->query("SELECT * FROM PRODUITS;");
            */

            $search = '';
            if(isset($_GET["search"]) && !empty($_GET["search"])) {
                $search = $_GET["search"];
            }
            $rows = $pdo->query("SELECT * FROM PRODUITS WHERE NOM LIKE '%{$search}%' OR PRIX LIKE '%{$search}%' OR DESCRIPTION LIKE '%{$search}%';");
            
            foreach($rows as $row):
            ?>
            <tr>
                <td><?=$row["ID_PRODUIT"]?></td>
                <td><?=$row["NOM"]?></td>
                <td><?=$row["PRIX"]?></td>
                <td><?=$row["QUANTITE_STOCK"]?></td>
                <td><?=$row["DESCRIPTION"]?></td>
                <td><a href="product_delete.php?id=<?=$row["ID_PRODUIT"]?>">Supprimer</a>
                <a href="product_update.php?id=<?=$row["ID_PRODUIT"]?>">Modifier</a>
                </td>
                
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>