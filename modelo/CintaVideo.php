<?php
namespace Dwes\ProyectoVideoclub;

include_once "Soporte.php";
class CintaVideo extends Soporte {
    private int $duracion;

    // Constructor
    public function __construct(string $titulo, int $numero, float $precio, int $duracion) {
        parent::__construct($titulo, $numero, $precio);
        $this->duracion = $duracion;
    }

    // Sobrescribimos muestraResumen()
    public function muestraResumen():void {
        echo "<br>Película en VHS:";
        parent::muestraResumen();
        echo "<br>Duración: {$this->duracion} minutos";
    }
}
?>
