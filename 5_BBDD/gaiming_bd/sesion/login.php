<?php
/**
 * qué hace session_start()
 *  - inicia una sesión nueva O recupera la que ya teníamos
 *  - crea/lee una cookie llamada PHPSESSID en el navegador del usuario
 *  - carga en el array $_SESSION los datos que guardamos en el servidor para esa sesión
 * 
 * Lo pondremos al principio de CADA página que necesito los datos de la sesión, y siempre ANTES de cualquier HTML,
 * porque tiene que enviar la cookie en las cabeceras HTTP, y las cabeceras van antes del HTML.
 */
session_start();
error_reporting(E_ALL);
ini_set("display_errors",1);
require "conexion.php";

$usuario = "";
$contrasena = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = $_POST["usuario"] ?? "";
    $contrasena = $_POST["contrasena"] ?? "";

    $usuario_escapado = $_conexion->real_escape_string($usuario);

    /**
     * La única validación necesaria en el login es el de comprobar dos cosas:
     *  1-- Que el usuario exista en la bbdd
     *  2-- si la 1 se cumple, que la contraseña que haya metido el cliente en el formulario coincida con la del usuario en la bbdd
    */
    $consulta = "SELECT * FROM usuarios WHERE usuario = '$usuario_escapado'";

   $res = $_conexion->query($consulta);

   if($res->num_rows === 0){
    $error = "Usuario y/o contraseña incorrectas aweonao (1)";
   }else{
        $fila = $res->fetch_assoc();

        /**
         * En la bbdd, la pass está cifrada con password_hash()
         * Por tanto, necesitamos la función password_verify() para comprobar si lo que ha escrito el usuario corresponde al hash de la bbdd
        */
        
        if(!password_verify($contrasena, $fila["contrasena"])){
            $error = "Usuario y/o contraseña incorrectas aweonao (2)";
        } else {
            /**
             * Qué es $_SESSION
             * 
             * Un array asociativo que guarda en el SERVIDOR (no en la URL ni el navegador).
             * Los datos se mantienen de una página a otra mientras la sesión esté activa.
             * Podemos guardar arrays, cadenas, números.. lo q queramos
             */
            $_SESSION["usuario"] = $fila["usuario"];
            $_SESSION["admin"] = $fila["admin"];

            header("Location: ../ficheros/index.php");
            exit();
        }
   }
}

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <h1>Metacritic</h1>
                    <?php
                        if(isset($_GET["registrado"])){
                    ?>
                    <div class="alert alert-success">Cuenta creada correctamente socio :D</div>
                    <?php
                        }
                    ?>
                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="text" name="contrasena" class="form-control">
                    </div>
                    <?php
                        if(isset($error)){
                    ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                    <?php
                        }
                    ?>
                    <input type="submit" value="Iniciar sesión" class="btn btn-success w-100">
                </form>
                <p class="text-center mt-4 mb-2">¿No tienes cuenta? Registrate :D</p>
                <a class="btn btn-outline-dark w-100" href="registro.php">Registrarse</a>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>

</html>