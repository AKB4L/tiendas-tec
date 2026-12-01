<?php
require_once __DIR__ . '/../src/vistas/funciones.php';

$destacados = array();
$errorServicio = false;

try {
    $destacados = array_slice(crearDAO()->obtenerTodos(), 0, 3);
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
    <title>Mi tienda | Tecnología para ti</title>
    <link rel="stylesheet" href="css/estilos.css?v=8">
  </head>
  <body>
    <aside class="site-header">
      <div class="sidebar-inner">
        <p class="brand"><a href="index.php">Mi tienda <span>Zeus</span></a></p>
        <nav class="site-nav" aria-label="Navegación principal">
          <ul>
            <li><a href="index.php" aria-current="page">Inicio</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="contacto.php">Contacto</a></li>
          </ul>
        </nav>
      </div>
    </aside>
    <main class="container">
      <section class="hero">
        <p class="eyebrow">Tecnología para tu espacio</p>
        <h1>Mejora tu setup con Mi tienda Zeus</h1>
        <p>Encuentra periféricos y accesorios para trabajar, jugar y disfrutar cada día.</p>
        <a class="button button--primary" href="productos.php">Explorar productos</a>
      </section>
      <section aria-labelledby="destacados-titulo">
        <div class="section-heading">
          <h2 id="destacados-titulo">Productos destacados</h2>
          <a class="button button--outline" href="productos.php">Ver catálogo completo</a>
        </div>
        <?php if ($errorServicio): ?>
          <?php echo avisoServicioNoDisponible(); ?>
        <?php elseif (count($destacados) === 0): ?>
          <?php echo avisoNoEncontrado('Todavía no hay productos destacados'); ?>
        <?php else: ?>
          <div class="product-grid">
            <?php foreach ($destacados as $producto): ?>
              <?php echo tarjetaItem($producto, 3); ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </main>
    <footer class="site-footer">
      <div class="container">
        <p>&copy; 2024 Mi Tienda. Todos los derechos reservados.</p>
      </div>
    </footer>
  </body>
</html>
