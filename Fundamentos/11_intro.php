<!DOCTYPE html>
<html lang="en">
<body>

    <h1> parte estatica de la web </h1>
    <?php
        //parte dinamica, no se pone ningun tipo de variable, ya que es devilmente tipado
        $lenguaje = "PHP";
        $lenguaje = "PHP";
        $ciclo = "DAW";
        $salto = "<br>";
        echo "El lenguaje fav es: $lenguaje$salto";

        //parte dinamica con una funcion del servidor
        echo "EL recreo es a las 11:30 y son las: " .$salto;
        $fecha = date("d/m/Y H:i:s");

        //ES INCORRECTO DECLARAR CON NUMEROS, SIEMPREBARRA BAJA O CARACTER PARA EMPEZAR A DECLARAR O NOMBRAR UNA VARIABLE 

    ?>

</body>

</html>
