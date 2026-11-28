-- ==========================================================================
--  MAKEUP SHOP - Base de datos (12 tablas)
--  Sistema de ventas de productos de maquillaje (PHP + MVC)
--
--  Usuarios de prueba:
--     admin@makeup.com      /  Admin123
--     vendedor@makeup.com   /  Vendedor123
--
--  IMPORTANTE: este script BORRA y vuelve a crear las tablas.
-- ==========================================================================
CREATE DATABASE IF NOT EXISTS makeup_shop_cloud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE makeup_shop_cloud;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS bitacora, movimientos_stock, detalle_ventas, ventas, detalle_pedidos, pedidos,
                     metodos_pago, clientes, productos, proveedores, categorias, usuarios;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Usuarios del sistema (administradores y vendedores)
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol ENUM('admin','vendedor') NOT NULL DEFAULT 'vendedor',
  estado TINYINT NOT NULL DEFAULT 1,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Categorías de productos
CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  estado TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- 3. Proveedores
CREATE TABLE proveedores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  ruc VARCHAR(11),
  telefono VARCHAR(20),
  email VARCHAR(100),
  direccion VARCHAR(200),
  estado TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- 4. Productos
CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  proveedor_id INT NULL,
  nombre VARCHAR(120) NOT NULL,
  marca VARCHAR(80),
  descripcion TEXT,
  precio DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  imagen VARCHAR(255),
  estado TINYINT NOT NULL DEFAULT 1,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id),
  FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
) ENGINE=InnoDB;

-- 5. Clientes
CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  documento VARCHAR(20),
  telefono VARCHAR(20),
  email VARCHAR(100),
  direccion VARCHAR(200),
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 6. Métodos de pago
CREATE TABLE metodos_pago (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  descripcion VARCHAR(200),
  estado TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- 7. Pedidos (hechos desde la tienda online)
CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  metodo_pago_id INT NOT NULL,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  estado ENUM('pendiente','confirmado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  direccion_entrega VARCHAR(255),
  notas VARCHAR(255),
  total DECIMAL(10,2) NOT NULL,
  -- Pago con Yape: no_aplica | pendiente | por_verificar | verificado | rechazado
  pago_estado ENUM('no_aplica','pendiente','por_verificar','verificado','rechazado') NOT NULL DEFAULT 'no_aplica',
  pago_referencia VARCHAR(30) NULL,
  pago_comprobante VARCHAR(255) NULL,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id),
  FOREIGN KEY (metodo_pago_id) REFERENCES metodos_pago(id)
) ENGINE=InnoDB;

-- 8. Detalle de cada pedido
CREATE TABLE detalle_pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unitario DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
  FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

-- 9. Ventas (del panel o generadas al confirmar un pedido)
CREATE TABLE ventas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NULL,
  usuario_id INT NOT NULL,
  metodo_pago_id INT NOT NULL,
  pedido_id INT NULL,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  total DECIMAL(10,2) NOT NULL,
  estado ENUM('completada','anulada') NOT NULL DEFAULT 'completada',
  INDEX idx_ventas_fecha (fecha),
  FOREIGN KEY (cliente_id) REFERENCES clientes(id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  FOREIGN KEY (metodo_pago_id) REFERENCES metodos_pago(id),
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
) ENGINE=InnoDB;

-- 10. Detalle de cada venta
CREATE TABLE detalle_ventas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  venta_id INT NOT NULL,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unitario DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (venta_id) REFERENCES ventas(id),
  FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

