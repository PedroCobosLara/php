<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Ejercicios</h1>
    <ol>
        <li>
            Crea una funcion, que muestre tu
            nombre, tu apellido y tu edad, recogiendo todo por parametro
            y devolviendo un string
        </li>
        <br>
        <?php
        function datos($nom, $apellido, $edad)
        {
            return ("Nombre: $nom<br> Apellido: $apellido<br> Edad: $edad<br>");
        }
        echo datos("Pedro", "Cobos", 19);
        ?>
        <br>
        <li>
            Declara variables numericas e imprimir suma, resta, multi, div y res
        </li>
        <br>
        <?php
        $num1 = (rand(1, 10));
        $num2 = (rand(1, 10));

        function operaciones($num1, $num2)
        {
            $suma = ($num1 + $num2);
            $resta = ($num1 - $num2);
            $mu = ($num1 * $num2);
            $div = ($num1 / $num2);
            $res = ($num1 % $num2);
            return ("Operaciones entre $num1 y $num2
                <br>RESULTADOS:<br> 
                 Suma: $suma<br> 
                 Resta: $resta<br> 
                 Multiplicación: $mu<br>  
                División: $div<br> 
                 Resto: $res<br>");
        }

        echo operaciones($num1, $num2);

        ?>
        <br>
        <li>
            
            Declara dos numeros randoms y di si es mayor menor o igual
        </li>
        <br>
        <?php
        $num1 = (rand(1, 10));
        $num2 = (rand(1, 10));

        function comparador($num1, $num2)
        {
            if ($num1 > $num2) echo "El numero $num1 es mayor que $num2<br>";

            elseif ($num1 < $num2)echo "El numero $num1 es menor que $num2<br>";

            else echo "El numero $num1 es igual que $num2<br>";
        }

        comparador($num1, $num2);

        ?>
        <br>
        <li>
            Haz uso de los operadores "^" y "**" para dos variables numericas
            dada la solucion deduce par que sirve cada operador
        </li>
        <br>
        <?php
        $num1 = (rand(1, 10));
        $num2 = (rand(1, 10));

        

        ?>

    </ol>
</body>

</html>