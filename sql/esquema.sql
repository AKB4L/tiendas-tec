SET NAMES utf8mb4;

INSERT INTO categorias (id, nombre, descripcion) VALUES
(1, 'periferico', 'Periféricos para computadora'),
(2, 'accesorio', 'Accesorios y cables');

INSERT INTO productos (id, nombre, categoria_id, precio, descripcion, stock) VALUES
(1, 'mouse', 1, 29.99, 'mouse gamer', 10),
(2, 'teclado', 1, 19.99, 'teclado gamer', 5),
(3, 'monitor', 1, 39.99, 'monitor gamer', 8),
(4, 'bocinas', 1, 59.99, 'bocinas gamer', 3),
(5, 'audífonos', 1, 79.99, 'audífonos gamer', 2),
(6, 'mousepad', 2, 9.99, 'mousepad extendido', 0),
(7, 'cable hdmi', 2, 7.99, 'cable hdmi de 2 metros', 12);
