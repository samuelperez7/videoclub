<?php
namespace Dwes\ProyectoVideoclub;

include_once "Soporte.php";

//Creo la clase Juego que hereda de Soporte
class Juego extends Soporte {

    public string $consola;
    private int $minNumJugadores;
    private int $maxNumJugadores;

    public function __construct(
        string $titulo,
        int $numero,
        float $precio,
        string $consola,
        int $minNumJugadores,
        int $maxNumJugadores
    ) {
        parent::__construct($titulo, $numero, $precio);
        $this->consola = $consola;
        $this->minNumJugadores = $minNumJugadores;
        $this->maxNumJugadores = $maxNumJugadores;
    }

    public function muestraJugadoresPosibles() {
        // Si el numero maximo de jugadores es igual que el minimo es solo para un jugador
        if ($this->minNumJugadores === 1 && $this->maxNumJugadores === 1) {
            echo "<br>Para un jugador";
            // Si pide un numero minimo de jugadores que es el 1 , se muestra el maximo de jugadores que se puede jugar
        } else if ($this->minNumJugadores === $this->maxNumJugadores) {
            echo "<br>Para {$this->maxNumJugadores} jugadores";

            //Sino muestra de cuantos jugadores es el minimo y cual es el maximo
        } else {
            echo "<br>De {$this->minNumJugadores} a {$this->maxNumJugadores} jugadores";
        }
    }

    public function muestraResumen():void {
        echo "<br>Juego para: {$this->consola}";
        parent::muestraResumen();
        $this->muestraJugadoresPosibles();
    }
}

?>