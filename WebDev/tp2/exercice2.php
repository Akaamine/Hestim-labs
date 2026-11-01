<!DOCTYPE html>

<html>

<head>
    <title> Exercice 2 </title>
    <meta charset="UTF-8">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <?php
    $produits = [
        [
            "nom" => "Ordinateur",
            "prix" => 700,
            "quantité" => 10
        ],
        [
            "nom" => "Téléphone",
            "prix" => 300,
            "quantité" => 25
        ],
        [
            "nom" => "Tablette",
            "prix" => 250,
            "quantité" => 15
        ],
        [
            "nom" => "Imprimante",
            "prix" => 120,
            "quantité" => 8
        ]
    ];
    ?>

    <table>
        <tr>
            <th> Produit </th>
            <th> Prix(en €) </th>
            <th> Quantité </th>
        </tr>
        <?php foreach ($produits as $produit) : ?>
            <tr>
                <td> <?=$produit["nom"]?> </td>
                <td> <?=$produit["prix"]?> </td>
                <td> <?=$produit["quantité"]?> </td>
            </tr>
        <?php endforeach ?>
    </table>
</body>



</html>