<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

require __DIR__ . "/../sesion/conexion.php";

$consulta = "SELECT * FROM videojuegos ORDER BY titulo ASC";

// query() lanza una consulta y devuelve un objeto con el resultado
$res = $_conexion->query($consulta);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de videojuegos</title>
    <link rel="stylesheet" href="../../../css/explicaciones.css">
</head>
<body>

    <h1>Catálogo de videojuegos</h1>

    <table>
        <thead>
            <tr>
                <th>Título</th>
                <th>Desarrolladora</th>
                <th>Género</th>
                <th>Año</th>
                <th>Precio</th>
                <th>Nota</th>
                <th>PEGI</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // fetch_assoc() devuelve la siguiente fila como array asociativo,
            // y null cuando no quedan filas, así que el while termina solo
            while ($fila = $res->fetch_assoc()) {
                ?>
                <tr>
                    <td><?= htmlspecialchars($fila["titulo"]) ?></td>
                    <td><?= htmlspecialchars($fila["nombre_desarrolladora"]) ?></td>
                    <td><?= htmlspecialchars($fila["genero"] ?? "") ?></td>
                    <td><?= $fila["anno_lanzamiento"] ?></td>
                    <td><?= $fila["precio"] ?> €</td>
                    <td><?= $fila["nota"] ?></td>
                    <td><?= $fila["pegi"] ?></td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</body>
</html>