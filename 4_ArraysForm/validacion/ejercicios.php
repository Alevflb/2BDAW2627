<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    error_reporting(E_ALL);
    ini_set("display_errors",1);
    ?>
</head>
<body>
    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST["ejercicios"]) && $_POST["ejercicios"] == "ej1"){
            $tmp_tel = trim($_POST["telefono"] ?? "");
            if($tmp_tel == ""){
                $err_tel = "El teléfono es obligatorio";
            } else {
                $tmp_tel = preg_replace("/\s-/","",$tmp_tel); //QUITAR TODOS LOS ESPACIOS EN BLANCO Y LOS GUIONES
                //+34623456789
                //123456789
                if(!preg_match("/^(\+34)?[6789]\d{8}$/",$tmp_tel)){
                    $err_tel = "Debe tener 9 dígitos y empezar por 6, 7, 8 o 9 (y de manera opcional el prefijo español)";
                }
            }
        }
    }
    ?>
    <form action="" method="post">
        <input type="hidden" name="ejercicios" value="ej1">
        <label for="telefono">Telefonito</label><input type="text" name="telefono" value="<?= htmlspecialchars($tmp_tel) ?>"><br>
        <input type="submit" value="ENVIAR">
    </form>
</body>
</html>