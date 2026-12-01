<?php

require_once __DIR__ . '/conectar.php';
require_once __DIR__ . '/AccesoDatosExcepcion.php';
require_once __DIR__ . '/../modelos/Producto.php';
require_once __DIR__ . '/../repositorio/ProductoNoEncontradoException.php';

// DAO (Data Access Object): es la única clase que sabe cómo se leen los productos de la base.
class ProductoDAO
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

    // Ejecuta una consulta preparada. Los valores siempre viajan como parámetros, nunca dentro del SQL.
    protected function ejecutar($sql, $parametros = array())
    {
        try {
            $consulta = $this->conexion()->prepare($sql);
            $consulta->execute($parametros);

            return $consulta;
        } catch (PDOException $e) {
            throw new AccesoDatosExcepcion('Error al consultar la base de datos: ' . $e->getMessage(), 0, $e);
        }
    }

    // Convierte registros (arreglos) en objetos Producto con los tipos correctos.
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

    public function obtenerTodos()
    {
        $registros = $this->ejecutar(self::CONSULTA . ' ORDER BY p.id')->fetchAll();

        return $this->convertir($registros);
    }

    // Si el id no existe, lanza ProductoNoEncontradoException (una OutOfBoundsException).
    public function buscarPorId($id)
    {
        $registro = $this->ejecutar(self::CONSULTA . ' WHERE p.id = :id', array(':id' => (int) $id))->fetch();

        if ($registro === false) {
            throw new ProductoNoEncontradoException('No existe un producto con el id ' . $id);
        }

        $productos = $this->convertir(array($registro));

        return $productos[0];
    }

    // Busca productos cuyo nombre contenga el texto (puede ser una parte del nombre).
    public function buscarPorNombre($texto)
    {
        $patron = '%' . addcslashes((string) $texto, '%_\\') . '%';
        $registros = $this->ejecutar(
            self::CONSULTA . ' WHERE p.nombre LIKE :texto ORDER BY p.id',
            array(':texto' => $patron)
        )->fetchAll();

        return $this->convertir($registros);
    }
}
