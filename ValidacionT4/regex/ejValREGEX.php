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

                            if (!preg_match('/^(\d{4})([ -]?)([BCDFGHJKLMNPRSTVWXYZ]{4})$/', $tmp_matricula)) {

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
                    <input type="text" placeholder="Ejemplo: 29007 " name="cp" value="<?= $tmp_matricula ?>">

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

        <div class="ejercicios">

            <div class="enunciados">

                <h1>Ejercicio 3: Nombre completo e IBAN</h1>

                <p>Nombre:</p>

                    <ul>
                        <li>Obligatoria</li>
                        <li>De 2 a 60 caracteres</li>
                        <li>Solo letras y un espacio entre palabras</li>
                        <li>Supón que el nombre no lleva ni tildes ni ñ</li>
                    </ul>

                <p>IBAN:</p>

                    <ul>
                        <li>Debe de poner <strong>ES</strong> seguido de <strong>22 números</strong></li>
                        <li>Se acepta en <strong>minúsculas</strong> y con <strong>espacios</strong></li>
                        <li>Se muestra en grupos de 4, ejempo: ES91 2100 0418 4502 0005 1332</li>
                    </ul>


            </div>

            
            <div class="resultado">
                <?php

                    $tmp_nombre = "";
                    $nombre = "";

                    $tmp_iban = "";
                    $iban = "";

                    if ($_SERVER["REQUEST_METHOD"] == "POST") {

                        // EJERCICIO 3: NOMBRE COMPLETO E IBAN

                        if (isset($_POST["ejercicio3"]) && $_POST["ejercicio3"] == "ejercicio3") {

                            $tmp_nombre = depurar($_POST["nombre"] ?? "");
                            $tmp_iban = depurar($_POST["iban"] ?? "");

                            // COMPROBAR NOMBRE COMPLETO

                            if ($tmp_nombre == "") {

                                $error_nombre = "ERROR. Este campo es obligatorio";
                            } else {

                                $tmp_nombre = preg_replace('/" "+/', " ", $tmp_nombre);

                                if (strlen($tmp_nombre) < 2 || strlen($tmp_nombre) > 60) {

                                    $error_nombre = "ERROR. Debe tener entre 2 y 60 caracteres";
                                } else {

                                    if (!preg_match('/^[a-zA-Z]+/', $tmp_nombre)) {

                                        $error_nombre = "ERROR. " . htmlspecialchars($tmp_nombre) . " no es valido";
                                    } else {

                                        $nombre = $tmp_nombre;
                                    }
                                }
                            }

                            // COMPROBAR IBAN

                            if ($tmp_iban == "") {

                                $error_iban = "ERROR. Este campo es obligatorio";
                            } else {

                                $tmp_iban = strtoupper($tmp_iban);
                                $tmp_iban = preg_replace('/ /', "", $tmp_iban);

                                if (!preg_match('/^ES\d{22}$/', $tmp_iban)) {

                                    $error_iban = "ERROR. " . htmlspecialchars($tmp_iban) . " no es valido";
                                } else {

                                    $iban = trim(chunk_split($tmp_iban, 4, " "));
                                }
                            }
                        }
                    }
                ?>

                    <form class="formu" method="post">

                        <input type="hidden" name="ejercicio3" value="ejercicio3">

                        <label for="nombre">Introduzca aquí el nombre completo: </label>
                        <input type="text" id="nombre" placeholder="Ejemplo: Ana Lopez" name="nombre" value="<?= htmlspecialchars($tmp_nombre) ?>">

                        <?php

                        if (isset($error_nombre)) {
                        ?>

                            <span class="errores"><?= $error_nombre ?></span><br>

                        <?php
                        } else {
                        ?>

                            <span class="correcto"><?= $nombre ?></span><br>

                        <?php
                        }
                        ?>

                        <label for="iban">Introduzca aquí el IBAN: </label>
                        <input type="text" id="iban" placeholder="Ejemplo: ES91 2100 0418 4502 0005 1332" name="iban" value="<?= htmlspecialchars($tmp_iban) ?>">

                        <?php

                        if (isset($error_iban)) {
                        ?>

                            <span class="errores"><?= $error_iban ?></span><br>

                        <?php
                        } else {
                        ?>

                            <span class="correcto"><?= $iban ?></span><br>

                        <?php
                        }
                        ?>

                        <input class="submit" type="submit" value="ENVIAR">

                    </form>
        
            </div>

        </div>        


<div class="ejercicios">

    <div class="enunciados">

        <h1>Ejercicio 5: Fecha de nacimiento</h1>

        <p>Fecha:</p>

            <ul>
                <li>Formato DD/MM/AAAA</li>
                <li>La fecha debe existir</li>
                <li>No puede ser posterior a hoy</li>
            </ul>

        <p>Edad mínima:</p>

            <ul>
                <li>White-List: solo 14, 16 o 18</li>
            </ul>

    </div>


    <div class="resultado">

        <?php

            $tmp_fecha = "";
            $fecha = "";

            $tmp_edad_minima = "";
            $edad_minima = "";

            $fecha_invertida = "";
            $edad = 0;

            $errores = [];

            $edades_permitidas = ["14", "16", "18"];

            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                // EJERCICIO 5: FECHA DE NACIMIENTO

                if (isset($_POST["ejercicio5"]) && $_POST["ejercicio5"] == "ejercicio5") {

                    $tmp_fecha = depurar($_POST["fecha"] ?? "");
                    $tmp_edad_minima = depurar($_POST["edad_minima"] ?? "");

                    // COMPROBAR FECHA

                    if ($tmp_fecha == "") {

                        $errores[] = "ERROR. La fecha es obligatoria";
                    } else {

                        if (!preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $tmp_fecha)) {

                            $errores[] = "ERROR. La fecha debe tener el formato DD/MM/AAAA";
                        } else {

                            $partes = explode("/", $tmp_fecha);

                            $dia = $partes[0];
                            $mes = $partes[1];
                            $anno = $partes[2];

                            if (!checkdate($mes, $dia, $anno)) {

                                $errores[] = "ERROR. La fecha no existe";
                            } else {

                                $fecha_invertida = $anno . "-" . $mes . "-" . $dia;

                                if ($fecha_invertida > date("Y-m-d")) {

                                    $errores[] = "ERROR. La fecha no puede ser posterior a hoy";
                                } else {

                                    $fecha = $tmp_fecha;
                                    $edad = date("Y") - $anno;
                                }
                            }
                        }
                    }

                    // COMPROBAR EDAD MINIMA

                    if ($tmp_edad_minima == "") {

                        $errores[] = "ERROR. La edad minima es obligatoria";
                    } else {

                        for ($i = 0; $i < count($edades_permitidas); $i++) {

                            if ($tmp_edad_minima === $edades_permitidas[$i]) {

                                $edad_minima = $tmp_edad_minima;
                                break;
                            }
                        }
                        if ($edad_minima == "") {

                            $errores[] = "ERROR. La edad minima no es valida";
                        }
                    }
                }
            }

        ?>

        <form class="formu" method="post">

            <input type="hidden" name="ejercicio5" value="ejercicio5">

            <label for="fecha">Introduzca aquí su fecha de nacimiento: </label>
            <input type="text" id="fecha" placeholder="Ejemplo: 15/05/2005" name="fecha" value="<?= htmlspecialchars($tmp_fecha) ?>">

            <label for="edad_minima">Seleccione la edad mínima: </label>

            <select name="edad_minima" id="edad_minima">

                <option value="">Seleccione una edad</option>

                <?php

                    foreach ($edades_permitidas as $opcion) {
                    ?>

                        <option value="<?= $opcion ?>" <?php if ($tmp_edad_minima == $opcion) { echo "selected"; } ?>>
                            <?= $opcion ?> años
                        </option>

                    <?php
                    }
                ?>

            </select>

            <input class="submit" type="submit" value="ENVIAR">

        </form>

        <?php

            // MOSTRAR ERRORES O RESULTADO

            if (!empty($errores)) {

                foreach ($errores as $error) {
                ?>

                    <span class="errores"><?= $error ?></span><br>

                <?php
                }

            } else {

                if ($fecha != "" && $edad_minima != "") {
                ?>

                    <p><strong>Fecha DD/MM/AAAA:</strong></p>
                    <p class="correcto"><?= $fecha ?></p>

                    <p><strong>Fecha AAAA-MM-DD:</strong></p>
                    <p class="correcto"><?= $fecha_invertida ?></p>

                    <p><strong>Edad:</strong> <?= $edad ?> años</p>

                    <?php

                        if ($edad >= $edad_minima) {
                        ?>

                            <span class="correcto">Cumple la edad mínima</span>

                        <?php
                        } else {
                        ?>

                            <span class="errores">No cumple la edad mínima</span>

                        <?php
                        }
                    ?>

                <?php
                }
            }
        ?>

    </div>

