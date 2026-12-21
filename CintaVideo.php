<?php
include_once "Soporte.php";
class CintaVideo extends Soporte {
    private $duracion;

    // Constructor
    public function __construct($titulo, $numero, $precio, $duracion) {
        parent::__construct($titulo, $numero, $precio);
        $this->duracion = $duracion;
    }

    // Sobrescribimos muestraResumen()
    public function muestraResumen() {

        parent::muestraResumen();

        echo "<br>Duración: " . $this->duracion . " minutos";
    }
}
?>
