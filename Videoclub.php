<?php
include "Soporte.php";
class VideoClub{
    private string $nombre;

    //Es un array de Soporte
    private array $productos = [];

    public function agregar(string $item): void{
        $this->productos[] = $item;
    }

  //Es un array de Cliente
    private array $socios = [];

    public function agregarSocios(string $itemSocios): void{
        $this->socios[] = $itemSocios;
    }



    }

  





?>
