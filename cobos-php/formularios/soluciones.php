<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    ini_set("display_errors",1);
    error_reporting(E_ALL);
    ?>
</head>
<body>
    <?php
    
    echo "<pre>";print_r($_SERVER);echo "</pre>";
    if($_SERVER["REQUEST_METHOD"] == "POST"){ //aqui meto todos los ejercicios de los formularios que usan el post

    //hacer el código del ejercicio 1
    if(isset($_POST["ejercicios"]) && $_POST["ejercicios"] == "ej1"){
    $conjunto1 = explode(",", $_POST["con1"]);
    $conjunto2 = explode(",", $_POST["con2"]);

    //Unión
    $union = [];
    foreach($conjunto1 as $elemento){
        $union[] = $elemento;
    }
    foreach($conjunto2 as $elemento){
        $existe = false;
        foreach($union as $valor){
            if($valor == $elemento){
                $existe = true;
            }
        }
        if(!$existe) $union[] = $elemento;
    }

    echo "<pre>UNION:";print_r($union);echo "</pre>";
    }
    print_r($_POST);
     //controlar que se haga este codigo solo si se pulsa el boton del segundo form
    if(isset($_POST["ejercicios"]) && $_POST["ejercicios"] == "ej2"){
        $numeros = $_POST["numeros"];
        $min = $_POST["min"];
        $max = $_POST["max"];
        $filtro = $_POST["filtro"];   
        echo "hola";
    } 

    }

    // Ej 2

    if(isset($_POST["ejercicios"]) && $_POST["ejercicios"] == "ej2"){

    $numeros = $_POST["numeros"];
    $min = $_POST["min"];
    $max = $_POST["max"];
    $filtro = $_POST["filtro"];

    // 1 Generar array n aleatorios
    $original = [];
    for($i = 0; $i < $numeros; $i++){
        $original[] = rand($min, $max);
    }

    // 2 Recorrer el original y guardar filtro
    $filtrado = [];
    foreach($original as $numero){


        if($filtro == "pares"){
            if($numero % 2 == 0) $filtrado[] = $numero;
        }

        elseif($filtro == "primos"){
            $esPriomo = true;
            if($numero > 1){
                for($i = 2; $i < $numero; $i++){
                    if($numero % $i == 0){
                        $esPriomo = false;
                    }
                }
                if ($esPriomo) {
                    $filtrado[] = $numero;
                }
            }
        }

        else{
            $suma = 0;
            for($i = 1; $i < $numero; $i++){
                if($numero % $i == 0){
                    $suma += $i;
                }
            }
            if($suma == $numero) $filtrado[] = $numero;
        }

       
    }

    // 3 Mostrar los dos arrays
    echo "<pre>ORIGINAL:";print_r($original);echo "</pre>";
    echo "<pre>FILTRADO:";print_r($filtrado);echo "</pre>";
}



    // Ej 3

    if(isset($_POST["ejercicios"]) && $_POST["ejercicios"] == "ej3"){

    $notas = explode(",", $_POST["notas"]);
    $asignaturas = explode("-", $_POST["asignaturas"]);

    if(count($asignaturas) != count($notas)){
        echo "<p>Error: has introducido " . count($asignaturas) . " asignaturas y " . count($notas) . " notas. Tiene que haber el mismo número.</p>";
    } else {

        // 1 Array asociativo: asignatura => nota
        $boletin = [];
        for($i = 0; $i < count($asignaturas); $i++){
            $boletin[$asignaturas[$i]] = $notas[$i];
        }

        // 2 Estadísticas
        $suma = 0;
        $aprobados = 0;
        $suspensos = 0;
        $primera = true;
        $maxima = 0;
        $minima = 0;

        foreach($boletin as $asignatura => $nota){
            $suma += $nota;

            if($primera){
                $maxima = $nota;
                $minima = $nota;
                $primera = false;
            }
            if($nota > $maxima) $maxima = $nota;
            if($nota < $minima) $minima = $nota;

            if($nota >= 5){
                $aprobados++;
            } else {
                $suspensos++;
            }
        }

        $media = $suma / count($boletin);

        echo "<p>Media: " . round($media, 2) . "</p>";
        echo "<p>Nota más alta: $maxima</p>";
        echo "<p>Nota más baja: $minima</p>";
        echo "<p>Aprobados: $aprobados</p>";
        echo "<p>Suspensos: $suspensos</p>";

        // 3º Tabla HTML
        echo "<table border='1'>";
        echo "<tr><th>Asignatura</th><th>Nota</th><th>Calificación</th></tr>";
        foreach($boletin as $asignatura => $nota){
            if($nota >= 5){
                $color = "green";
                $calificacion = "Aprobado";
            } else {
                $color = "red";
                $calificacion = "Suspenso";
            }
            echo "<tr style='background-color: $color'>";
            echo "<td>$asignatura</td>";
            echo "<td>$nota</td>";
            echo "<td>$calificacion</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}

    ?>
</body>
</html>