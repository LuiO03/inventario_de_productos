<?php
/* Cargar automáticamente todos los helpers del directorio "helpers"

$helperFiles = glob('helpers/*.php');

foreach ($helperFiles as $file) {
    require_once $file;
}*/

// core/autoload.php

// Ruta absoluta para evitar problemas de ejecución desde otros directorios
$helpersPath = __DIR__ . '/../helpers/';

$helperFiles = [
    'AuthHelper.php',
    'PermisoHelper.php',
    'EntidadHelper.php',
    'FechaHelper.php',
    'AuditoriaHelper.php',
    'LayoutHelper.php',
    'ValidationHelper.php',
    'FlashHelper.php',
    'TextoHelper.php',
];

foreach ($helperFiles as $file) {
    $filePath = $helpersPath . $file;
    if (file_exists($filePath)) {
        require_once $filePath;
    } else {
        error_log("⚠️ No se encontró helper: $filePath");
    }
}
