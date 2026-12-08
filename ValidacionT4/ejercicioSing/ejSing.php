<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Iniciar sesión en Panchito</h2>

    <?php
    /*
     * Crear un formulario con:
     * - nombre: obligatorio, 3 caracteres mínimo 40 máximo
     * - email: obligatorio, tipo email
     * - edad: obligatorio, tipo entero, mínimo 18, máximo 80
     */

    $tmp_nombre = "";
    $tmp_email = "";
    $tmp_edad = "";

    $err_nombre = "";
    $err_email = "";
    $err_edad = "";
    

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (isset($_POST["iniciarSesion"]) && $_POST["iniciarSesion"] == "inicioDeSesion") {

            // recogida de datos en variables temporales
            $tmp_nombre = trim($_POST["nombre"] ?? "");
            $tmp_email  = trim($_POST["email"] ?? "");
            $tmp_edad   = trim($_POST["edad"] ?? "");

            // NOMBRE
            if ($tmp_nombre == "") {
                $errores[] = "NO MAMES !!! pon el nombre";
            } else {
                $longitud = strlen($tmp_nombre); // cuenta las letras y espacios
                if ($longitud < 3 || $longitud > 40) {
                    $err_nombre = "El nombre debe tener entre 3 y 40 caracteres";

                }
            }

            // EMAIL
            if ($tmp_email == "") {
                $err_email = "El email es obligatorio, siempe y cuando tenga way fay";
            } else if (!filter_var($tmp_email, FILTER_VALIDATE_EMAIL)) {
                $err_email = "El email no tiene un formato válido";
            }

            // EDAD
            if ($tmp_edad == "") {
                $err_edad = "La edad es obligatoria, pongase bien los pupiles";
            } else {
                $edad_int = filter_var($tmp_edad, FILTER_VALIDATE_INT);
                if ($edad_int === false) {
                    $err_edad = "La edad debe ser un número entero";
                } else if ($edad_int < 18 || $edad_int > 80) {
                    $err_edad = "La edad debe estar entre 18 y 80 años";
                }
            }

            // si no hay errores, los datos son validos
            if ($err_nombre == "" && $err_email == "" && $err_edad == "") {
                $nombre = $tmp_nombre;
                $email  = $tmp_email;
                $edad   = $edad_int;

                 echo "<p>Ingresaste los datos correctos en la compu $nombre.</p>";
            }


        }
    }
    ?>

    <form action="" method="post">
        <input type="hidden" name="iniciarSesion" value="inicioDeSesion">

        <label for="nombre">Ponga su nombre en la compu:</label>
        <input type="text" name="nombre" id="nombre" value="<?= $tmp_nombre ?>">
        <span style="color:red"><?= $err_nombre ?></span><br>

        <label for="email">Ingrese su email carnal:</label>
        <input type="text" name="email" id="email" value="<?= $tmp_email ?>">
        <span style="color:red"><?= $err_email ?></span><br>

        <label for="edad">Edad:</label>
        <input type="text" name="edad" id="edad" value="<?= $tmp_edad ?>">
        <span style="color:red"><?= $err_edad ?></span><br>

        <input type="submit" value="Iniciar sesión">
    </form>
</body>
</html>