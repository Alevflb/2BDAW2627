<?php

/**
 * CONEXIÓN A LA BASE DE DATOS CON MYSQLI
 * 
 */

$_host = "localhost";
$_user = "MEDAC";
$_pass = "MEDAC";
$_db = "gaming_bd";

/**
 * Hacemos que mysqli lance una excepción si algo falla 
 * (si la consulta está mal escrita, si no existe la tabla..)
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$_conexion = new mysqli($_host, $_user, $_pass, $_db);

// opcional
// para que las tildes y las eñes se lean y se guarden en la bbdd
$_conexion->set_charset('utf8mb4');