<!DOCTYPE html>
<html>
    <head>
        <title> Exercice 1 </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <body>
    <?php
    $salaires = [
        "M. A" => "1000$",
        "M. B" => "1200$",
        "M. C" => "1400$"
    ];
    ?>
    <?php
    echo "<table border='1'>";
    foreach ($salaires as $nom => $salaire) {
        echo "<tr>";
        echo "<td>Le salaire de $nom est :</td>";
        echo "<td>$salaire</td>";
        echo "</tr>";
    }
    echo "</table>";
?>
    </body>
</html>