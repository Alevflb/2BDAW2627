<?php
session_start(); // REcogemos la sesión activa
error_reporting(E_ALL);
ini_set("display_errors", 1);

require "../sesion/conexion.php";

if(!isset($_SESSION["usuario"])){
    header("Location: ../sesion/login.php");
    exit();
}
//require "2BDAW2627/5_BBDD/gaiming_bd/sesion/conexion.php";

$consulta = "SELECT * FROM videojuegos ORDER BY titulo ASC";

// query() lanza la consulta y nos devuelve un objeto con el resultado de la query

$res = $_conexion->query($consulta);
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
    <!-- container-fluid: es igual que la clase container pero ocupa SIEMPRE el 100% del ancho de la página (esto es pa que la tabla sea ancha) -->
    <div class="container-fluid mt-4">

        <div class="d-flex justify-content-between align-item-center mb-3">
            <h1>Catálogo de videojuegos :D</h1>
            <?php
                if($_SESSION["admin"]){
            ?>

            <a href="nuevo_videojuego.php" class="btn btn-success">+ Nuevo videojuego</a>
            
            <?php
                }
            ?>
            <a href="index.php" class="btn btn-secondary">Volver al menú principal</a>
        </div>

        
        <table border="" width="100%" class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Título</th>
                    <th>Desarrolladora</th>
                    <th>Género</th>
                    <th>Año</th>
                    <th>Precio</th>
                    <th>Nota</th>
                    <th>PEGI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                /**
                 * fetch_assoc() devuelve la SIGUIENTE fila como array asociativo,
                 * y null cuando ya no le quedan filas -> el while termina solo
                 */
                while ($fila = $res->fetch_assoc()) {

                ?>
                    <tr>
                        <td><?= $fila["titulo"] ?></td>
                        <td><?= $fila["nombre_desarrolladora"] ?></td>
                        <td><?= $fila["genero"] ?></td>
                        <td><?= $fila["anno_lanzamiento"] ?></td>
                        <td><?= $fila["precio"] ?></td>
                        <!-- 
                        Meter la nota numérica dentro de una "pastilla". Si la nota es mayor o igual a 9, la pastilla será de color azul
                        Si la nota es mayor o igual a 8, pastilla verde
                        Si la nota es mayor o igual a 7, pastilla amarilla
                        Si es menor a 7, pastilla roja
                        -->
                        <td><span class="<?= $clase ?>"><?= $fila["nota"] . "FALTA HACER LA PASTILLITA CON LOS COLORES" ?></span></td>
                        <td><?= $fila["pegi"] ?></td>
                    </tr>

                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>