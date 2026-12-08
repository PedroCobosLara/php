<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h3>Ejercicio 1</h3>
    
    <p>Crea dos formularios de tipo texto, en el primero introduce numeros separados por comas, en el segundo indica el orden (asc o des) y añade un boton. Despues debes de pasar los numeros a array, ordenarlo segun se indique y eniar el array ordenado separado entre comas</p>

    <?php
        // explode() de string a array
        // implode() de array a string -> tiene dos parametros, el separador y el array
    ?>
    <form action="" method="post">
        <label>Introduce numeros separados por comas: </label>
        <input type="text" name="numeros">
        <label>Orden: </label>
        <input type="text" name="orden">
        <input type="submit" value="ENVIAR">
    </form>

    <h3>Ejercicio 2</h3>
    
    <p>Crea un formulario en el que se introduzcan las notas separadas por comas, y debes de calcular la media, la nota mayor y la mediana</p>

    <form action="" method="get">
        <label>Introduce numeros separados por comas: </label>
        <input type="text" name="notas">
        <input type="submit" value="ENVIAR">
    </form>

    <h3>Ejercicio 3</h3>

    <p>Crea un array frutas, y luego un formulario tipo texto, en el que se va a introducir una fruta, y se va a enviar si esta o no esta</p>

    <form action="" method="get">
        <label>Introduce fruta</label>
        <input type="text" name="frutas">
        <input type="submit" value="ENVIAR">
    </form>

</body>
</html>