-- 11. Movimientos de stock (kardex): entradas y salidas de inventario
CREATE TABLE movimientos_stock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  usuario_id INT NULL,
  tipo ENUM('entrada','salida') NOT NULL,
  cantidad INT NOT NULL,
  motivo VARCHAR(150),
  referencia VARCHAR(30) NULL,
  referencia_id INT NULL,
  stock_resultante INT NULL,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (producto_id) REFERENCES productos(id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- 12. Bitácora: registro de las acciones importantes del sistema
CREATE TABLE bitacora (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NULL,
  accion VARCHAR(50) NOT NULL,
  detalle VARCHAR(255),
  ip VARCHAR(45),
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ==========================================================================
--  DATOS DE EJEMPLO
-- ==========================================================================

INSERT INTO usuarios (nombre, email, password, rol) VALUES
  ('Administrador', 'admin@makeup.com', '$2y$12$8iOm.FkJLWkfvM3f4AjBveUjwYulT/EHvFY/hdtfm91RKs1i5OL/.', 'admin'),
  ('Vendedora Demo', 'vendedor@makeup.com', '$2y$12$DP5gWryuhgiU2ALVfZUDye1bK0xx6ad2z9iVI.mCziNBqeuCrYCEW', 'vendedor');

INSERT INTO categorias (nombre) VALUES ('Labiales'), ('Rostro'), ('Ojos'), ('Skincare');

INSERT INTO proveedores (nombre, ruc, telefono, email, direccion) VALUES
  ('Distribuidora Belleza Perú SAC', '20123456789', '054-221100', 'ventas@bellezaperu.pe', 'Av. Ejército 450, Arequipa'),
  ('Importaciones Glamour EIRL', '20456789123', '054-334455', 'contacto@glamour.pe', 'Calle Mercaderes 210, Arequipa'),
  ('Dermocosméticos del Sur SAC', '20987654321', '054-556677', 'pedidos@dermosur.pe', 'Av. Dolores 780, Arequipa');

INSERT INTO productos (categoria_id, proveedor_id, nombre, marca, descripcion, precio, stock) VALUES
  (1, 1, 'Labial Mate Rojo', 'Maybelline', 'Labial de larga duración con acabado mate.', 25.90, 34),
  (1, 2, 'Labial Cremoso Nude', 'Ruby Rose', 'Color nude cremoso e hidratante.', 18.50, 8),
  (1, 2, 'Gloss Brillante Cereza', 'Vogue', 'Brillo intenso con aroma a cereza.', 15.00, 26),
  (2, 1, 'Base Líquida Natural', 'L''Oréal', 'Cobertura media, acabado natural.', 49.90, 22),
  (2, 1, 'Corrector de Ojeras', 'Maybelline', 'Disimula ojeras y marcas.', 29.90, 18),
  (2, 2, 'Polvo Compacto Matificante', 'Ruby Rose', 'Controla el brillo por horas.', 24.00, 20),
  (3, 2, 'Paleta de Sombras 12 tonos', 'Ruby Rose', 'Tonos neutros y brillantes.', 35.00, 15),
  (3, 2, 'Delineador Líquido Negro', 'Vogue', 'Punta fina, resistente al agua.', 14.50, 30),
  (3, 1, 'Máscara de Pestañas Volumen', 'L''Oréal', 'Volumen y definición sin grumos.', 32.00, 21),
  (4, 3, 'Crema Hidratante Facial', 'Nivea', 'Hidratación diaria para todo tipo de piel.', 22.50, 25),
  (4, 3, 'Protector Solar FPS 50', 'Eucerin', 'Protección alta, textura ligera.', 59.00, 5),
  (4, 3, 'Agua Micelar 400 ml', 'Garnier', 'Desmaquilla y limpia sin enjuagar.', 27.90, 19);

INSERT INTO clientes (nombre, documento, telefono, email, direccion) VALUES
  ('María Quispe', '45678912', '987654321', 'maria.quispe@correo.com', 'Calle Bolívar 120, Arequipa'),
  ('Lucía Mamani', '70123456', '912345678', 'lucia.mamani@correo.com', 'Av. Mariscal Castilla 350, Mollendo'),
  ('Carla Flores', '72345678', '934567812', 'carla.flores@correo.com', 'Urb. Los Álamos B-12, Arequipa'),
  ('Andrea Rojas', '46781234', '956781234', 'andrea.rojas@correo.com', 'Calle Santa Catalina 88, Arequipa'),
  ('Sofía Condori', '73456789', '967812345', 'sofia.condori@correo.com', 'Av. Grau 540, Mollendo'),
  ('Valeria Huamán', '74561230', '978123456', 'valeria.huaman@correo.com', 'Calle Jerusalén 301, Arequipa');

INSERT INTO metodos_pago (nombre, descripcion) VALUES
  ('Efectivo', 'Pago en efectivo al recibir o en tienda.'),
  ('Yape', 'Pago con Yape al número de la tienda.'),
  ('Plin', 'Pago con Plin al número de la tienda.'),
  ('Tarjeta de crédito/débito', 'Pago con tarjeta Visa o Mastercard.'),
  ('Transferencia bancaria', 'Transferencia a la cuenta de la tienda.');

INSERT INTO pedidos (id, cliente_id, metodo_pago_id, fecha, estado, direccion_entrega, notas, total) VALUES
  (1, 2, 2, DATE_SUB(NOW(), INTERVAL 120 MINUTE), 'pendiente', 'Av. Mariscal Castilla 350, Mollendo', 'Llamar antes de llegar.', 86.80),
  (2, 4, 1, DATE_SUB(NOW(), INTERVAL 600 MINUTE), 'pendiente', 'Calle Santa Catalina 88, Arequipa', '', 78.30),
  (3, 3, 3, DATE_SUB(NOW(), INTERVAL 4320 MINUTE), 'confirmado', 'Urb. Los Álamos B-12, Arequipa', '', 79.80),
  (4, 5, 4, DATE_SUB(NOW(), INTERVAL 8640 MINUTE), 'cancelado', 'Av. Grau 540, Mollendo', 'Cliente desistió.', 64.00),
  (5, 6, 2, DATE_SUB(NOW(), INTERVAL 12960 MINUTE), 'entregado', 'Calle Jerusalén 301, Arequipa', '', 55.90);

-- Estado del pago Yape de los pedidos de ejemplo
UPDATE pedidos SET pago_estado = 'por_verificar', pago_referencia = '123456' WHERE id = 1;
UPDATE pedidos SET pago_estado = 'verificado',    pago_referencia = '654321' WHERE id = 5;

INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario, subtotal) VALUES
  (1, 1, 2, 25.90, 51.80),
  (1, 7, 1, 35.00, 35.00),
  (2, 10, 1, 22.50, 22.50),
  (2, 12, 2, 27.90, 55.80),
  (3, 4, 1, 49.90, 49.90),
  (3, 5, 1, 29.90, 29.90),
  (4, 9, 2, 32.00, 64.00),
  (5, 3, 2, 15.00, 30.00),
  (5, 1, 1, 25.90, 25.90);

INSERT INTO ventas (id, cliente_id, usuario_id, metodo_pago_id, pedido_id, fecha, total, estado) VALUES
  (1, 2, 2, 2, NULL, DATE_SUB(NOW(), INTERVAL 28719 MINUTE), 25.90, 'completada'),
  (2, 1, 1, 1, NULL, DATE_SUB(NOW(), INTERVAL 28403 MINUTE), 32.00, 'completada'),
  (3, NULL, 1, 1, NULL, DATE_SUB(NOW(), INTERVAL 20859 MINUTE), 64.00, 'completada'),
  (4, 4, 2, 1, NULL, DATE_SUB(NOW(), INTERVAL 18085 MINUTE), 150.60, 'completada'),
  (5, 3, 1, 1, NULL, DATE_SUB(NOW(), INTERVAL 13541 MINUTE), 207.70, 'completada'),
  (6, 6, 1, 2, 5, DATE_SUB(NOW(), INTERVAL 12930 MINUTE), 55.90, 'completada'),
  (7, 1, 1, 2, NULL, DATE_SUB(NOW(), INTERVAL 10335 MINUTE), 284.40, 'completada'),
  (8, 4, 2, 1, NULL, DATE_SUB(NOW(), INTERVAL 8838 MINUTE), 181.30, 'completada'),
  (9, 2, 2, 4, NULL, DATE_SUB(NOW(), INTERVAL 7151 MINUTE), 129.90, 'completada'),
  (10, 3, 1, 3, 3, DATE_SUB(NOW(), INTERVAL 4290 MINUTE), 79.80, 'completada'),
  (11, 6, 1, 3, NULL, DATE_SUB(NOW(), INTERVAL 4184 MINUTE), 123.00, 'completada'),
  (12, 2, 1, 3, NULL, DATE_SUB(NOW(), INTERVAL 2392 MINUTE), 169.90, 'completada'),
  (13, 3, 2, 1, NULL, DATE_SUB(NOW(), INTERVAL 2000 MINUTE), 59.80, 'anulada'),
  (14, 1, 1, 2, NULL, DATE_SUB(NOW(), INTERVAL 887 MINUTE), 165.70, 'completada'),
  (15, 4, 1, 3, NULL, DATE_SUB(NOW(), INTERVAL 762 MINUTE), 22.50, 'completada'),
  (16, 4, 2, 3, NULL, DATE_SUB(NOW(), INTERVAL 714 MINUTE), 49.90, 'completada'),
  (17, 2, 1, 1, NULL, DATE_SUB(NOW(), INTERVAL 679 MINUTE), 175.00, 'completada'),
  (18, 6, 1, 2, NULL, DATE_SUB(NOW(), INTERVAL 677 MINUTE), 135.70, 'completada'),
  (19, 3, 1, 2, NULL, DATE_SUB(NOW(), INTERVAL 481 MINUTE), 60.90, 'completada'),
  (20, 4, 2, 2, NULL, DATE_SUB(NOW(), INTERVAL 396 MINUTE), 77.70, 'completada'),
  (21, 2, 2, 2, NULL, DATE_SUB(NOW(), INTERVAL 354 MINUTE), 114.40, 'completada'),
  (22, 1, 1, 1, NULL, DATE_SUB(NOW(), INTERVAL 199 MINUTE), 239.30, 'completada'),
  (23, 2, 2, 1, NULL, DATE_SUB(NOW(), INTERVAL 126 MINUTE), 202.90, 'completada'),
  (24, 2, 2, 1, NULL, DATE_SUB(NOW(), INTERVAL 123 MINUTE), 77.70, 'completada'),
  (25, 4, 2, 1, NULL, DATE_SUB(NOW(), INTERVAL 96 MINUTE), 109.70, 'completada');

INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, precio_unitario, subtotal) VALUES
  (1, 1, 1, 25.90, 25.90),
  (2, 9, 1, 32.00, 32.00),
  (3, 9, 2, 32.00, 64.00),
  (4, 1, 3, 25.90, 77.70),
  (4, 3, 3, 15.00, 45.00),
  (4, 12, 1, 27.90, 27.90),
  (5, 11, 2, 59.00, 118.00),
  (5, 5, 3, 29.90, 89.70),
  (6, 3, 2, 15.00, 30.00),
  (6, 1, 1, 25.90, 25.90),
  (7, 3, 3, 15.00, 45.00),
  (7, 4, 3, 49.90, 149.70),
  (7, 5, 3, 29.90, 89.70),
  (8, 1, 7, 25.90, 181.30),
  (9, 4, 1, 49.90, 49.90),
  (9, 7, 1, 35.00, 35.00),
  (9, 10, 2, 22.50, 45.00),
  (10, 4, 1, 49.90, 49.90),
  (10, 5, 1, 29.90, 29.90),
  (11, 2, 3, 18.50, 55.50),
  (11, 10, 3, 22.50, 67.50),
  (12, 6, 1, 24.00, 24.00),
  (12, 11, 2, 59.00, 118.00),
  (12, 12, 1, 27.90, 27.90),
  (13, 5, 2, 29.90, 59.80),
  (14, 9, 2, 32.00, 64.00),
  (14, 1, 2, 25.90, 51.80),
  (14, 4, 1, 49.90, 49.90),
  (15, 10, 1, 22.50, 22.50),
  (16, 4, 1, 49.90, 49.90),
  (17, 2, 6, 18.50, 111.00),
  (17, 9, 2, 32.00, 64.00),
  (18, 3, 1, 15.00, 15.00),
  (18, 2, 2, 18.50, 37.00),
  (18, 12, 3, 27.90, 83.70),
  (19, 7, 1, 35.00, 35.00),
  (19, 1, 1, 25.90, 25.90),
  (20, 1, 3, 25.90, 77.70),
  (21, 1, 1, 25.90, 25.90),
  (21, 2, 1, 18.50, 18.50),
  (21, 7, 2, 35.00, 70.00),
  (22, 4, 2, 49.90, 99.80),
  (22, 10, 3, 22.50, 67.50),
  (22, 6, 3, 24.00, 72.00),
  (23, 11, 3, 59.00, 177.00),
  (23, 1, 1, 25.90, 25.90),
  (24, 1, 3, 25.90, 77.70),
  (25, 9, 1, 32.00, 32.00),
  (25, 1, 3, 25.90, 77.70);

