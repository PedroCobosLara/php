<?php

// CLASE Personaje:el molde con el que creamos los personajes de nuestro juego.
// En este fichero SOLO se define la clase (que usaremos en jueguito.php)

class Personaje {
    // PROPIEDADES: los datos que tendrá cada personaje
    public string $nombre;
    public int $vida;
    public int $ataque;

    // CONSTANTE DE CLASE: un valor fijo que es igual para todos los personajes
    const VIDA_MAXIMA = 100;

    // CONSTRUCTOR: mrtodo para crear personajes y se ejecuta directamente al usar la palabra new
    public function __construct($nombre, $ataque) {
        
        $this->nombre = $nombre;
        $this->ataque = $ataque;
        $this->vida = self::VIDA_MAXIMA;
    }

    // MÉTODO que devuelve un valor
    public function estaVivo(){
        return $this->vida > 0;
    }

    // MÉTODO que cambia una propiedad del propio objeto
    public function recibirOstia($danio){
        $this->vida = $this->vida - $danio;
        if ($this->vida < 0) $this->vida = 0;
    }

    public function atacar($enemigo){

        $daño = rand(1,$this->ataque);
        $enemigo->recibirOstia($daño);
        return $this->nombre . " golpea a " . $enemigo->nombre . " y le quita " . $daño . " se queda con " . $enemigo->vida;
    }

}

?>