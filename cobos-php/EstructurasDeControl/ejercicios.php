<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h3>Ejercicio 1</h3>
    <p>Con while recorrer del 150 al 0. Mostrar los pares y no multiplos de 6. Calcular cantidad, su suma y la media</p>

    <?php
        $num = 150;
        $aux = 0;
        $cont = 0;

        while ($num >= 0) {

              if(($num % 2==0)&&($num % 6 != 0)){
                $cont ++;
                $aux += $num;
                echo $num."<br>";
        
            }
            $num--;
        }

        $media = ($aux/$cont);
        echo "Suma es: $aux  Media es: $media Cantidad es: $cont";
    ?>

    <h3>Ejercicio 2</h3>
    <p>Recorre con un while desde 1 hasta 200. Seleccionar multiplo de 7 que no sean de 3. Mostrar cada num que cumple con la condicion, calcular total de numeros, su primer valor y su ultimo</p>

   <?php
        $i = 1;
        $total = 0;
        $primerValor = 0;
        $ultimoValor = 0;

        while ($i <= 200) {

            if ($i % 7 == 0 && $i % 3 != 0) {
                echo "Número válido: $i<br>";
                $total++;
                if ($primerValor === 0) {
                    $primerValor = $i;
                }
                
                $ultimoValor = $i;
            }
            
            $i++; 
        }

        echo "Total de números encontrados: $total<br>";
        echo "Primer valor: " . $primerValor . "<br>";
        echo "Último valor: " . $ultimoValor . "<br>";
    ?>

    <h3>Ejercicio 6</h3>
    <p>En un unico for del 1 al 100, clasifica cada número como multiplo solo de 3, solo 5, de ambos o ninguno. Muestra los pertenecientes a los tres primeros grupos</p>

    <h3>Ejercicio 7</h3>
    <p>Crear una funcion con un numero random del 1 al 999999.Vamos a calcular la cantidad de cifras que tiene el numero, la suma de las cifras, la cifra mas grande, la cifra mas pequeña y numero de ceros que tiene la cifra</p>
    <?php
    function analizarNumero() {
    $numero = rand(1, 999999);
    $texto = (string)$numero;

    $cantidad = strlen($texto);
    $suma = 0;
    $mayor = 0;
    $menor = 9;
    $ceros = 0;

    for ($i = 0; $i < $cantidad; $i++) {
        $cifra = (int)$texto[$i];

        $suma += $cifra;

        if ($cifra > $mayor) {
            $mayor = $cifra;
        }
        if ($cifra < $menor) {
            $menor = $cifra;
        }
        if ($cifra == 0) {
            $ceros++;
        }
    }

    echo "Número: $numero<br>";
    echo "Cantidad de cifras: $cantidad<br>";
    echo "Suma de las cifras: $suma<br>";
    echo "Cifra más grande: $mayor<br>";
    echo "Cifra más pequeña: $menor<br>";
    echo "Número de ceros: $ceros<br>";
    }

    analizarNumero();
    ?>

    <h3>Ejercicio 9</h3>
    <p>Crear una funcion llamada factorial($n). Rechazando el rango de numeros de 0 a 10. La operación factorial es la multiplicacion sucesiva desde 1 hasta el propio número</p>
    <?php
        function factorial ($num){
            if ($num <0 || $num >10) return "el numero no se puede";
            $res=1;
            for ($i=1; $i <=$num ; $i++) { 
            $res*=$i;
            }
            return $res;
        }

        echo factorial(5);
    ?>

    <h3>Ejercicio 10</h3>
    <p>Crea una función que cree una tabla </p>

    <?php 
        function tablita($n){

        ?>
        <table border="">
            <thead>
                <strong><tr>
                    <th>Numero</th>
                    <th>Cuadrado</th>
                    <th>Cubo</th>
                    <th>Signo</th>
                </tr></strong>
            </thead>
            <tbody>
                <?php
                    for ($i=$n; $i >=-$n ; $i--) {
                        $colo= "transparent";
                        if ($i%2==0)$colo = "lightblue";

                        if($i!=0){
                ?> 
                    <tr style="background-color:<?php echo $colo ?>;">
                        <td> <?php echo $i ?></td>
                        <td><?php echo $i*$i ?></td>
                        <td><?php echo $i*$i*$i?></td>
                        <td><?php 
                                if ($i<0) { echo "negativo";}
                                else { echo "Positivo";}
                        ?></td>
                    </tr>

                    <?php }} ?>
                
            </tbody>
        </table>
        <?php } tablita(7) ?>

        <h3>Examen ej1</h3>

        <?php
            function contarDivisores($num){
                $rest = 0;
                for ($i=1; $i <= $num; $i++) { 
                    if ($num%2==0) {
                        $rest++;
                        
                }
            }
            return $rest;
            }
        ?>

        <h3>Examen ej2</h3>

        <?php
           for ($i=0; $i < 5; $i++) { 
                $n = rand(2,50);
                $aux = contarDivisores($n);
                $s = "";
                $s = match ($aux) {
                    2  => "primo",
                    3  => "pocos",
                    4  => "pocos",
                    default  => "muchos",
                 };

            echo ($n.": ".$aux." tiene ".$s."<br>");

           }
        ?>

</body>
</html>