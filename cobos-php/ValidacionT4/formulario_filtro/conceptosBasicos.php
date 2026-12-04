<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .error {
            color: red;
        }

        .aciero {
            color: green;
        }
    </style>
</head>

<body>
    <h2>Validacion con filter_var()</h2>
    <pre>
        Sirve para comprobar si un valor tiene un formato valido o no, si es asi, se devolvera al tipo correcto.
        ES UNA FUNCION PENSADA PARA DATOS QUE TE LLEGAN COMO CADENA.
        Si el valor es valido devuelve el valor convertido, es decir, pasa de ser un "25" a ser un int(25), y si no es valido devuelve false;
        Existe el:
            - FILTER_VALIDATE_INT
            - FILTER_VALIDATE_FLOAT
            - FILTER_VALIDATE_EMAIL
            - FILTER_VALIDATE_URL
            - FILTER_VALIDATE_BOOLEAN

    </pre>
    <form method="get">
        <input type="hidden" name="filter_var" value="1">
        <input type="text" name="int"> TEXT => INT <br>
        <input type="text" name="float"> TEXT => FLOAT<br>
        <input type="text" name="email"> TEXT => EMAIL<br>
        <input type="text" name="url"> TEXT => URL<br>
        <input type="text" name="boolean"> TEXT => boolean<br>
        <input type="submit" value="ENVIAR"> <br><br>
    </form>
    <?php

    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        if (isset($_GET["filter_var"]) && $_GET["filter_var"] == "1") {

            // int

            if (!(filter_var($_GET["int"], FILTER_VALIDATE_INT))) {
                echo "<p class = 'error'> El dato introducido no es int </p>";
            } else {
                echo "<p class = 'acierto'>" . (filter_var($_GET["int"], FILTER_VALIDATE_INT)) . " </p>";
            }

            //float

            if (!(filter_var($_GET["float"], FILTER_VALIDATE_FLOAT))) {
                echo "<p class = 'error'> El dato introducido no es float </p>";
            } else {
                echo "<p class = 'acierto'>" . (filter_var($_GET["float"], FILTER_VALIDATE_FLOAT)) . " </p>";
            }

            //email

            if (!(filter_var($_GET["email"], FILTER_VALIDATE_EMAIL))) {
                echo "<p class = 'error'> El dato introducido no es email </p>";
            } else {
                echo "<p class = 'acierto'>" . (filter_var($_GET["email"], FILTER_VALIDATE_EMAIL)) . " </p>";
            }

            //url

            if (!(filter_var($_GET["url"], FILTER_VALIDATE_URL))) {
                echo "<p class = 'error'> El dato introducido no es url </p>";
            } else {
                echo "<p class = 'acierto'>" . (filter_var($_GET["url"], FILTER_VALIDATE_URL)) . " </p>";
            }

            //boolean

            if (!(filter_var($_GET["boolean"], FILTER_VALIDATE_BOOLEAN))) {
                echo "<p class = 'error'> El dato introducido no es boolean </p>";
            } else {
                echo "<p class = 'acierto'>" . (filter_var($_GET["boolean"], FILTER_VALIDATE_BOOLEAN)) . " </p>";
            }
        }
    }



    ?>
</body>

</html>