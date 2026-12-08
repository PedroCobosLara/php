<?php
    $salto = "<br>";
    $num1 = 1;
    $num2 = 10;

    $num3 = $num2++; //GUARDA Y REALIZA
     //primero a NUM3 le da el valor d NUM2 y despues a Num2 le suma 1. SALE 10 y NUM2 valdria 11
    echo $num3.$salto;

     $num4 = ++$num2;// REALIZA Y GUARDA
     //SALE 12 YA QUE SUMA 1 + 11 DEL ANTERIOR
    echo $num4.$salto;

    //DECREMENTO
    $num1 = 10;
    $num5 = --$num1;
    echo $num5.$salto;

    //EJEMPLOS SUMA, RESTA, MULTIPLICACION, DIVISION Y RESTO
