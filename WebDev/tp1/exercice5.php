<!DOCTYPE html>
<html>
    <head>
        <title> Exercice 5 </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <body>
    <h2> Boucle for : </h2>
    <?php
    echo "<table border='1'>";
    for($i=1;$i<=6;$i++) {
        echo "<tr>";
        for($j=1;$j<=5;$j++) {
            $produit = $i*$j;
            echo "<td> $i * $j = $produit </td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    ?>
    
    <h2> Boucle foreach : </h2>
    <?php
    $lignes = range(1,6);
    $colonnes = range(1,5);
    echo "<table border='1'>";
    foreach($lignes as $i) {
        echo "<tr>";
        foreach($colonnes as $j) {
            $produit = $i*$j;
            echo "<td> $i * $j = $produit </td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    ?>
    </body>
</html>