<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

        .kk{
            color: red;
        }

        .gg{
            color:lightgreen;
            background-color: black;
        }

    </style>
</head>

<?php
/**
 * Nombre: obligatorio, más de 5 caracteres y menos de 16
 * Correo: obligatorio, formato correo
 * Edad: obligatorio, debe ser un entero, positivo, menor a 116
 * 
 * Taller: hacerlo con whitelist la validación y debe de quedarse seleccionado la opción que cliente haya escogido (OBLIGATORIO QUE ESCOJA UNA OPCIÓN)
 * Turno: hacerlo con whitelist y debe quedarse seleccionado el radio que el cliente ha escogido (OBLIGATORIO QUE ESCOJA UNA OPCIÓN)
 * Condiciones: Es un checkbox y obligatorio que se seleccione
 * 
 * SI ESTA OK: lista no ordenada con los datos
 * 
 * SI ESTA MAL: mostrar los errores al lado
 */

    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    $cursosPermitidos = ["php", "git", "html"];
    $turnosPermitidos = ["mañana", "tarde"];

// Valores iniciales (primera carga del formulario)
    $tmp_nombre = "";
    $tmp_email  = "";
    $tmp_edad   = "";
    $tmp_curso  = "";
    $tmp_turno  = "";
    $tmp_condiciones = false;

    $datos = []; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recoger datos
    $tmp_nombre = trim($_POST["nombre"] ?? "");
    $tmp_email  = trim($_POST["email"] ?? "");
    $tmp_edad   = trim($_POST["edad"] ?? "");
    $tmp_curso  = $_POST["curso"] ?? "";
    $tmp_turno  = $_POST["turno"] ?? "";
    $tmp_condiciones = isset($_POST["condiciones"]);

    // 2. Validar

    // Nombre mas de 5 y menos de 16 caracteres

    if ($tmp_nombre == "") {
        $errorNombre = "Ponga el fuckin nombre";
    }else{
        $tam=strlen($tmp_nombre);
        if ($tam<5||$tam>16) {
            $errorNombre = "lo tienes demasiado corto o demasiado grande. Debes cumplir con los estandares";
        }else{
            $datos[]= htmlspecialchars($tmp_nombre);
        }
    }

    //email

    if ($tmp_email == "") {
        $errorEmail = "El correo es obligatorio";
    } else {
        if (filter_var($tmp_email, FILTER_VALIDATE_EMAIL) === false) {
            $errorEmail = "pon un correo valido PAYASO";
        } else {
            $datos[] = htmlspecialchars($tmp_email);
        }
    }

    // Edad

    if ($tmp_edad == "") {
        $errorEdad = "Tu no cumples años o que pasa bicho?";
    } else {
        $edad = filter_var($tmp_edad, FILTER_VALIDATE_INT);
        if ($edad === false) {
            $errorEdad = "La edad debe ser un numero entero LAMBEBICHO";
        } elseif ($edad <= 0 || $edad >= 116) {
            $errorEdad = "La edad debe ser positiva y NO ERES TUTANCAMON";
        } else {
            $datos[] = htmlspecialchars($edad);
        }
    }

    // Curso

    if ($tmp_curso == "") {
        $errorCurso = "Debes seleccionar un curso, pedazo de nini";
    } else {
        if (!in_array($tmp_curso, $cursosPermitidos, true)) {
            $errorCurso = "El curso seleccionado no es válido, RETRASAO";
        } else {
            $datos[] = htmlspecialchars($tmp_curso);
        }
    }

     // Turno

    if ($tmp_turno == "") {
        $errorTurno = "Seleciona un turno";
    } else {
        if (!in_array($tmp_turno, $turnosPermitidos, true)) {
            $errorTurno = "El turno  no es válido"; 
        } else {
            $datos[] = htmlspecialchars($tmp_turno);
        }
    }

    // Condiciones

    if ($tmp_condiciones) {
        $errorCondiciones = "Debes aceptar la realidad";
    } else{
        $datos[] ="Has aceptado las condiciones";
    }

    //MOSTRAR DATOS

    if (count($datos)==6) {
         ?>
    <ul class = "gg">
        <?php
        for ($i=0; $i < count($datos) ; $i++) { 
            echo "<li>". $datos[$i] . "</li>";
        }
        ?>
    </ul>
    <?php
    }
}

?>
<body>
    <form action="" method="post">
        <label for="nombre">Nombre:</label><input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($tmp_nombre) ?>">
        <?php
            if(isset($errorNombre)) echo "<p class='kk'>$errorNombre</p>";
        ?>
        <br>

        <label for="email">email:</label><input type="text" name="email" id="email" value="<?= htmlspecialchars($tmp_email) ?>">
        <?php
            if(isset($errorEmail)) echo "<p class='kk'>$errorEmail</p>";
        ?><br>

        <label for="edad">edad:</label><input type="text" name="edad" id="edad" value="<?= htmlspecialchars($tmp_edad) ?>">
        <?php
            if(isset($errorEdad)) echo "<p class='kk'>$errorEdad</p>";
        ?><br>

        <select name="curso">
            <option selected disabled>--SELECCIONE CURSO--</option>
            <option value="php">php</option>
            <option value="git">git</option>
            <option value="html">html</option>
        </select>
        <?php
            if(isset($errorCurso)) echo "<p class='kk'>$errorCurso</p>";
        ?>

        <br>

        <fieldset>
            <legend>TURNOS</legend>
                <input type="radio" name="turno" value="mañana"> Mañana
                <input type="radio" name="turno" value="tarde"> Tarde
        </fieldset>
        <?php
            if(isset($errorTurno)) echo "<p class='kk'>$errorTurno</p>";
        ?>

        <br>

        <input type="checkbox" required> Acepto tener el pito chico
        <input type="checkbox" required> Las mujeres no deciden tener la regla
        <?php
            if(isset($errorCondiciones)) echo "<p class='kk'>$errorCondiciones</p>";
        ?>
        <br>
        
        <input type="submit" value="INCRIVIRSE">
        
    </form>
</body>
</html>