INSERT INTO movimientos_stock (producto_id, usuario_id, tipo, cantidad, motivo, referencia, referencia_id, stock_resultante, fecha) VALUES
  (1, NULL, 'entrada', 60, 'Inventario inicial', NULL, NULL, 60, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (2, NULL, 'entrada', 20, 'Inventario inicial', NULL, NULL, 20, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (3, NULL, 'entrada', 35, 'Inventario inicial', NULL, NULL, 35, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (4, NULL, 'entrada', 31, 'Inventario inicial', NULL, NULL, 31, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (5, NULL, 'entrada', 25, 'Inventario inicial', NULL, NULL, 25, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (6, NULL, 'entrada', 24, 'Inventario inicial', NULL, NULL, 24, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (7, NULL, 'entrada', 19, 'Inventario inicial', NULL, NULL, 19, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (8, NULL, 'entrada', 30, 'Inventario inicial', NULL, NULL, 30, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (9, NULL, 'entrada', 29, 'Inventario inicial', NULL, NULL, 29, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (10, NULL, 'entrada', 34, 'Inventario inicial', NULL, NULL, 34, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (11, NULL, 'entrada', 12, 'Inventario inicial', NULL, NULL, 12, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (12, NULL, 'entrada', 24, 'Inventario inicial', NULL, NULL, 24, DATE_SUB(NOW(), INTERVAL 57600 MINUTE)),
  (1, 2, 'salida', 1, 'Venta N° 00001', 'venta', 1, 59, DATE_SUB(NOW(), INTERVAL 28719 MINUTE)),
  (9, 1, 'salida', 1, 'Venta N° 00002', 'venta', 2, 28, DATE_SUB(NOW(), INTERVAL 28403 MINUTE)),
  (9, 1, 'salida', 2, 'Venta N° 00003', 'venta', 3, 26, DATE_SUB(NOW(), INTERVAL 20859 MINUTE)),
  (1, 2, 'salida', 3, 'Venta N° 00004', 'venta', 4, 56, DATE_SUB(NOW(), INTERVAL 18085 MINUTE)),
  (3, 2, 'salida', 3, 'Venta N° 00004', 'venta', 4, 32, DATE_SUB(NOW(), INTERVAL 18085 MINUTE)),
  (12, 2, 'salida', 1, 'Venta N° 00004', 'venta', 4, 23, DATE_SUB(NOW(), INTERVAL 18085 MINUTE)),
  (11, 1, 'salida', 2, 'Venta N° 00005', 'venta', 5, 10, DATE_SUB(NOW(), INTERVAL 13541 MINUTE)),
  (5, 1, 'salida', 3, 'Venta N° 00005', 'venta', 5, 22, DATE_SUB(NOW(), INTERVAL 13541 MINUTE)),
  (3, 1, 'salida', 2, 'Venta N° 00006', 'venta', 6, 30, DATE_SUB(NOW(), INTERVAL 12930 MINUTE)),
  (1, 1, 'salida', 1, 'Venta N° 00006', 'venta', 6, 55, DATE_SUB(NOW(), INTERVAL 12930 MINUTE)),
  (3, 1, 'salida', 3, 'Venta N° 00007', 'venta', 7, 27, DATE_SUB(NOW(), INTERVAL 10335 MINUTE)),
  (4, 1, 'salida', 3, 'Venta N° 00007', 'venta', 7, 28, DATE_SUB(NOW(), INTERVAL 10335 MINUTE)),
  (5, 1, 'salida', 3, 'Venta N° 00007', 'venta', 7, 19, DATE_SUB(NOW(), INTERVAL 10335 MINUTE)),
  (1, 2, 'salida', 7, 'Venta N° 00008', 'venta', 8, 48, DATE_SUB(NOW(), INTERVAL 8838 MINUTE)),
  (4, 2, 'salida', 1, 'Venta N° 00009', 'venta', 9, 27, DATE_SUB(NOW(), INTERVAL 7151 MINUTE)),
  (7, 2, 'salida', 1, 'Venta N° 00009', 'venta', 9, 18, DATE_SUB(NOW(), INTERVAL 7151 MINUTE)),
  (10, 2, 'salida', 2, 'Venta N° 00009', 'venta', 9, 32, DATE_SUB(NOW(), INTERVAL 7151 MINUTE)),
  (4, 1, 'salida', 1, 'Venta N° 00010', 'venta', 10, 26, DATE_SUB(NOW(), INTERVAL 4290 MINUTE)),
  (5, 1, 'salida', 1, 'Venta N° 00010', 'venta', 10, 18, DATE_SUB(NOW(), INTERVAL 4290 MINUTE)),
  (2, 1, 'salida', 3, 'Venta N° 00011', 'venta', 11, 17, DATE_SUB(NOW(), INTERVAL 4184 MINUTE)),
  (10, 1, 'salida', 3, 'Venta N° 00011', 'venta', 11, 29, DATE_SUB(NOW(), INTERVAL 4184 MINUTE)),
  (6, 1, 'salida', 1, 'Venta N° 00012', 'venta', 12, 23, DATE_SUB(NOW(), INTERVAL 2392 MINUTE)),
  (11, 1, 'salida', 2, 'Venta N° 00012', 'venta', 12, 8, DATE_SUB(NOW(), INTERVAL 2392 MINUTE)),
  (12, 1, 'salida', 1, 'Venta N° 00012', 'venta', 12, 22, DATE_SUB(NOW(), INTERVAL 2392 MINUTE)),
  (9, 1, 'salida', 2, 'Venta N° 00014', 'venta', 14, 24, DATE_SUB(NOW(), INTERVAL 887 MINUTE)),
  (1, 1, 'salida', 2, 'Venta N° 00014', 'venta', 14, 46, DATE_SUB(NOW(), INTERVAL 887 MINUTE)),
  (4, 1, 'salida', 1, 'Venta N° 00014', 'venta', 14, 25, DATE_SUB(NOW(), INTERVAL 887 MINUTE)),
  (10, 1, 'salida', 1, 'Venta N° 00015', 'venta', 15, 28, DATE_SUB(NOW(), INTERVAL 762 MINUTE)),
  (4, 2, 'salida', 1, 'Venta N° 00016', 'venta', 16, 24, DATE_SUB(NOW(), INTERVAL 714 MINUTE)),
  (2, 1, 'salida', 6, 'Venta N° 00017', 'venta', 17, 11, DATE_SUB(NOW(), INTERVAL 679 MINUTE)),
  (9, 1, 'salida', 2, 'Venta N° 00017', 'venta', 17, 22, DATE_SUB(NOW(), INTERVAL 679 MINUTE)),
  (3, 1, 'salida', 1, 'Venta N° 00018', 'venta', 18, 26, DATE_SUB(NOW(), INTERVAL 677 MINUTE)),
  (2, 1, 'salida', 2, 'Venta N° 00018', 'venta', 18, 9, DATE_SUB(NOW(), INTERVAL 677 MINUTE)),
  (12, 1, 'salida', 3, 'Venta N° 00018', 'venta', 18, 19, DATE_SUB(NOW(), INTERVAL 677 MINUTE)),
  (7, 1, 'salida', 1, 'Venta N° 00019', 'venta', 19, 17, DATE_SUB(NOW(), INTERVAL 481 MINUTE)),
  (1, 1, 'salida', 1, 'Venta N° 00019', 'venta', 19, 45, DATE_SUB(NOW(), INTERVAL 481 MINUTE)),
  (1, 2, 'salida', 3, 'Venta N° 00020', 'venta', 20, 42, DATE_SUB(NOW(), INTERVAL 396 MINUTE)),
  (1, 2, 'salida', 1, 'Venta N° 00021', 'venta', 21, 41, DATE_SUB(NOW(), INTERVAL 354 MINUTE)),
  (2, 2, 'salida', 1, 'Venta N° 00021', 'venta', 21, 8, DATE_SUB(NOW(), INTERVAL 354 MINUTE)),
  (7, 2, 'salida', 2, 'Venta N° 00021', 'venta', 21, 15, DATE_SUB(NOW(), INTERVAL 354 MINUTE)),
  (4, 1, 'salida', 2, 'Venta N° 00022', 'venta', 22, 22, DATE_SUB(NOW(), INTERVAL 199 MINUTE)),
  (10, 1, 'salida', 3, 'Venta N° 00022', 'venta', 22, 25, DATE_SUB(NOW(), INTERVAL 199 MINUTE)),
  (6, 1, 'salida', 3, 'Venta N° 00022', 'venta', 22, 20, DATE_SUB(NOW(), INTERVAL 199 MINUTE)),
  (11, 2, 'salida', 3, 'Venta N° 00023', 'venta', 23, 5, DATE_SUB(NOW(), INTERVAL 126 MINUTE)),
  (1, 2, 'salida', 1, 'Venta N° 00023', 'venta', 23, 40, DATE_SUB(NOW(), INTERVAL 126 MINUTE)),
  (1, 2, 'salida', 3, 'Venta N° 00024', 'venta', 24, 37, DATE_SUB(NOW(), INTERVAL 123 MINUTE)),
  (9, 2, 'salida', 1, 'Venta N° 00025', 'venta', 25, 21, DATE_SUB(NOW(), INTERVAL 96 MINUTE)),
  (1, 2, 'salida', 3, 'Venta N° 00025', 'venta', 25, 34, DATE_SUB(NOW(), INTERVAL 96 MINUTE));

INSERT INTO bitacora (usuario_id, accion, detalle, ip) VALUES
  (1, 'sistema', 'Base de datos creada con datos de ejemplo', '127.0.0.1');
