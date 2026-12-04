<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Conceptos básicos: isset, trim y htmlspecialchars</h2>
    <p>
        Antes de validar un formulario hay que tener claras tres ideas: 1. Como saber si un dato existe o esta vacio / 2. Cómo limpiar los espacios en blanco de los extremos / 3. Como mostrar en la pagina un texto que ha escrito el ususario a traves de un frmulario sin que se interprete com HTML
    </p>
    <form method="get">
        <input type="text" name="nombre">
        <input type="submit" value="ENVIAR">
    </form>
    <?php
        echo"<pre>".$_GET["nombre"]."</pre>";
        echo"<pre>".trim($_GET["nombre"])."</pre>"; // TRIM elimina los espacios en blanco

        echo htmlspecialchars($_GET["nombre"]); // htmlspecialchars te impide meter etiquetas html
    ?>
     <h2>isset y empty: asuente, null y cero</h2>
    <table>
        <tr>
            <th>Valor $x</th>
            <th>isset($x)</th>
            <th>empty($x)</th>
        </tr>
    <?php
        $pruebas =[
            ['null', null, false],
            ['"" (cadena vacía)', '', false],
            ['"0" (cadena con un cero)', '0', true],
            ['0',0,true],
            ['false',false,false],
            ['[] (array vacío)',[],false],
            ['" " (un espacio en blanco)',' ',true],
            ['"0.0"', '0.0', false],
            ['"hola"','hola', false]
        ];
        foreach($pruebas as $pruebita){
            $x = $pruebita[1];
            $clase = $pruebita[2] ? "class='aviso'" : "";
            echo "<tr $clase>";
            echo "<td>".$pruebita[0]."</td>";
            echo "<td>".(isset($x) ? "true" : "false")."</td>";
            echo "<td>".(empty($x) ? "true" : "false")."</td>";
            echo "</tr>";
        }
    ?>
    </table>
</body>
</html>