<?php 
    function edad($num){ //1

        if($num<18 && $num > 0){
            echo "eres menor de edad";
        }elseif($num >=18 && $num <=65){
            echo "eres mayor de edad";
        }elseif($num >=66 && $num <=80){
            echo "eres un jubilado";
        }elseif($num >= 80){
            echo "eres un anciano";
        }else{
            echo "EDAD NO VALIDA";
        }

    }

    function tranformarNota($nota){ // 2

        switch (true) {
            case ($nota<5):
                var_dump(strval($nota));
                $nota = "suspenso"; 
                break;

             case ($nota=5 || $nota=6):
                var_dump(strval($nota));
                $nota = "aprobado"; 
                break;

            case ($nota=7 || $nota=8):
                var_dump(strval($nota));
                $nota = "notable"; 
                break;
                
            case ($nota=9 || $nota=10):
                var_dump(strval($nota));
                $nota = "genio"; 
                break;
        }

        return $nota;

    }

    function calculadora($num1, $num2, $calc){ //3

        $rest = match($calc){ 

	        "suma" => ($num1 + $num2), 

	        "resta" => ($num1 + $num2),

            "division" => ($num2 == 0) ? 0 : ($num1 / $num2),

            "multiplicacion" =>  ($num1*$num2),

            default =>  "error"

        }; 

        return $rest;

    }



    function calcularSuscripcion(string $plan, bool $estudiante , bool $anual) :string { // 5

    $precio = match($anual){ 

	        "basico" => 10, 

	        "pro" => 30,

            "enterprise" => 75,

            default =>  "error"

        };

        if ($estudiante) $precio*=0.85;
        
        if ($anual ) $precio *=0.8;
        
        return "El plan es:  $plan  y el precio es: $precio" ; 

    }

  function validarFecha(int $dia, int $mes, int $ano): string {
    // 1. Checkdate espera (mes, dia, año)
    if (!checkdate($mes, $dia, $ano)) {
        return "fecha invalida<br>";
    }

    $fechaStr = "$ano-$mes-$dia"; // Guardamos la fecha en texto para mostrarla bonita
    $fechaIngresada = strtotime($fechaStr);
    $hoy = strtotime(date("Y-m-d"));

    // 2. Comparamos los timestamps
    if ($fechaIngresada < $hoy) {
        return "La fecha introducida ($fechaStr) es **anterior** a la fecha actual.";
    } elseif ($fechaIngresada > $hoy) {
        return "La fecha introducida ($fechaStr) es **posterior** a la fecha actual.";
    } else {
        return "La fecha introducida es **la fecha actual**.";
    }
}
// Ejemplo de prueba:
echo validarFecha(25, 9, 2026);

function diferencia(int $num){
    $num = rand(10,20);

    for ($i=0; $i <=10; $i++) { 
        $num -= $i;
    }
}
