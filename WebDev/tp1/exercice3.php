<!DOCTYPE html>
<html>
    <head>
        <title> Exercice 3 </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <body>
    <h2> Version avec apostrophes : </h2>
    <ul>
        <?php
        for($i=1; $i <=20; $i++) {
            $carre = $i**2;
            echo '<li>'.$i.'² = '.$carre.'</li>';
        }
        ?>
    </ul>
    <h2> Version avec guillemets : </h2>
    <ul>
        <?php
        for($i=1;$i <= 20; $i++) {
            $carre = $i**2;
            echo "<li> {$i}² = $carre </li>";
        }
        ?>
    </ul>
    </body>
</html>