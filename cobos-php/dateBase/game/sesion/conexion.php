<?php

// CONEXION A LA BASE DE DATOS MYSQLI

$_host = "Localhost";
$_user = "MEDAC";
$_pass = "MEDAC";
$_db = "gaming_bd";

/**
 * Hacemos que lance una excepcion si algo falla:
 *      - La consulta esta mal escrita
 *      - Si no existe la tabla
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$_conexion = new mysqli($_host, $_user, $_pass, $_db);

