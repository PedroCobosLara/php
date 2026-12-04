<?php

require "personaje.php";

// Vamos a crear dos bichos

$apisonaflor = new Personaje("Apisonaflor", 60);
$zombi = new Personaje("Zombie Puerta", 50);

echo "<h2>Los luchadores de hoy</h2>";
echo $zombi->nombre . ": vida " . $zombi->vida . " / daño: " . $zombi->ataque;
echo $apisonaflor->nombre . ": vida " . $apisonaflor->vida . " / daño: " . $apisonaflor->ataque;

// Vamos a cambiar una propiedad de algún bivho
// a nuestro zombi le ha dado una mentirosa y ahora pega mas lento, por tanto su ataque baja

$zombi->ataque = 45;
echo $zombi->nombre . " sa quedao ralentizado y por tanto su ataque ha disminuido a " . $zombi->ataque . "<br>";

echo "Todos los bichos empiezan con ". Personaje::VIDA_MAXIMA . " de vida <br>";

echo "<h2>EMPIEZA LA VAINA</h2>";

$contador = 0;

do{
    
    $contador++;

    $apisonaflor->atacar($zombi);
    echo "<p>Hostia numero " . $contador . " de " . $apisonaflor->nombre . "</p>";
    echo $zombi->vida;

    if (!($zombi->estaVivo())) echo "Gana " . $apisonaflor->nombre . "en la ronda " . $contador;

    $zombi->atacar($apisonaflor);
    echo "<p>Hostia numero" . $contador . " de " . $apisonaflor->nombre . "</p>";
    echo $zombi->vida;

    if (!($apisonaflor->estaVivo())) echo "Gana " . $zombi->nombre . "en la ronda " . $contador;


} while($apisonaflor->estaVivo() && $zombi->estaVivo());