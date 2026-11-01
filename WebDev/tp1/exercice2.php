<!DOCTYPE html>
<html>
    <head>
        <title> Exercice 2 </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <body>
    <?php
    echo 'Hello PHP, nous sommes le '.date("d-m-Y").'<br>';
    if (date("H") < 12) {
        echo "Bon Matin";
    } else {
        echo "Bonne après-midi";
    }
?>
    </body>
</html>