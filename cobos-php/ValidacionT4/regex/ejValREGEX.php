<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ejValidacion</title>
    <link rel="stylesheet" href="../../css/ejercicios.css">
    <?php
    ini_set("display_errors", 1);
    error_reporting(E_ALL);
    require '../depurar.php';
    ?>
</head>

<body>
    <header>
        <nav>
            <ul>
                <li>Ejercicio 1: Matrícula y código postal</li>
                <li>Ejercicio 2: Teléfono y DNI </li>
                <li>Ejercicio 3: Nombre completo e IBAN</li>
                <li>Ejercicio 4: Registro de usuario</li>
                <li>Ejercicio 5: Fecha de nacimiento</li>
                <li>Ejercicio 6: Comentario limpio</li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="ejercicios">

            <div class="Enunciado">

                <h1>Ejercicio 1: Matrícula y código postal / Variables temporales </h1>

                <p>Matrícula:</p>

                <ul>
                    <li>Obligatoria</li>
                    <li>4 digitos y 4 letras</li>
                    <li>no usan vocales, ni Ñ ni Q</li>
                    <li>Debe aceptarse aunque el usuario la escriba en minúsculas o con espacios o guiones (1234 bcd, 1234-BCD)</li>
                    <li>Se guarda como 1234BCD</li>

                </ul>

                <p>Codigo postal (cp):</p>

                <ul>
                    <li>5 digitos</li>
                    <li>2 primeros son las provivincias, y va del 01 al 52</li>
                </ul>
                
            </div>

            <h3>Resultado</h3>

            <div class="resultado">
                <?php

                $tmp_matricula = "";
                $matricula = "";

                $tmp_cp = "";
                $cp = "";
                

                if ($_SERVER["REQUEST_METHOD"] == "POST") {

                    // EJERCICIO 1: MATRICULA Y CODIGO POSTAL

                    if (isset($_POST["ejercicio1"]) && $_POST["ejercicio1"] == "ejercicio1") {

                        $tmp_matricula = depurar($_POST["matricula"] ?? "");
                        $tmp_cp = depurar($_POST["cp"] ?? "");

                        // COMPROBAR MATRICULA

                        if ($tmp_matricula == "") {

                            $error_matricula = "ERROR. La matricula debe ser obligatoria";
                        } else {

                            if (preg_match('/^(\d{4})([ -]?)([BCDFGHJKLMNPRSTVWXYZ]{4})$/', $tmp_matricula)) {

                                $error_matricula = "ERROR. " . htmlspecialchars($tmp_matricula) . " Es incorrecta";
                            } else {

                                $matricula = preg_replace('/[ -]/', "", $tmp_matricula);
                            }
                        }

                        // COMPROBAR CÓDIGO POSTAL

                        if ($tmp_cp == "") {

                            $error_cp = "ERROR. Este campo es obligatorio";
                        } else {

                            if (!preg_match('/^(0[1-9]|[1-4]\d|5[0-2])\d{3}$/', $tmp_cp)) {

                                $error_cp = "ERROR. " . htmlspecialchars($tmp_cp) . " no es valida";
                            } else {

                                $cp = $tmp_cp;
                            }
                        }
                    }
                }
                ?>

                <form class="formu" method="post">
                    <input type="hidden" name="ejercicio1" value="ejercicio1">

                    <label for="matricula">Introduzca aquí la matricula: </label>
                    <input type="text" placeholder="Ejemplo: 1234 bcd / 1234-BCD / 1234bcd " name="matricula" value="<?= $tmp_matricula ?>">
                    
                    
                    <?php

                    if (isset($error_matricula)) {
                    ?>

                        <span class="errores"><?= $error_matricula ?></span><br>

                    <?php
                    } else {
                    ?>

                        <span class="correcto"><?= $matricula ?></span><br>

                    <?php
                    }
                    ?>

                    <label for="cp">Introduzca aquí el codigo postal: </label>
                    <input type="text" placeholder="Ejemplo: 29007 " name="cp" value="<?= $tmp_cp ?>">

                    <?php
                    if (isset($error_cp)) {
                    ?>

                        <span class="errores"><?= $error_cp ?></span><br>

                    <?php
                    } else {
                    ?>

                        <span class="correcto"><?= $cp ?></span><br>

                    <?php
                    }
                    ?>

                    <input class="submit" type="submit" value="ENVIAR">

                </form>

            </div>
        </div>
    </main>
</body>

<footer>
    <p>
        Proyecto de Pedro Cobos Lara · Ejercicios de validación PHP
    </p>

    <div class="footer-enlaces">

        <a href="https://github.com/PedroCobosLara"
            target="_blank" rel="noopener noreferrer">
            <i class="github"></i>
            GitHub
        </a>

        <a href="https://www.linkedin.com/in/pedro-cobos-lara/"
            target="_blank" rel="noopener noreferrer">
            <i class="linkedin"></i>
            LinkedIn
        </a>

        <button type="button"
        class="btn-contacto"
        popovertarget="contacto">

    <i class="contacto"></i>
    Contacto

</button>

    </div>
</footer>

<dialog id="contacto" popover>

    <button type="button"
            class="cerrar-contacto"
            popovertarget="contacto"
            popovertargetaction="hide"
            aria-label="Cerrar">
        &times;
    </button>

    <h2>Contacto</h2>

    <p>Ponte en contacto conmigo</p>

    <div class="contacto-datos">

        <a href="mailto:pedrocoboslara@gmail.com">
            pedrocoboslara@gmail.com
        </a>

        <a href="tel:+34744602619">
            +34 744 602 619
        </a>

    </div>

</dialog>

<fieldset>
    <legend>Tema de apariencia</legend>

    <input type="radio" name="tema" id="tema-claro"
           value="claro" checked>
    <label for="tema-claro">☀ Claro</label>

    <input type="radio" name="tema" id="tema-oscuro"
           value="oscuro">
    <label for="tema-oscuro">☾ Oscuro</label>
</fieldset>

</html>