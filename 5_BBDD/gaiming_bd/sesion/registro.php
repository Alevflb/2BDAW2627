<?php

    error_reporting(E_ALL);
    ini_set("display_errors",1);
    require "conexion.php";

    /**
     * Validar el formulario con el método de las variables temporales
     * 
     * Usuario: Obligatorio y tener entre 3 y 20 caracteres
     * Contraseña: Obligatorio y Tiene que tener al menos una minúscula, al menos una mayúscula, al menos un caracter especial y tiene que tener entre 4 y 8 caracteres. Caracteres especiales --> (@$!%*?&_.-#)
     * 
     * Contraseña repetida tiene que ser la misma que contraseña
     */

    $tmp_usuario = "";
    $tmp_admin = 0;

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $tmp_usuario = trim($_POST["usuario"] ?? "");
        $tmp_contrasena = trim($_POST["contrasena"] ?? "");
        $tmp_repetir = trim($_POST["repetir"] ?? "");

        $tmp_admin = isset($_POST["admin"]) ? 1 : 0;

        if($tmp_usuario == ""){
            $err_usuario = "El usuario es obligtorio";
        }elseif(strlen($tmp_usuario) < 3 || strlen($tmp_usuario) > 20){
            $err_usuario = "El tamaño ta mal";
        }else{
            //$usuario = $tmp_usuario;
            /**
             * real_escape_string() "escapa" las comillas: es decir, si alguien escribe D'Or lo convierte a D\'Or
             */
            $usuario_escapado = $_conexion->real_escape_string($tmp_usuario);

            /**
             * Vamos a hacer una consulta para comprobar si el usuario que tengo está ya en la BBDD o no
             */

            $res = $_conexion->query("SELECT id_usuario FROM usuarios WHERE usuario = '$usuario_escapado'");

            if($res->num_rows > 0){
                $err_usuario = "El usuario ya existe";
            }else{
                $usuario = $usuario_escapado;
            }

        }

        if($tmp_contrasena == ""){
            $err_contrasena = "Contraseña obligatoria";
        }elseif(!preg_match("/^.{4,8}$/", $tmp_contrasena)){
            $err_contrasena = "Entre 4 y 8 caracteres, al menos una minúscula, al menos una mayúscual y al menos un caracter especial";
        }else{
            $contrasena = $tmp_contrasena;
        }

        if($tmp_repetir == ""){
            $err_repetir = "Repite la pass weon";
        }elseif($tmp_repetir != $tmp_contrasena){
            $err_repetir = "Tienen que ser las dos contraseñas iguales aweonao";
        }else{
            $repetir = $tmp_repetir;
        }

        if(isset($contrasena) && isset($usuario) && isset($repetir)){
            // NUNCA guardamos la contraseña sin cifrar, la cifraremos con la función password_hash()
            $contrasena_cifrada = password_hash($contrasena, PASSWORD_DEFAULT);

            $consulta = "INSERT INTO usuarios (usuario, contrasena, admin) VALUES ('$usuario', '$contrasena_cifrada', $tmp_admin)";

            $_conexion->query($consulta);

            header("Location: login.php?registrado=1");
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <div>
            <div>
                <h1>Crear cuenta</h1>
                <form action="" method="post">
                    <div>
                        <label for="">Usuario</label>
                        <input type="text" name="usuario" value="<?= $tmp_usuario ?>">
                        <?php
                            if(isset($err_usuario)) echo "<span style='color:red';>$err_usuario</span>";
                        ?>
                    </div>
                    <div>
                        <label for="">Contraseña</label>
                        <input type="text" name="contrasena" id="">
                    </div>
                    <div>
                        <label for="">Repetir contraseña</label>
                        <input type="text" name="repetir" id="">
                    </div>
                    <div>
                        <input type="checkbox" name="admin" <?= ($tmp_admin == 1) ? "checked" : "" ?>>
                        <label for="">¿Es admin?</label>
                    </div>
                    <input type="submit" value="Registrarse">
                </form>
                <p>¿Ya tienes cuenta?</p>
                <a href="login.php">Iniciar sesión</a>
            </div>
        </div>
    </div>
</body>
</html>