</div>

<div class="ejercicios">

    <div class="enunciados">

        <h1>Ejercicio 6: Comentario limpio</h1>

        <p>Autor:</p>

            <ul>
                <li>Obligatorio</li>
                <li>De 3 a 30 caracteres</li>
                <li>Solo letras, números, espacios y guion bajo</li>
            </ul>

        <p>Comentario:</p>

            <ul>
                <li>Quitar las etiquetas HTML</li>
                <li>Censurar las palabras prohibidas con ***</li>
                <li>Aplicar la función depurar()</li>
                <li>Obligatorio</li>
                <li>De 10 a 200 caracteres después de limpiarlo</li>
            </ul>

    </div>


    <div class="resultado">

        <?php

            $tmp_autor = "";
            $autor = "";

            $tmp_comentario = "";
            $comentario = "";

            $errores = [];

            $prohibidas = ["misogino", "heterofragil", "xenofobo"];

            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                // EJERCICIO 6: COMENTARIO LIMPIO

                if (isset($_POST["ejercicio6"]) && $_POST["ejercicio6"] == "ejercicio6") {

                    $tmp_autor = depurar($_POST["autor"] ?? "");
                    $tmp_comentario = $_POST["comentario"] ?? "";

                    // COMPROBAR AUTOR

                    if ($tmp_autor == "") {

                        $errores[] = "ERROR. El autor es obligatorio";
                    } else {

                        if (mb_strlen($tmp_autor) < 3 || mb_strlen($tmp_autor) > 30) {

                            $errores[] = "ERROR. El autor debe tener entre 3 y 30 caracteres";
                        } else {

                            if (!preg_match('/^[\w\s]+$/', $tmp_autor)) {

                                $errores[] = "ERROR. El autor no es valido";
                            } else {

                                $autor = $tmp_autor;
                            }
                        }
                    }

                    // LIMPIAR COMENTARIO

                    $comentario = depurar($comentario);
                    //  $comentario = str_ireplace($prohibidas, "***", $comentario); 
                    //  Me lo ha dicho Chati cuando le he pedido que me lo corrija y lo he considerado interesante
                    
                    // PROHIBIDAS

                    $comentario = strtolower($comentario);
                    
                    for ($i=0; $i < count(prohibidas); $i++) { 
                        if ($comentario === $prohibidas[$i]) {
                            $comentario="***";
                        }
                    }

                    // COMPROBAR COMENTARIO

                    if ($comentario == "") {

                        $errores[] = "ERROR. El comentario es obligatorio";
                    } else {

                        if (mb_strlen($comentario) < 10 || mb_strlen($comentario) > 200) {

                            $errores[] = "ERROR. El comentario debe tener entre 10 y 200 caracteres";
                        }
                    }
                }
            }

        ?>

        <form class="formu" method="post">

            <input type="hidden" name="ejercicio6" value="ejercicio6">

            <label for="autor">Introduzca aquí el autor: </label>
            <input type="text" id="autor" placeholder="Ejemplo: Pedro_123" name="autor" value="<?= htmlspecialchars($tmp_autor) ?>">

            <label for="comentario">Introduzca aquí el comentario: </label>
            <textarea id="comentario" name="comentario" placeholder="Escriba aquí su comentario"><?= htmlspecialchars($tmp_comentario) ?></textarea>

            <input class="submit" type="submit" value="ENVIAR">

        </form>

        <?php

            // MOSTRAR ERRORES O RESULTADO

            if (!empty($errores)) {

                foreach ($errores as $error) {
                ?>

                    <span class="errores"><?= $error ?></span><br>

                <?php
                }

            } else {

                if ($autor != "" && $comentario != "") {
                ?>

                    <p><strong>Comentario original:</strong></p>
                    <p><?= htmlspecialchars($tmp_comentario) ?></p>

                    <p><strong>Comentario limpio:</strong></p>
                    <p class="correcto"><?= htmlspecialchars($comentario) ?></p>

                <?php
                }
            }
        ?>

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

    <input type="radio" name="tema" id="tema-claro">
    <label for="tema-claro">☀ Claro</label>

    <input type="radio" name="tema" id="tema-oscuro">
    <label for="tema-oscuro">☾ Oscuro</label>

    <input type="radio" name="tema" id="tema-auto" checked>
    <label for="tema-auto">Auto</label>
</fieldset>

</html>