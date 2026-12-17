<?php
// Recuperamos la sesión (siempre ANTES de cualquier HTML)
session_start();
error_reporting(E_ALL);
ini_set("display_errors",1);

require "../sesion/conexion.php";

/**
 * Con el contenido o la falta de este en _SESSION podemos comprobar si el usuario ha entrado al index a través del login o a través de la URL (sin logearse). En el segundo caso, lo mandamos al login automaticamente
 */

if(!isset($_SESSION["usuario"])){
    header("Location: ../sesion/login.php");
    exit();
}

/**
 * FALTA EXPLICAR COOKIES RECORDADMELO!!!!!!!!!!!!
 */

$res = $_conexion->query("SELECT COUNT(*) AS total FROM videojuegos");
$num_juegos = $res->fetch_assoc();
$num_juegos = $num_juegos["total"];

$res = $_conexion->query("SELECT COUNT(*) AS total FROM desarrolladoras");
$num_desarrolladoras = $res->fetch_assoc()["total"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container text-center mt-5">
        <h1>Bienvenid@ a Metacritic</h1>
        <!-- lead es para destacar un poco el párrafo con la letra un poco más grande y finita -->
        <p class="lead">
            Hola, <b><?= $_SESSION["usuario"] ?></b>
            <?php 
            if($_SESSION["admin"] == 1){ ?>
            <!-- badge es una etiqueta chiquita en modo pastilla
                bg-warning es color de fondo amarillo
                text-dark texto oscuro 
            -->
            <span class="badge bg-warning text-dark">ADMIN</span>
            <?php
            }
            ?>
        </p>
        <p>Tenemos <?= $num_juegos ?> videojuegos de <?= $num_desarrolladoras ?> desarrolladoras.</p>
        <!-- 
        d-grid: display grid: No le decimos cuantas columnas tiene, así que solo hay UNA (por lo que los botones se van a quedar uno debajo del otro) y cada uno ocupa todo el ancho de la celda
        
        gap-3 es el hueco que hay entre los botones

        col-md-6: desde las pantallas medianas, este bloque ocupa la mitad del ancho

        mx-auto: aplica un margen automática a izquierda y derecha haciendo que el bloque quede centrado
        -->
        <div class="d-grid gap-3 col-md-6 mx-auto mt-4">
            <?php
                if($_SESSION["admin"] == 1){
            ?>
            <a class="btn btn-warning btn-lg" href="nuevo_videojuego.php">Añadir un juego</a>
            <?php
                }
            ?>
            <a class="btn btn-primary btn-lg" href="lista_videojuegos.php">Catálogo de videojuegos</a>
            <a class="btn btn-danger" href="../sesion/logout.php">Cerrar sesión</a>
        </div>
    </div>
</body>
</html>