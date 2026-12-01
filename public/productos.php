<?php
require_once __DIR__ . '/../src/vistas/funciones.php';

$busqueda = (isset($_GET['q']) && is_string($_GET['q'])) ? trim($_GET['q']) : '';
$categoriaElegida = (isset($_GET['categoria']) && is_string($_GET['categoria'])) ? $_GET['categoria'] : '';

$visibles = array();
$categorias = array();
$errorServicio = false;

try {
    $dao = crearDAO();
    $todos = $dao->obtenerTodos();
    $categorias = categoriasDisponibles($todos);
    $encontrados = ($busqueda !== '') ? $dao->buscarPorNombre($busqueda) : $todos;
    $visibles = filtrarPorCategoria($encontrados, $categoriaElegida);
} catch (AccesoDatosExcepcion $e) {
    $errorServicio = true;
    http_response_code(503);
    error_log($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Productos | Mi tienda Zeus</title>
    <link rel="stylesheet" href="css/estilos.css?v=8">
  </head>
  <body>
    <aside class="site-header">
      <div class="sidebar-inner">
        <p class="brand"><a href="index.php">Mi tienda <span>Zeus</span></a></p>
        <nav class="site-nav" aria-label="Navegación principal">
          <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="productos.php" aria-current="page">Productos</a></li>
            <li><a href="contacto.php">Contacto</a></li>
          </ul>
        </nav>
      </div>
    </aside>
    <main class="container">
      <section class="page-heading">
        <p class="eyebrow">Encuentra lo que necesitas</p>
        <h1>Catálogo de productos</h1>
        <p>Explora nuestros productos y elige el complemento perfecto para tu setup.</p>
        <a class="button button--primary" href="agregar_producto.php">Agregar producto</a>
      </section>
      <?php if ($errorServicio): ?>
        <?php echo avisoServicioNoDisponible(); ?>
      <?php else: ?>
        <form class="buscador" action="productos.php" method="get" role="search">
          <div>
            <label for="q">Buscar por nombre</label>
            <input type="search" id="q" name="q" value="<?php echo escapar($busqueda); ?>" maxlength="60">
          </div>
          <?php if ($categoriaElegida !== ''): ?>
            <input type="hidden" name="categoria" value="<?php echo escapar($categoriaElegida); ?>">
          <?php endif; ?>
          <button class="button button--primary" type="submit">Buscar</button>
        </form>
        <nav class="filter-bar" aria-label="Filtrar por categoría">
          <a class="button <?php echo $categoriaElegida === '' ? 'button--primary' : 'button--outline'; ?>"
             href="productos.php"<?php echo $categoriaElegida === '' ? ' aria-current="true"' : ''; ?>>Todas</a>
          <?php foreach ($categorias as $categoria): ?>
            <?php $activa = ($categoria === $categoriaElegida); ?>
            <a class="button <?php echo $activa ? 'button--primary' : 'button--outline'; ?>"
               href="productos.php?categoria=<?php echo urlencode($categoria); ?>"<?php echo $activa ? ' aria-current="true"' : ''; ?>><?php echo escapar(nombreCategoria($categoria)); ?></a>
          <?php endforeach; ?>
        </nav>
        <?php if (count($visibles) === 0): ?>
          <?php echo avisoNoEncontrado('No encontramos productos con esos criterios'); ?>
        <?php else: ?>
          <section class="product-grid" aria-label="Productos disponibles">
            <?php foreach ($visibles as $producto): ?>
              <?php echo tarjetaItem($producto, 2); ?>
            <?php endforeach; ?>
          </section>
        <?php endif; ?>
      <?php endif; ?>
    </main>
    <footer class="site-footer">
      <div class="container">
        <p>&copy; 2024 Mi Tienda. Todos los derechos reservados.</p>
      </div>
    </footer>
  </body>
</html>
