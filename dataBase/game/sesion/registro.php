<?php
error_reporting(E_ALL);
ini_set("display_errors",1);
require "conexion.php";

$errorUsuario = "";
$errorContrasena = "";
$errorRepetir = "";

// DATOS CORRECTOS
$usuario = "";
$contrasena = "";
$repetir = "";
$admin = 0;

// Variables temporales
$usuarioTmp = "";
$contrasenaTmp = "";
$repetirTmp = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuarioTmp    = trim($_POST["usuario"] ?? "");
    $contrasenaTmp = $_POST["contrasena"] ?? "";
    $repetirTmp    = $_POST["repetir"] ?? "";
    $admin         = isset($_POST["admin"]) ? 1 : 0;

    // USUARIO
    if ($usuarioTmp === "") {
        $errorUsuario = "El usuario es obligatorio.";
    } elseif (mb_strlen($usuarioTmp) < 3 || mb_strlen($usuarioTmp) > 20) {
        $errorUsuario = "El usuario debe tener entre 3 y 20 caracteres.";
    } else {
        // Se escapa en otra variable para no alterar lo que se muestra en el formulario
        $usuarioEsc = $_conexion->real_escape_string($usuarioTmp);

        // Comprobamos si el usuario ya existe en la base de datos
        $res = $_conexion->query("SELECT id_usuario FROM usuarios WHERE usuario = '$usuarioEsc'");

        if ($res->num_rows > 0) {
            $errorUsuario = "El usuario ya existe.";
        } else {
            $usuario = $usuarioTmp;
        }
    }

    // CONTRASEÑA
    if ($contrasenaTmp === "") {
        $errorContrasena = "La contraseña es obligatoria.";
    } elseif (!preg_match('/^.{4,8}$/', $contrasenaTmp)) {
        $errorContrasena = "La contraseña debe tener entre 4 y 8 caracteres.";
    } elseif (!preg_match('/[a-z]/', $contrasenaTmp)) {
        $errorContrasena = "La contraseña debe contener al menos una minúscula.";
    } elseif (!preg_match('/[A-Z]/', $contrasenaTmp)) {
        $errorContrasena = "La contraseña debe contener al menos una mayúscula.";
    } elseif (!preg_match('/[@$!%?&_#-]/', $contrasenaTmp)) {
        $errorContrasena = "La contraseña debe contener al menos un carácter especial (@$!%?&_-#).";
    } else {
        $contrasena = $contrasenaTmp;
    }

    // REPETIR CONTRASEÑA
    if ($repetirTmp === "") {
        $errorRepetir = "Debes repetir la contraseña.";
    } elseif ($repetirTmp !== $contrasenaTmp) {
        $errorRepetir = "Las contraseñas no coinciden.";
    } else {
        $repetir = $repetirTmp;
    }

    // Si las tres definitivas tienen valor, todo es correcto
    if ($usuario !== "" && $contrasena !== "" && $repetir !== "") {

        // CIFRAR CONTRASEÑA -> Va siempre cifrada por si entran a la base de datos
        $contrasena_cifrada = password_hash($contrasena, PASSWORD_DEFAULT);
        $usuarioEsc = $_conexion->real_escape_string($usuario);

        $consulta = "INSERT INTO usuarios (usuario, contrasena, admin)
                     VALUES ('$usuarioEsc', '$contrasena_cifrada', $admin)";
        $_conexion->query($consulta);

        header("Location: login.php?registrado=1"); // Header location mueve al usuario a otra página
        exit(); // Se pone siempre después de un header location, ya que no tiene sentido seguir cargando la página
    }
}
?>
<!-- Validar ususario con el metodo de variables temporales

    - USUARIO: Obligatorio y tener entre 3 y 20 caracteres

    - CONTRASEÑA: Al menos una minuscula, al menos una mayuscula, al menos un caracter especial, entre 4 y 8 caracteres.
      Caracteres esppeiclaes => [(@$!%?&_-#)] -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta</title>
    <link rel="stylesheet" href="../css/registro.css">
</head>

<body>
    <div>
        <div>
            <div>
                <h1>Crear cuenta</h1>
                <form action="" method="post">
                    <div>
                        <label for="usuario">Usuario</label>
                        <input type="text" name="usuario" id="usuario"
                               value="<?= htmlspecialchars($usuarioTmp) ?>">
                        <span style="color:red"><?= $errorUsuario ?></span>
                    </div>
                    <div>
                        <label for="contrasena">Contraseña</label>
                        <input type="password" name="contrasena" id="contrasena"
                               value="">
                        <span style="color:red"><?= $errorContrasena ?></span>
                    </div>
                    <div>
                        <label for="repetir">Repetir contraseña</label>
                        <input type="password" name="repetir" id="repetir"
                               value="">
                        <span style="color:red"><?= $errorRepetir ?></span>
                    </div>
                    <div>
                        <input type="checkbox" name="admin" id="admin"
                               <?= $admin ? "checked" : "" ?>>
                        <label for="admin">¿Es admin?</label>
                    </div>
                    <input type="submit" value="Registrarse">
                </form>
                <p>¿Ya tienes cuenta?</p>
                <a href="login.php">Iniciar sesión</a>
            </div>
        </div>
    </div>

<footer>

        <p>
            Pedro Cobos Lara · Ejercicio GAME de base de datos con PHP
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

    <!-- VENTANA DE CONTACTO -->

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

</body>

</html>