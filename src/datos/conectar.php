<?php

require_once __DIR__ . '/AccesoDatosExcepcion.php';

// Devuelve un objeto PDO conectado a la base de datos del proyecto.
// Cualquier falla se reporta como AccesoDatosExcepcion.
function conectar()
{
    $rutaConfig = __DIR__ . '/../config/conexion.php';

    if (!is_readable($rutaConfig)) {
        throw new AccesoDatosExcepcion('Falta el archivo de conexión: ' . $rutaConfig);
    }

    $config = require $rutaConfig;

    $dsn = 'mysql:host=' . $config['host']
        . ';port=' . $config['puerto']
        . ';dbname=' . $config['base']
        . ';charset=utf8mb4';

    try {
        return new PDO($dsn, $config['usuario'], $config['clave'], array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ));
    } catch (PDOException $e) {
        throw new AccesoDatosExcepcion('No se pudo conectar a la base de datos: ' . $e->getMessage(), 0, $e);
    }
}
