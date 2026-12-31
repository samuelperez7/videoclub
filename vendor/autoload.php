<?php
// PHP llama a esta función cada vez que se usa una clase que todavía no está cargada.
// Recibe el nombre completo, por ejemplo: Dwes\ProyectoVideoclub\Cliente
spl_autoload_register(function ($nombreClase) {
    // Los namespaces usan \ y las rutas usan /, así que cambiamos las barras
    $ruta = __DIR__ . "/../app/" . str_replace("\\", "/", $nombreClase) . ".php";

    // Resultado: app/Dwes/ProyectoVideoclub/Cliente.php
    if (file_exists($ruta)) {
        include_once $ruta;
    }
});
