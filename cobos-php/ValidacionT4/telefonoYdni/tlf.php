<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telefono - Validacion</title>
</head>
<body>

 <?php

    // telefono:

    //   - Debe ser el prefijo +34 opcional
    //   - Debe de empezar por 9, 6, 7 u 8 
    //   - 9 digitos en total 
    //   - Acepta espacios en blanco y guiones 
    //   - Debe de salir en grupos de 3 con un espacio en el centro.

    $tmp_tlf = "";
    $tmp_dni = "";

    $err_tlf = "";
    $err_dni = "";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (isset($_POST["iniciarSesion"]) && $_POST["iniciarSesion"] == "inicioDeSesion") {

            // recogida de datos en variables temporales
            $tmp_tlf = trim($_POST["tlf"] ?? "");
            $tmp_dni  = trim($_POST["dni"] ?? "");
            
            // TELEFONO
            if($tmp_tlf ==""){

            }


        }
    }

?>
    

 <form action="" method="post">
        <input type="hidden" name="iniciarSesion" value="inicioDeSesion">

        <label for="tlf">Ponga su telefono en la compu:</label>
        <input type="text" name="tlf" id="tlf" value="<?= $tmp_tlf ?>">
        <span style="color:red"><?= $err_tlf ?></span><br>

        <label for="dni">DNI:</label>
        <input type="text" name="dni" id="dni" value="<?= $tmp_edad ?>">
        <span style="color:red"><?= $err_dni ?></span><br>

        <input type="submit" value="COMPROBAR">
    </form>
</body>
</html>