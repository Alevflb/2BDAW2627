<?php
error_reporting(E_ALL);
ini_set("display_errors",1);

require "../sesion/conexion.php";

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
</head>
<body>
    <h1>Catálogo de videojuegos :D</h1>
    <table border="" width="100%">
        <thead>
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
            while($fila = $res->fetch_assoc()){
            ?>
            <tr>
                <td><?= $fila["titulo"] ?></td>
                <td><?= $fila["nombre_desarrolladora"] ?></td>
                <td><?= $fila["genero"] ?></td>
                <td><?= $fila["anno_lanzamiento"] ?></td>
                <td><?= $fila["precio"] ?></td>
                <td><?= $fila["nota"] ?></td>
                <td><?= $fila["pegi"] ?></td>
            </tr>

            <?php
            }
            ?>
        </tbody>
    </table>
</body>
</html>