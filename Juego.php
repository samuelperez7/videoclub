<?php
include_once "Soporte.php";

//Creo la clase Juego que hereda de Soporte
class Juego extends Soporte {

    private string $consola;
    private int $minNumJugadores;
    private int $maxNumJugadores;

    public function __construct($titulo, $numero, $precio, $consola, $minNumJugadores, $maxNumJugadores) {
        parent::__construct($titulo, $numero, $precio);
        $this->consola = $consola;
        $this->minNumJugadores = $minNumJugadores;
        $this->maxNumJugadores = $maxNumJugadores;
    }

    public function muestraJugadoresPosibles() {
        // Si el numero maximo de jugadores es igual que el minimo es solo para un jugador
        if ($this->minNumJugadores == $this->maxNumJugadores) {
            echo "Para un jugador";
            // Si pide un numero minimo de jugadores que es el 1 , se muestra el maximo de jugadores que se puede jugar
        } else if ($this->minNumJugadores == 1) {
            echo "Para " . $this->maxNumJugadores . " jugadores";

            //Sino muestra de cuantos jugadores es el minimo y cual es el maximo
        } else {
            echo "De " . $this->minNumJugadores . " a " . $this->maxNumJugadores . " jugadores";
        }
    }

    public function muestraResumen() {
        parent::muestraResumen();
        echo "<br>Consola: " . $this->consola;
        echo "<br>Jugadores: ";
        $this->muestraJugadoresPosibles();
    }
}

?>