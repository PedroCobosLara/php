<?php
    $num1 = rand(3,15);
    $aux = $num1%2;
    
    $paridad = match ($aux){
        0 => "par",
        default => "impar"

    };
    
