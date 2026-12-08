<?php
    $salto = "<br>";
    //Constantes

    //Definición de pi
    define("numPI", 3.1416);

    // echo $numPI; el dolar solo se usa para llamar variables NO CONSTANTES

    echo numPI;

    // TIPO DE DATOS

    $var1 = 1; 

    echo "Esto es un interger -->" .$var1.$salto;

    $var2 = 1.1;

    echo "Esto es un float -->" .$var2.$salto;

    $var3 = true;

    echo "Esto es un boolean -->" .$var3.$salto;

    $var4 = "Me encanta el GTA6";

    echo "Esto es un string -->" .$var4.$salto;

    $var5 = NULL;

    echo "Esto es una variable vacia -->" .$var5.$salto;

    //ESTA FUNCION MUESTRA EL DATO, EL VALOR Y MUESTRA POR PANTALLA
    var_dump($var1);
    echo $salto;
    var_dump($var2);
    echo $salto;
    var_dump($var3);
    echo $salto;
    var_dump($var4);
    echo $salto;
    var_dump($var4);

    echo $salto;
    echo $salto;
    echo "--------------------------------------------------------";

    echo $salto;
    echo $salto;


    // CONVERSION DE TIPOS DE DATOS

    echo "CONVERSION DE TIPOS DE DATOS";
    echo $salto;
    echo $salto;

    // de X a string --> strval
    echo "de X a string --> strval" .$salto;
    $numero = 12.1;
    var_dump($numero);
    echo $salto;
    var_dump(strval($numero)); 
    echo $salto;
    echo "--------------------------------------------------------";
    echo $salto;

    // de X a int --> intval()
    echo "de X a int --> intval()" .$salto;
    $texto = "111";
    $decimal = 12.9;
    var_dump($texto);
    echo $salto;
    var_dump(intval($texto));
    echo $salto;

    var_dump($decimal);
    echo $salto;
    var_dump(intval($decimal));
    echo $salto;
    echo "--------------------------------------------------------";
    echo $salto;

    // de X a float --> floatval()
    echo "de X a float --> floatval()" .$salto;
    $text = "67";
    $int = 69;
    $decim = 1.9;
    var_dump($text);
    echo $salto;
    var_dump(floatval($text));
    echo $salto;

    var_dump($decim);
    echo $salto;
    var_dump(floatval($decim));
    echo $salto;

    var_dump($int);
    echo $salto;
    var_dump(floatval($int));
    echo $salto;

