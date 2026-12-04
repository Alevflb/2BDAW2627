<?php
require "personaje.php";

// Vamos a crear dos bichos 
$planta = new Personaje("Apisonaflor", 45);
$zombie = new Personaje("Zombie Puerta", 50);

echo "<h2>Los luchadores de hoy</h2>";
echo $planta->nombre . ": vida " . $planta->vida . ", ataque " . $planta->ataque . "<br>";
echo $zombie->nombre . ": vida " . $zombie->vida . ", ataque " . $zombie->ataque . "<br>";

// Vamos a cambiar una propiedad de algún bicho 
// a nuestro zombie puerta le ha dao una mentirosa y ahora pega más lento por tanto su ataque baja
$zombie->ataque = 45;
echo $zombie->nombre . " sa quedao ralentizado y por tanto su ataque ha disminuido a ". $zombie->ataque . "<br>";

echo "Todos los bichos empiezan con ". Personaje::VIDA_MAXIMA . " de vida <br>";

echo "<h2>Empieza la vaina</h2>";

$turno = 1;
while($planta->estaVivo() && $zombie->estaVivo()){
    echo "<h3>Turno $turno</h3>";
    echo $planta->atacar($zombie) . " (le queda " . $zombie->vida . ")<br>";

    if($zombie->estaVivo()){
        echo $zombie->atacar($planta) . " (le queda " . $planta->vida . ")<br>";
    }
    $turno++;
}

if($planta->estaVivo()){
    echo "<h3>Ganó Amador ".$planta->nombre . " (sa quedao con " . $planta->vida . ")</h3>";
}else{
    echo "<h3>Ganaron los veganos ".$zombie->nombre . " (sa quedao con " . $zombie->vida . ")</h3>";
}