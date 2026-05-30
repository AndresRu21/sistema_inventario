-- ============================================================
-- Sistema de Inventario - Script de Base de Datos
-- Ingeniería de Software - Proyecto Universitario
-- ============================================================

CREATE DATABASE IF NOT EXISTS inventario_db
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE inventario_db;

-- ============================================================
-- Tabla: usuarios
-- ============================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT(11) NOT NULL AUTO_INCREMENT,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'admin',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabla: productos
-- ============================================================
CREATE TABLE IF NOT EXISTS productos (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    categoria VARCHAR(50) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT(11) NOT NULL DEFAULT 0,
    imagen VARCHAR(255) DEFAULT NULL,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabla: movimientos
-- Registra entradas y salidas de stock
-- ============================================================
CREATE TABLE IF NOT EXISTS movimientos (
    id INT(11) NOT NULL AUTO_INCREMENT,
    producto_id INT(11) NOT NULL,
    tipo ENUM('entrada', 'salida') NOT NULL,
    cantidad INT(11) NOT NULL,
    motivo VARCHAR(255) DEFAULT NULL,
    usuario_id INT(11) NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- NOTA: El usuario administrador se crea mediante el script
-- setup.php. Ejecute http://localhost/Sistema_inventario/setup.php
-- después de importar la base de datos para crear el usuario
-- admin con la contraseña hasheada correctamente.
-- ============================================================
--   Usuario: admin / Contraseña: admin123 / Rol: admin

-- ============================================================
-- Insertar productos de ejemplo (50+ productos surtidos)
-- Precios en Peso Colombiano (COP)
-- ============================================================
INSERT INTO productos (nombre, descripcion, categoria, precio, stock, imagen) VALUES
-- Equipos de Cómputo (8)
('Laptop HP ProBook 450', 'Laptop empresarial con Intel i5, 8GB RAM, 256GB SSD', 'Equipos de Cómputo', 2899000.00, 12, NULL),
('Laptop Dell Latitude 3420', 'Laptop empresarial Intel i7, 16GB RAM, 512GB SSD', 'Equipos de Cómputo', 3599000.00, 7, NULL),
('Laptop Lenovo ThinkPad X1', 'Ultrabook ligero Intel i5, 8GB RAM, 256GB SSD', 'Equipos de Cómputo', 4299000.00, 5, NULL),
('PC Desktop HP Pavilion', 'Torre Intel i5, 12GB RAM, 480GB SSD + 1TB HDD', 'Equipos de Cómputo', 2199000.00, 6, NULL),
('PC Gamer AMD Ryzen 5', 'Torre gamer Ryzen 5, 16GB RAM, RTX 3060, 512GB SSD', 'Equipos de Cómputo', 3850000.00, 3, NULL),
('MacBook Air M2', 'Laptop Apple M2, 8GB RAM, 256GB SSD, 13.6"', 'Equipos de Cómputo', 4999000.00, 4, NULL),
('Tablet Samsung Galaxy Tab S9', 'Tablet Android 11 pulgadas, 128GB, WiFi', 'Equipos de Cómputo', 2199000.00, 9, NULL),
('iPad Air 5ta Gen', 'Tablet Apple M1, 64GB, 10.9 pulgadas', 'Equipos de Cómputo', 2899000.00, 6, NULL),

-- Monitores (5)
('Monitor Samsung 24"', 'Monitor LED Full HD 1920x1080, 75Hz', 'Monitores', 620000.00, 25, NULL),
('Monitor LG 27" 4K', 'Monitor IPS 4K UHD 3840x2160, 60Hz, HDR10', 'Monitores', 1450000.00, 10, NULL),
('Monitor Curvo Samsung 32"', 'Monitor curvo QHD 2560x1440, 144Hz, gaming', 'Monitores', 1890000.00, 8, NULL),
('Monitor Dell 22"', 'Monitor LED Full HD, 60Hz, ultra delgado', 'Monitores', 520000.00, 20, NULL),
('Monitor Portátil ASUS 15.6"', 'Monitor portátil USB-C, Full HD, 60Hz', 'Monitores', 890000.00, 12, NULL),

-- Periféricos (10)
('Teclado Mecánico Redragon', 'Teclado mecánico RGB switches azules', 'Periféricos', 189000.00, 40, NULL),
('Teclado Inalámbrico Logitech K380', 'Teclado compacto multifunción Bluetooth', 'Periféricos', 159000.00, 25, NULL),
('Teclado Gamer HyperX Alloy', 'Teclado mecánico HyperX switches rojos, RGB', 'Periféricos', 289000.00, 15, NULL),
('Mouse Inalámbrico Logitech M720', 'Mouse ergonómico inalámbrico con 6 botones', 'Periféricos', 89000.00, 3, NULL),
('Mouse Gamer Logitech G502', 'Mouse gaming RGB, 25600 DPI, cableado', 'Periféricos', 219000.00, 18, NULL),
('Audífonos Sony WH-1000XM5', 'Audífonos inalámbricos cancelación ruido activa', 'Periféricos', 890000.00, 6, NULL),
('Audífonos Redragon Pandora', 'Audífonos gaming RGB, 7.1 virtual, USB', 'Periféricos', 159000.00, 22, NULL),
('Webcam Logitech C920', 'Cámara web HD 1080p con micrófono estéreo', 'Periféricos', 249000.00, 7, NULL),
('Webcam Logitech StreamCam', 'Cámara streaming 1080p 60fps, autoenfoque', 'Periféricos', 459000.00, 4, NULL),
('Micrófono Blue Yeti', 'Micrófono USB condensador, 4 patrones grabación', 'Periféricos', 599000.00, 5, NULL),

-- Impresión (4)
('Impresora Epson L3250', 'Impresora multifuncional WiFi tanque de tinta', 'Impresión', 720000.00, 8, NULL),
('Impresora HP LaserJet M404', 'Impresora láser monocromática, 38ppm, dúplex', 'Impresión', 1150000.00, 4, NULL),
('Multifuncional Brother DCP-T720', 'Multifuncional tanque tinta color, WiFi, dúplex', 'Impresión', 890000.00, 6, NULL),
('Toner HP 58A Original', 'Cartucho toner negro original HP 58A (3000 págs.)', 'Impresión', 259000.00, 30, NULL),

-- Muebles (6)
('Escritorio Ejecutivo', 'Escritorio de madera con cajones 1.50m', 'Muebles', 750000.00, 5, NULL),
('Silla Ergonómica', 'Silla de oficina ajustable con soporte lumbar', 'Muebles', 890000.00, 2, NULL),
('Silla Gaming Akracing', 'Silla gaming reclinable, reposabrazos 4D, cuero', 'Muebles', 1250000.00, 3, NULL),
('Escritorio Eléctrico Ajustable', 'Standing desk motorizado 1.40m, ajuste altura', 'Muebles', 1590000.00, 4, NULL),
('Estante Metálico 5 Niveles', 'Estante almacenamiento 180x90x40cm, 150kg/nivel', 'Muebles', 420000.00, 10, NULL),
('Silla Visitante Ejecutiva', 'Silla visita apilable, tapiz negro, estructura cromo', 'Muebles', 350000.00, 15, NULL),

-- Redes (5)
('Router TP-Link AC1200', 'Router WiFi doble banda 1200Mbps', 'Redes', 95000.00, 15, NULL),
('Router Mesh TP-Link Deco X60', 'Sistema mesh WiFi 6 AX3000, 3 paquetes', 'Redes', 620000.00, 5, NULL),
('Switch TP-Link 8 Puertos', 'Switch Gigabit 8 puertos, plug and play', 'Redes', 85000.00, 20, NULL),
('Access Point Ubiquiti U6 Lite', 'Access Point WiFi 6, techado, PoE', 'Redes', 389000.00, 8, NULL),
('Extensor WiFi TP-Link RE450', 'Extensor WiFi AC1200, doble banda, repetidor', 'Redes', 99000.00, 25, NULL),

-- Almacenamiento (7)
('Disco Duro Externo 1TB', 'Disco duro portátil USB 3.0 1TB', 'Almacenamiento', 185000.00, 4, NULL),
('SSD Samsung 870 EVO 500GB', 'Disco SSD interno SATA III, 560MB/s lectura', 'Almacenamiento', 175000.00, 14, NULL),
('SSD NVMe Kingston 1TB', 'Disco SSD M.2 NVMe PCIe 4.0, 7000MB/s', 'Almacenamiento', 389000.00, 9, NULL),
('USB Kingston 64GB', 'Memoria USB 3.2, 64GB, metal', 'Almacenamiento', 35000.00, 50, NULL),
('USB SanDisk 128GB', 'Memoria USB 3.0, 128GB, extraíble', 'Almacenamiento', 59000.00, 35, NULL),
('NAS Synology DS220+', 'NAS 2 bahías, Intel Celeron, 2GB RAM', 'Almacenamiento', 1890000.00, 2, NULL),
('Tarjeta SD SanDisk 256GB', 'Memoria SDXC UHS-I, 170MB/s, Clase 10', 'Almacenamiento', 120000.00, 20, NULL),

-- Audio y Video (4)
('Parlante Bose SoundLink Max', 'Parlante Bluetooth portátil, 20h batería, resistente', 'Audio y Video', 799000.00, 5, NULL),
('Parlante JBL Charge 5', 'Parlante Bluetooth IP67, 20h batería, powerbank', 'Audio y Video', 459000.00, 10, NULL),
('Proyector Epson EH-TW750', 'Proyector Full HD 3400 lúmenes, 15000:1', 'Audio y Video', 2450000.00, 3, NULL),
('Barra Sonido Samsung HW-B550', 'Barra sonido 2.1 canales, subwoofer inalámbrico, Bluetooth', 'Audio y Video', 690000.00, 7, NULL),

-- Accesorios (5)
('Hub USB-C 7 en 1', 'Hub USB-C con HDMI, USB 3.0, SD, PD 100W', 'Accesorios', 65000.00, 30, NULL),
('Soporte Monitor Ajustable', 'Brazo articulado para monitor 17-32", hasta 8kg', 'Accesorios', 129000.00, 12, NULL),
('Base Laptop Ajustable', 'Soporte laptop aluminio plegable, ventilación', 'Accesorios', 59000.00, 25, NULL),
('Cargador Laptop Universal', 'Cargador universal 65W con 10 puntas, auto voltaje', 'Accesorios', 75000.00, 18, NULL),
('Kit Limpieza Electrónicos', 'Kit spray + paño microfibra + hisopos, 12 piezas', 'Accesorios', 22000.00, 40, NULL);

-- ============================================================
-- Insertar movimientos de ejemplo
-- ============================================================
-- NOTA: Requiere que exista al menos un usuario y productos.
-- Se insertan después de crear el admin via setup.php
-- ya que necesitamos el id del usuario.
