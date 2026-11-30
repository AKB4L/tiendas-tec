<?php

require_once __DIR__ . '/../datos/conectar.php';
require_once __DIR__ . '/../modelos/Producto.php';
require_once __DIR__ . '/ProductoNoEncontradoException.php';

// Mismo contrato que RepositorioProductos (JSON), pero lee de MariaDB.
class RepositorioProductosBD
{
    const CONSULTA = 'SELECT p.id, p.nombre, c.nombre AS categoria, p.precio, p.descripcion, p.stock
        FROM productos p
        INNER JOIN categorias c ON c.id = p.categoria_id';

    private $conexion;

    public function __construct($conexion = null)
    {
        $this->conexion = $conexion;
    }

    private function conexion()
    {
        if ($this->conexion === null) {
            $this->conexion = conectar();
        }

        return $this->conexion;
    }

    // Devuelve los registros como arreglos asociativos.
    public function leer()
    {
        return $this->conexion()->query(self::CONSULTA . ' ORDER BY p.id')->fetchAll();
    }

    // Convierte los registros en objetos Producto con los tipos correctos.
    public function convertir($registros)
    {
        $productos = array();

        foreach ($registros as $registro) {
            $registro['id'] = (int) $registro['id'];
            $registro['precio'] = (float) $registro['precio'];
            $registro['stock'] = (int) $registro['stock'];
            $productos[] = Producto::desdeArreglo($registro);
        }

        return $productos;
    }

    public function todos()
    {
        return $this->convertir($this->leer());
    }

    // Si el id no existe, lanza una excepción en lugar de devolver null.
    public function buscarPorId($id)
    {
        $consulta = $this->conexion()->prepare(self::CONSULTA . ' WHERE p.id = :id');
        $consulta->execute(array(':id' => (int) $id));
        $registro = $consulta->fetch();

        if ($registro === false) {
            throw new ProductoNoEncontradoException('No existe un producto con el id ' . $id);
        }

        $productos = $this->convertir(array($registro));

        return $productos[0];
    }
}
