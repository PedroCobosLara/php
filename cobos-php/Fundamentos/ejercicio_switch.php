<?php

$num1 = rand(0, 10);
$num2 = rand(0, 10);

switch (true) {
    case (($num1 >= $num2) || ($num2 <= 2)):

        echo "Caso 1";
        break;
    case (($num1 < $num2) && ($num2 = ((5 * $num1) / 2))):

        echo "Caso 2";
        break;
    default:
        echo "no se cumple nada";
}

$num = rand(1, 1000);

switch (true) {
    case (($num % 2) == 0):

        echo "es par";
        break;

    default:
        echo "es impar";
}
