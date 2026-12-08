<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    // un array bidimensional es aquel en el que cada elemento del array principal contiene otro array
    $videojuegos = [
        ["Silksong", "Metroidvania", 30],
        ["Elden Ring", "Souls", 70],
        ["Fifa 27", "Deporte", 120]
    ];

    echo $videojuegos[0][0]; //Para sacar el nombre del primer juego

    //$juegoNuevo = ["Cyberpunk", "RPG", 60];

    //$videojuegos[] = $juegoNuevo;

    $videojuegos[] = ["Cyberpunk", "RPG", 60];
    ?>

    <table>
        <?php
        foreach ($videojuegos as $fila) {
            echo "<tr>";
            foreach ($fila as $elemento) {
                echo "<td>$elemento</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>

    <?php

    //funcion list() -> la usaremos si conocemos la estructura del array y es un array indexado, sino, no podemos usarlo

    foreach ($videojuegos as $juego) {
        list($nombreJuego, $categoriaJuego, $precio) = $juego;
        echo "<p> $nombreJuego: $categoriaJuego y cuesta $precio</p>";
    }

    //sacar todas las categorias de todos los juegos
    $arrayCategorias = [];

    foreach ($videojuegos as $fila) {
        echo "<tr>";
        foreach ($fila as $elemento) {
            echo "<td>$elemento</td>";
        }
        echo "</tr>";
    }
    $precios = array_column($videojuegos, 3);
    $categorias = array_column($videojuegos, 1); //Te guarda el contenido de la comuna 1
    // array_multisort($categorias, SORT_ASC, $videojuegos);
    // Cambia el orden de la columna que seleciones, ASC (ascendente) DES (descendiente) y Array que modifica
    array_multisort($categorias, SORT_ASC, $precios, SORT_DESC, $videojuegos); //ordena por categoria asc Y SI SON IGUALES pon antes la categoria mas barata


    $personas = [
        "Ana" => ["dni" => "11111111X", "edad" => 50],
        "Paco" => ["dni" => "12222222X", "edad" => 67],
        "Pepe" => ["dni" => "13333333X", "edad" => 50]
    ];

    ?>
    <h3>Ejercicio matriz excel</h3>
    <p>Crear una matriz que contenga 4 filas y 6 columnas. Cada elemento de la matriz será una nota numérica del 1 al 10.Generar aleatoriamente todas las notas de la matriz.Mostrar el valro máximo y su posición en formato legible "Máximo 9: (fila 3, columna 2)"Crear una última fila y una última columna donde aparezca la suma del resto de elementos de esa misma fila o columna.Contar cuántos pares hay</p>

    <?php
    function matriz()
    {

        $matriz = [];

        $max = 0;
        $f = 0;
        $c = 0;

        // 1. Generar la matriz con notas aleatorias del 1 al 10
        for ($i = 0; $i < 4; $i++) {
            $matriz[$i] = [];
            for ($j = 0; $j < 6; $j++) {
                $matriz[$i][$j] = rand(1, 10);
                //Valor maximo y poscion
                $max = $matriz[$i][$j];
                $f = $i;
                $c = $j;
            }
        }

        $traspuesta = [];
        for ($i = 0; $i < count($matriz); $i++) {
            for ($j = 0; $j < count($matriz[$i]); $j++) {
                $traspuesta[$j][$i] = $matriz[$i][$j];
            }
        }

         echo "Matriz original:<br>";
    for ($i = 0; $i < count($matriz); $i++) {
        for ($j = 0; $j < count($matriz[$i]); $j++) {
            echo $matriz[$i][$j] . " ";
        }
        echo "<br>";
    }

    echo "<br>Máximo: $max en la posición [$f][$c]<br>";

    // 4. Mostrar la traspuesta
    echo "<br>Matriz traspuesta:<br>";
    for ($i = 0; $i < count($traspuesta); $i++) {
        for ($j = 0; $j < count($traspuesta[$i]); $j++) {
            echo $traspuesta[$i][$j] . " ";
        }
        echo "<br>";
    }

    // 5. Simetrica
    $boolean = true;
    for ($i=0; $i < count($matriz); $i++) { 
        for ($j= $i + 1 ; $j < count($matriz[$i]); $j++) { 

            if ($matriz[$j][$i]!=$matriz[$i][$j]  ) {
                $boolean=false;
            } 
            
        }
    }

    }

    matriz();






    ?>
</body>

</html>