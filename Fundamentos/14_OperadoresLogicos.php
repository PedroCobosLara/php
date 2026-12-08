<?php
    //Operadores lógicos
    $num1=10;
    $num2=14;
    $salto="<br>";
    echo "Es $num1 mayor que $num2?".($num2>$num1).$salto; // Si es falso no muestra FALSE por pantalla, pero si es verdadero muestra 1

    echo "---------------------------------------------------------";
    echo $salto;
    $num3=7;
    $num4=19;
    echo "Es num3 igual a num4 Y es num1 menor que num2?  ".(($num3==$num4)&&($num1<$num2)). $salto;
    echo "Es num3 igual a num4 O es num1 menor que num2?  ".(($num3==$num4)||($num1<$num2)). $salto;
    echo !($num2==$num3);
    echo $num2!=$num3;


