<?php

// Devuelve un objeto PDO conectado a la base de datos del proyecto.
function conectar()
{
    $rutaConfig = __DIR__ . '/../config/conexion.php';

    if (!is_readable($rutaConfig)) {
        throw new RuntimeException('Falta el archivo de conexión: ' . $rutaConfig);
    }

    $config = require $rutaConfig;

    $dsn = 'mysql:host=' . $config['host']
        . ';port=' . $config['puerto']
        . ';dbname=' . $config['base']
        . ';charset=utf8mb4';

    return new PDO($dsn, $config['usuario'], $config['clave'], array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ));
}
