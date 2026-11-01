<!DOCTYPE html>
<html>

<head>
    <title> Exercice 1 </title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <?php
    $produits = [
        "Ordinateur" => 700,
        "Téléphone" => 300,
        "Tablette" => 250,
        "Imprimante" => 120
    ];
    ?>
    <table>
        <tr>
            <th> Produit </th>
            <th> Prix(en €) </th>
        </tr>
        <?php foreach ($produits as $key => $value): ?>
            <tr>
                <td> <?= $key ?> </td>
                <td> <?= $value ?> </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>