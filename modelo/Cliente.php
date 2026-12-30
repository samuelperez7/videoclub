<?php
require_once 'Soporte.php';
require_once 'Dvd.php';
require_once 'Juego.php';
require_once 'CintaVideo.php';

class Cliente
{
    public string $nombre;
    private int $numero;
    private array $soportesAlquilados = [];
    private int $numSoportesAlquilados = 0;
    private int $maxAlquilerConcurrente;

    public function __construct(string $nombre, int $numero, int $maxAlquilerConcurrente = 3)
    {
        $this->nombre = $nombre;
        $this->numero = $numero;
        $this->maxAlquilerConcurrente = $maxAlquilerConcurrente;
    }

    // Getters y setters
    public function getNumero(): int
    {
        return $this->numero;
    }
    public function setNumero(int $numero): void
    {
        $this->numero = $numero;
    }
    public function getNumSoportesAlquilados(): int
    {
        return $this->numSoportesAlquilados;
    }

    // Metodos
    // Devuelve el propio cliente ($this) para poder encadenar llamadas
    public function alquilar(Soporte $s): self
    {
        if (!in_array($s, $this->soportesAlquilados, true)) {
            if (count($this->soportesAlquilados) < $this->maxAlquilerConcurrente) {
                $this->soportesAlquilados[] = $s;
                $this->numSoportesAlquilados++;
                echo "<br><br>Alquilado soporte a: {$this->nombre}";
                $s->muestraResumen();
            } else {
                echo "<br><br>Este cliente tiene " . count($this->soportesAlquilados) . " elementos alquilados. No puede alquilar más en este videoclub hasta que no devuelva algo";
            }
        } else {
            echo "<br><br>El cliente ya tiene alquilado el soporte {$s->titulo}";
        }
        return $this;
    }

    public function tieneAlquilado(Soporte $s): bool
    {
        foreach ($this->soportesAlquilados as $soporteAlquilado) {
            if ($s === $soporteAlquilado) {
                return true;
            }
        }
        return false;
    }

    public function devolver(int $numSoporte): bool
    {
        if (count($this->soportesAlquilados) === 0) {
            echo "<br><br>Este cliente no tiene alquilado ningún elemento";
            return false;
        }

        for ($i = 0; $i < count($this->soportesAlquilados); $i++) {
            if ($this->soportesAlquilados[$i]->getNumero() === $numSoporte) {
                array_splice($this->soportesAlquilados, $i, 1);
                echo "<br><br>Soporte devuelto correctamente.";
                return true;
            }
        }
        echo "<br><br>No se ha podido encontrar el soporte en los alquileres de este cliente.";
        return false;
    }

    public function listaAlquileres(): void
    {
        $total = count($this->soportesAlquilados);
        echo "<br><br>El cliente {$this->nombre} tiene {$total} soportes alquilados";

        if ($total === 0) {
            return;
        }

        foreach ($this->soportesAlquilados as $soporte) {
            echo "<br>";
            $soporte->muestraResumen();
        }
    }

    public function muestraResumen(): void
    {
        echo "<br>Cliente {$this->numero}: {$this->nombre}<br>Alquileres actuales: " . count($this->soportesAlquilados);
    }

}