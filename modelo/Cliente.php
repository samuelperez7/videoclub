<?php
require_once 'Soporte.php';
require_once 'Dvd.php';
require_once 'Juego.php';
require_once 'CintaVideo.php';

class Cliente {
    public string $nombre;
    private int $numero;
    private array $soportesAlquilados;
    private int $numSoportesAlquilados;
    private int $maxAlquilerConcurrente;

    public function __construct(string $nombre, int $numero, int $maxAlquilerConcurrente = 3) {
        $this->nombre = $nombre;
        $this->numero = $numero;
        $this->maxAlquilerConcurrente = $maxAlquilerConcurrente;
    }

    // Getters y setters
    public function getNumero():int {
        return $this->numero;
    }
    public function setNumero(int $numero):void {
        $this->numero = $numero;
    }
    public function getNumSoportesAlquilados():int {
        return $this->numSoportesAlquilados;
    }

    // Metodos
    public function muestraResumen():string {
        return $this->nombre." - ".count($this->soportesAlquilados);
    }
    public function tieneAlquilado(Soporte $s):bool {
        foreach ($this->soportesAlquilados as $soporteAlquilado) {
            if ($s === $soporteAlquilado) {
                return true;
            }; 
        }
        return false;
    }
    public function alquilar(Soporte $s):bool {
        if (!in_array($s,$this->soportesAlquilados, true)) {
            if(count($this->soportesAlquilados)<$this->maxAlquilerConcurrente) {
                $this->soportesAlquilados[] = $s;
                $this->numSoportesAlquilados++;
                echo 'Soporte alquilado con exito.';
                return true;
            } else {
                echo 'Error: Has superado el cupo de alquileres concurrentes.';
                return false;
            }
        } else {
            echo 'Error: El soporte ya esta siendo alquilado';
            return false;
        }
    }

    public function devolver(int $numSoporte):bool {
       foreach ($this->soportesAlquilados as $s) {
            if ($s->getNumero === $numSoporte) {
                array_splice($this->soportesAlquilados, )
            }
       }
    }


}