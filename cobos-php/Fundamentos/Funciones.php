<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Funciones en PHP</h1>
    <?php
    $salto = "<br>";
        //Funciones sin parametros ni return
        function saludar(){
            echo "Hola Mundo<br>";
        }
        saludar ();

        //Funciones con parametro y sin return

        
         function numeros($numero){
            echo "Numero es : $numero<br>";
        }
        numeros (rand(1,100));

        // Funciones sin parámetros y con return

        function saludame (){
            return "hola gente <br>";
        }
        echo saludame ();

        //Funciones con parametros y return

        function sumar ($a,$b){
            return ($a+$b);
        }

        $x = (rand(1,100));
        $y = (rand(1,100));

        function suma ($x,$y){
            return ("La suma de $x y de $y es: ".sumar($x,$y));
        }

        echo suma($x,$y);

        //PARAMETROS POR DEFECTO
        function darBienvemida($nombre="Jason"){
            echo "Bienvenido/a, $nombre !!! <br";
        }
        darBienvemida();
        darBienvemida("Lucia");
    ?>

</body>
</html>