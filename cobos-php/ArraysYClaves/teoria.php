<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // 1. Array Indexado: empezaomos desde 0
    $frutas = ["manzana", "piña", "melocoton", "uva"];

    echo $frutas[0];
    
    echo "<br>";

    var_dump($frutas);

    echo "<br>";

    echo "<pre>";
    print_r($frutas);
    echo "</pre>";

    echo "<br>";

    echo $frutas[9]; //No sale nada

    // 2. Array Asociativo: Recorremos el array a traves de clasves
    
    $personas = ["111" => "Ana", "112" => "Paco"];

    echo $personas[111];

    echo "<br>";

    $personas = ["113" => "Lolito"]; //Añadir valor al array
    echo $personas[113];

    echo "<br>";

    unset($personas["111"]);

    var_dump($personas);
    echo "<pre>";
    print_r($personas);
    echo "</pre>";

    ?>
</body>
</html>