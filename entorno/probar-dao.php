<?php

// Pruebas de la capa de acceso a datos.
// Se ejecuta desde la raíz del proyecto:  php entorno/probar-dao.php
require_once __DIR__ . '/../src/datos/ProductoDAO.php';

$fallos = 0;

function comprobar($nombre, $prueba)
{
    global $fallos;

    $detalle = '';

    try {
        $ok = ($prueba() === true);
    } catch (Throwable $e) {
        $ok = false;
        $detalle = ' (' . get_class($e) . ': ' . $e->getMessage() . ')';
    }

    if (!$ok) {
        $fallos++;
    }

    echo ($ok ? '[OK]    ' : '[FALLO] ') . $nombre . $detalle . PHP_EOL;
}

$dao = new ProductoDAO();

comprobar('conectar() devuelve un PDO', function () {
    return conectar() instanceof PDO;
});

comprobar('obtenerTodos() devuelve al menos un producto', function () use ($dao) {
    return count($dao->obtenerTodos()) > 0;
});

comprobar('obtenerTodos() devuelve objetos Producto', function () use ($dao) {
    foreach ($dao->obtenerTodos() as $producto) {
        if (!($producto instanceof Producto)) {
            return false;
        }
    }

    return true;
});

comprobar('buscarPorId() encuentra un producto que existe', function () use ($dao) {
    $todos = $dao->obtenerTodos();
    $producto = $dao->buscarPorId($todos[0]->getId());

    return $producto->getId() === $todos[0]->getId();
});

comprobar('buscarPorId() lanza OutOfBoundsException si no existe', function () use ($dao) {
    try {
        $dao->buscarPorId(999999);
    } catch (OutOfBoundsException $e) {
        return true;
    }

    return false;
});

comprobar('buscarPorNombre() encuentra "mouse"', function () use ($dao) {
    return count($dao->buscarPorNombre('mouse')) > 0;
});

comprobar('buscarPorNombre() trata el texto como texto, no como SQL', function () use ($dao) {
    return count($dao->buscarPorNombre("' OR '1'='1")) === 0;
});

comprobar('una consulta inválida lanza AccesoDatosExcepcion', function () {
    $malo = new class extends ProductoDAO {
        public function fallar()
        {
            return $this->ejecutar('SELECT * FROM tabla_que_no_existe');
        }
    };

    try {
        $malo->fallar();
    } catch (AccesoDatosExcepcion $e) {
        return true;
    }

    return false;
});

echo PHP_EOL . ($fallos === 0 ? 'Todas las pruebas pasaron.' : $fallos . ' prueba(s) fallaron.') . PHP_EOL;
exit($fallos === 0 ? 0 : 1);
