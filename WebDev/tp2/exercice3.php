<!DOCTYPE html>

<html>

<head>
    <title> Exercice 3 </title>
    <meta charset="UTF-8">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <?php
    $produits = [
        "Ordinateur" => ["prix" => 700, "quantité" => 2],
        "Téléphone" => ["prix" => 300, "quantité" => 5],
        "Tablette" => ["prix" => 250, "quantité" => 3]
    ];
    ?>

    <table>
        <tr>
            <th> Produit </th>
            <th> Prix(en €) </th>
            <th> Quantité </th>
            <th> Total(en €) </th>
        </tr>
        <?php foreach ($produits as $key => $value) : ?>
            <tr>
                <td> <?= $key ?> </td>
                <td> <?= $value["prix"] ?> </td>
                <td> <?= $value["quantité"] ?> </td>
                <td> <?= ($value["prix"]*$value["quantité"]) ?> </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>