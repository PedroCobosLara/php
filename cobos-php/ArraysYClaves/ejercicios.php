<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $notas = [
        "Juan Antonio" => 5,
        "María"        => 7,
        "Carlos"       => 6,
        "Lucía"        => 8,
        "Pedro"        => 4,
        "Ana"          => 9
    ];


    foreach ($notas as $nombre => $nota) {
        if ($nombre != "Juan Antonio") {
            $notas[$nombre] = $nota + 1;
        }
    }


    foreach ($notas as $nombre => $nota) {
        echo "$nombre: $nota <br>";
    }

    // Operacion de Arrays
    $notas["Pedro"] = 7;
    print_r($notas);

    ?>

    <h3>Ejercicio 1</h3>

    <p>La biblioteca del inti tiene estos libros: "El Quijote", "1984", "Dune", "El perfume"</p>
    <ol>
        <li>Crear la funcion "unirConComas($array)" , que devuelva un texto con todos los valores separados por ", " sin la coma final.</li>
        <li>Añade "Momo", "Drácula" y "La Celestina" al final de la biblioteca</li>
        <li>Se piden prestados los libros "Dune" y "Hamlet". Para cada petición, hay que buscar la posicion del libro. Si el libro está en la biblioteca lo vamos a eliminar del array y lo sacaremos por pantalla el mensaje "Prestadi: Dune". Si no tenemos el libro sacamos en el navegador "No disponible".En el caso de cargarnos un libro, tenemos que restaurar el array para que no haya posciones que existan</li>
        <li>Mostrar una lista numerada con todos los libros, el total de libros que hay y, en una lista no ordenada todos los libros de la biblioteca</li>
    </ol>

    <?php
    $biblioteca = ["El Quijote", "1984", "Dune", "El perfume"];


    function unirConComas($biblioteca)
    {
        $res = " ";
        for ($i = 0; $i < count($biblioteca); $i++) {
            if ($i != (count($biblioteca) - 1)) {
                $res .= $biblioteca[$i] . ", ";
            } else {
                $res .= $biblioteca[$i];
            }
        }
        return ("Contenido del array: " . $res);
    }

    echo unirConComas($biblioteca);
    $biblioteca[] = "Momo";
    $biblioteca[] = "Drácula";
    $biblioteca[] = "La Celestina";

    echo ("<p>Biblioteca: " . unirConComas($biblioteca) . "</p>");

    ?>

    <h3>Ejercicio 2</h3>
    <p>Una tienda de informatica que guarda su stock en un array asociatico producto -> Unidades: teclado 12, raton 0, monitor 5, webcan 3, altavoz 0.</p>
    <ul>
        <li>Crear un array asociativo con el stock original</li>
        <li>Crear una funcion llmafa estadoStock(unidades), que devuelva "Agotado" (0), "Pocas unidades" (1 a 3) y "Disponible" (más de 3)</li>
        <li>Llega un pedido de reposicion: 10 ratones, 2 webcans, 7 micrófono. Suma las cantidades a los productos existentes. Crea una funcion llamada Si el prodcutocto no existia, añadirlo al array stock de la tienda e indícalo con un echo.</li>
        <li>Se registran ventas: teclado 4, altavoces 1, monitor 5. Vamos a quitar de stock esas ventas solo si hay unidades</li>
        <li>Muestra una tabla producto, unidades y estado. Después muestra el total de unidades, el producto con mas unidades y una lista de productos agotados </li>
    </ul>
    <?php
    $stock = ["teclado" => 12, "raton" => 0, "monitor" => 5, "webcan" => 3, "altavoz" => 0];

    function estadoStock($unidades)
    {
        return match ($unidades) {
            0 => "Agotado",
            1, 2, 3 => "Pocas unidades",
            default => "Disponible"
        };
    }

    $restock = ["raton" => 10, "webcan" => 2, "microfono" => 7];

    function sumarStock($restock, $stock)
    {

        foreach ($restock as $nombre => $cantidad) {
            if (isset($stock[$nombre])) {
                $stock[$nombre] += $cantidad;
            } else {
                $stock[$nombre] = $cantidad;
            }
        }
    }

    $venta = ["teclado" => 4, "altavoz" => 1, "monitor" => 5];

    function vender($venta, $stock)
    {

        foreach ($venta as $nombre => $cantidad) {
            if (isset($stock[$nombre]) && $stock[$nombre] >= $cantidad) {

                $stock[$cantidad] -= $cantidad;
            } else {
                echo ("NO EXISTE EL PRODUCTO");
            }
        }
    }

   function mostrar($stock) {
    $agotados = [];
?>
    <table border="1">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($stock as $nombre => $cantidad) { ?>
            <tr>
                <td><?= $nombre ?></td>
                <td><?= $cantidad ?></td>
                <td><?= estadoStock($cantidad) ?></td>
            </tr>
            <?php
            if ($cantidad == 0) {
                $agotados[] = $nombre;
            }
        } ?>
        </tbody>
    </table>

    <h3>SIN STOCK</h3>
    <ul>
        <?php foreach ($agotados as $producto) { ?>
            <li><?= $producto ?></li>
        <?php } ?>
    </ul>
<?php
}
?>





</body>

</html>