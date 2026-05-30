<?php

require_once __DIR__ . '/config/database.php';

echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">';
echo '<title>Actualizar Base de Datos</title>';
echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">';
echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">';
echo '<style>body{font-family:Poppins,sans-serif;background:#f1f5f9;padding:40px;}</style>';
echo '</head><body><div class="container"><div class="card shadow" style="max-width:700px;margin:0 auto;padding:30px;border-radius:16px;">';
echo '<h2 class="mb-4"><i class="fas fa-database me-2 text-primary"></i>Actualizar Base de Datos</h2>';

function ejecutar_alter($pdo, $sql, $desc) {
    try {
        $pdo->exec($sql);
        echo '<div class="alert alert-success">✔ ' . $desc . ' — <strong>OK</strong></div>';
        return true;
    } catch (Exception $e) {
        $codigo = $e->getCode();
        $msg = $e->getMessage();
        // SQLSTATE 42S21 = columna duplicada (MySQL)
        if ($codigo === '42S21' || strpos($msg, 'Duplicate column') !== false) {
            echo '<div class="alert alert-info">ℹ ' . $desc . ' — <strong>Ya existe</strong></div>';
            return true;
        }
        echo '<div class="alert alert-danger">✖ ' . $desc . '<br><small>' . $msg . '</small></div>';
        return false;
    }
}

// 1. Columna rol en usuarios
ejecutar_alter($pdo,
    "ALTER TABLE usuarios ADD COLUMN rol VARCHAR(20) NOT NULL DEFAULT 'admin' AFTER contrasena",
    'Columna <strong>rol</strong> agregada a <strong>usuarios</strong>'
);

// 2. Columna imagen en productos
ejecutar_alter($pdo,
    "ALTER TABLE productos ADD COLUMN imagen VARCHAR(255) DEFAULT NULL AFTER stock",
    'Columna <strong>imagen</strong> agregada a <strong>productos</strong>'
);

// 3. Crear tabla movimientos
try {
    $pdo->exec("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo '<div class="alert alert-success">✔ Tabla <strong>movimientos</strong> creada correctamente.</div>';
} catch (Exception $e) {
    echo '<div class="alert alert-info">ℹ Tabla <strong>movimientos</strong> ya existe o error: ' . $e->getMessage() . '</div>';
}

// 4. Asignar rol admin al usuario admin
try {
    $pdo->exec("UPDATE usuarios SET rol = 'admin' WHERE usuario = 'admin' AND (rol IS NULL OR rol = '')");
    echo '<div class="alert alert-success">✔ Rol <strong>admin</strong> asignado al usuario admin.</div>';
} catch (Exception $e) {
    echo '<div class="alert alert-warning">⚠ No se pudo asignar rol: ' . $e->getMessage() . '</div>';
}

// 5. Actualizar TODOS los productos a precios COP (sin importar precio actual)
$sql_cop = "
UPDATE productos SET precio = CASE
    WHEN nombre LIKE 'Laptop HP%' THEN 2899000
    WHEN nombre LIKE 'Laptop Dell%' THEN 3599000
    WHEN nombre LIKE 'Laptop Lenovo%' THEN 4299000
    WHEN nombre LIKE 'PC Desktop HP%' THEN 2199000
    WHEN nombre LIKE 'PC Gamer AMD%' THEN 3850000
    WHEN nombre LIKE 'MacBook Air%' THEN 4999000
    WHEN nombre LIKE 'Tablet Samsung%' THEN 2199000
    WHEN nombre LIKE 'iPad Air%' THEN 2899000
    WHEN nombre LIKE 'Monitor Samsung 24%' THEN 620000
    WHEN nombre LIKE 'Monitor LG 27%' THEN 1450000
    WHEN nombre LIKE 'Monitor Curvo%' THEN 1890000
    WHEN nombre LIKE 'Monitor Dell 22%' THEN 520000
    WHEN nombre LIKE 'Monitor Portátil ASUS%' THEN 890000
    WHEN nombre = 'Teclado Mecánico Redragon' THEN 189000
    WHEN nombre LIKE 'Teclado Inalámbrico Logitech K380%' THEN 159000
    WHEN nombre LIKE 'Teclado Gamer HyperX%' THEN 289000
    WHEN nombre LIKE 'Mouse Inalámbrico Logitech%' THEN 89000
    WHEN nombre LIKE 'Mouse Gamer Logitech G502%' THEN 219000
    WHEN nombre LIKE 'Audífonos Sony%' THEN 890000
    WHEN nombre LIKE 'Audífonos Redragon%' THEN 159000
    WHEN nombre LIKE 'Webcam Logitech C920%' THEN 249000
    WHEN nombre LIKE 'Webcam Logitech StreamCam%' THEN 459000
    WHEN nombre LIKE 'Micrófono Blue Yeti%' THEN 599000
    WHEN nombre LIKE 'Impresora Epson L3250%' THEN 720000
    WHEN nombre LIKE 'Impresora HP LaserJet%' THEN 1150000
    WHEN nombre LIKE 'Multifuncional Brother%' THEN 890000
    WHEN nombre LIKE 'Toner HP 58A%' THEN 259000
    WHEN nombre = 'Escritorio Ejecutivo' THEN 750000
    WHEN nombre LIKE 'Silla Ergonómica%' THEN 890000
    WHEN nombre LIKE 'Silla Gaming%' THEN 1250000
    WHEN nombre LIKE 'Escritorio Eléctrico%' THEN 1590000
    WHEN nombre LIKE 'Estante Metálico%' THEN 420000
    WHEN nombre LIKE 'Silla Visitante%' THEN 350000
    WHEN nombre LIKE 'Router TP-Link AC1200%' THEN 95000
    WHEN nombre LIKE 'Router Mesh%' THEN 620000
    WHEN nombre LIKE 'Switch TP-Link 8%' THEN 85000
    WHEN nombre LIKE 'Access Point%' THEN 389000
    WHEN nombre LIKE 'Extensor WiFi%' THEN 99000
    WHEN nombre LIKE 'Disco Duro Externo 1TB%' THEN 185000
    WHEN nombre LIKE 'SSD Samsung 870%' THEN 175000
    WHEN nombre LIKE 'SSD NVMe Kingston%' THEN 389000
    WHEN nombre LIKE 'USB Kingston 64GB%' THEN 35000
    WHEN nombre LIKE 'USB SanDisk 128GB%' THEN 59000
    WHEN nombre LIKE 'NAS Synology%' THEN 1890000
    WHEN nombre LIKE 'Tarjeta SD SanDisk 256GB%' THEN 120000
    WHEN nombre LIKE 'Parlante Bose%' THEN 799000
    WHEN nombre LIKE 'Parlante JBL%' THEN 459000
    WHEN nombre LIKE 'Proyector Epson%' THEN 2450000
    WHEN nombre LIKE 'Barra Sonido Samsung%' THEN 690000
    WHEN nombre LIKE 'Hub USB-C%' THEN 65000
    WHEN nombre LIKE 'Soporte Monitor Ajustable%' THEN 129000
    WHEN nombre LIKE 'Base Laptop Ajustable%' THEN 59000
    WHEN nombre LIKE 'Cargador Laptop Universal%' THEN 75000
    WHEN nombre LIKE 'Kit Limpieza%' THEN 22000
    ELSE precio
END
";
try {
    $filas = $pdo->exec($sql_cop);
    echo '<div class="alert alert-success">✔ Precios actualizados a COP en <strong>' . $filas . ' productos</strong>.</div>';
} catch (Exception $e) {
    echo '<div class="alert alert-warning">⚠ Error actualizando precios: ' . $e->getMessage() . '</div>';
}

// 6. Insertar productos adicionales (si hay menos de 50)
$total_actual = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
if ($total_actual < 50) {
    try {
        $pdo->exec("
            INSERT INTO productos (nombre, descripcion, categoria, precio, stock, imagen) VALUES
            ('Laptop Dell Latitude 3420', 'Laptop empresarial Intel i7, 16GB RAM, 512GB SSD', 'Equipos de Cómputo', 3599000.00, 7, NULL),
            ('Laptop Lenovo ThinkPad X1', 'Ultrabook ligero Intel i5, 8GB RAM, 256GB SSD', 'Equipos de Cómputo', 4299000.00, 5, NULL),
            ('PC Desktop HP Pavilion', 'Torre Intel i5, 12GB RAM, 480GB SSD + 1TB HDD', 'Equipos de Cómputo', 2199000.00, 6, NULL),
            ('PC Gamer AMD Ryzen 5', 'Torre gamer Ryzen 5, 16GB RAM, RTX 3060, 512GB SSD', 'Equipos de Cómputo', 3850000.00, 3, NULL),
            ('MacBook Air M2', 'Laptop Apple M2, 8GB RAM, 256GB SSD, 13.6\"', 'Equipos de Cómputo', 4999000.00, 4, NULL),
            ('Tablet Samsung Galaxy Tab S9', 'Tablet Android 11 pulgadas, 128GB, WiFi', 'Equipos de Cómputo', 2199000.00, 9, NULL),
            ('iPad Air 5ta Gen', 'Tablet Apple M1, 64GB, 10.9 pulgadas', 'Equipos de Cómputo', 2899000.00, 6, NULL),
            ('Monitor LG 27\" 4K', 'Monitor IPS 4K UHD 3840x2160, 60Hz, HDR10', 'Monitores', 1450000.00, 10, NULL),
            ('Monitor Curvo Samsung 32\"', 'Monitor curvo QHD 2560x1440, 144Hz, gaming', 'Monitores', 1890000.00, 8, NULL),
            ('Monitor Dell 22\"', 'Monitor LED Full HD, 60Hz, ultra delgado', 'Monitores', 520000.00, 20, NULL),
            ('Monitor Portátil ASUS 15.6\"', 'Monitor portátil USB-C, Full HD, 60Hz', 'Monitores', 890000.00, 12, NULL),
            ('Teclado Inalámbrico Logitech K380', 'Teclado compacto multifunción Bluetooth', 'Periféricos', 159000.00, 25, NULL),
            ('Teclado Gamer HyperX Alloy', 'Teclado mecánico HyperX switches rojos, RGB', 'Periféricos', 289000.00, 15, NULL),
            ('Mouse Gamer Logitech G502', 'Mouse gaming RGB, 25600 DPI, cableado', 'Periféricos', 219000.00, 18, NULL),
            ('Audífonos Sony WH-1000XM5', 'Audífonos inalámbricos cancelación ruido activa', 'Periféricos', 890000.00, 6, NULL),
            ('Audífonos Redragon Pandora', 'Audífonos gaming RGB, 7.1 virtual, USB', 'Periféricos', 159000.00, 22, NULL),
            ('Webcam Logitech StreamCam', 'Cámara streaming 1080p 60fps, autoenfoque', 'Periféricos', 459000.00, 4, NULL),
            ('Micrófono Blue Yeti', 'Micrófono USB condensador, 4 patrones grabación', 'Periféricos', 599000.00, 5, NULL),
            ('Impresora HP LaserJet M404', 'Impresora láser monocromática, 38ppm, dúplex', 'Impresión', 1150000.00, 4, NULL),
            ('Multifuncional Brother DCP-T720', 'Multifuncional tanque tinta color, WiFi, dúplex', 'Impresión', 890000.00, 6, NULL),
            ('Toner HP 58A Original', 'Cartucho toner negro original HP 58A (3000 págs.)', 'Impresión', 259000.00, 30, NULL),
            ('Silla Gaming Akracing', 'Silla gaming reclinable, reposabrazos 4D, cuero', 'Muebles', 1250000.00, 3, NULL),
            ('Escritorio Eléctrico Ajustable', 'Standing desk motorizado 1.40m, ajuste altura', 'Muebles', 1590000.00, 4, NULL),
            ('Estante Metálico 5 Niveles', 'Estante almacenamiento 180x90x40cm, 150kg/nivel', 'Muebles', 420000.00, 10, NULL),
            ('Silla Visitante Ejecutiva', 'Silla visita apilable, tapiz negro, estructura cromo', 'Muebles', 350000.00, 15, NULL),
            ('Router Mesh TP-Link Deco X60', 'Sistema mesh WiFi 6 AX3000, 3 paquetes', 'Redes', 620000.00, 5, NULL),
            ('Switch TP-Link 8 Puertos', 'Switch Gigabit 8 puertos, plug and play', 'Redes', 85000.00, 20, NULL),
            ('Access Point Ubiquiti U6 Lite', 'Access Point WiFi 6, techado, PoE', 'Redes', 389000.00, 8, NULL),
            ('Extensor WiFi TP-Link RE450', 'Extensor WiFi AC1200, doble banda, repetidor', 'Redes', 99000.00, 25, NULL),
            ('SSD Samsung 870 EVO 500GB', 'Disco SSD interno SATA III, 560MB/s lectura', 'Almacenamiento', 175000.00, 14, NULL),
            ('SSD NVMe Kingston 1TB', 'Disco SSD M.2 NVMe PCIe 4.0, 7000MB/s', 'Almacenamiento', 389000.00, 9, NULL),
            ('USB Kingston 64GB', 'Memoria USB 3.2, 64GB, metal', 'Almacenamiento', 35000.00, 50, NULL),
            ('USB SanDisk 128GB', 'Memoria USB 3.0, 128GB, extraíble', 'Almacenamiento', 59000.00, 35, NULL),
            ('NAS Synology DS220+', 'NAS 2 bahías, Intel Celeron, 2GB RAM', 'Almacenamiento', 1890000.00, 2, NULL),
            ('Tarjeta SD SanDisk 256GB', 'Memoria SDXC UHS-I, 170MB/s, Clase 10', 'Almacenamiento', 120000.00, 20, NULL),
            ('Parlante Bose SoundLink Max', 'Parlante Bluetooth portátil, 20h batería, resistente', 'Audio y Video', 799000.00, 5, NULL),
            ('Parlante JBL Charge 5', 'Parlante Bluetooth IP67, 20h batería, powerbank', 'Audio y Video', 459000.00, 10, NULL),
            ('Proyector Epson EH-TW750', 'Proyector Full HD 3400 lúmenes, 15000:1', 'Audio y Video', 2450000.00, 3, NULL),
            ('Barra Sonido Samsung HW-B550', 'Barra sonido 2.1 canales, subwoofer inalámbrico, Bluetooth', 'Audio y Video', 690000.00, 7, NULL),
            ('Hub USB-C 7 en 1', 'Hub USB-C con HDMI, USB 3.0, SD, PD 100W', 'Accesorios', 65000.00, 30, NULL),
            ('Soporte Monitor Ajustable', 'Brazo articulado para monitor 17-32\", hasta 8kg', 'Accesorios', 129000.00, 12, NULL),
            ('Base Laptop Ajustable', 'Soporte laptop aluminio plegable, ventilación', 'Accesorios', 59000.00, 25, NULL),
            ('Cargador Laptop Universal', 'Cargador universal 65W con 10 puntas, auto voltaje', 'Accesorios', 75000.00, 18, NULL),
            ('Kit Limpieza Electrónicos', 'Kit spray + paño microfibra + hisopos, 12 piezas', 'Accesorios', 22000.00, 40, NULL)
        ");
        echo '<div class="alert alert-success">✔ <strong>' . (50 - $total_actual) . ' productos adicionales</strong> insertados (ahora hay 50+).</div>';
    } catch (Exception $e) {
        echo '<div class="alert alert-warning">⚠ No se pudieron insertar productos adicionales: ' . $e->getMessage() . '</div>';
    }
} else {
    echo '<div class="alert alert-info">ℹ Ya hay <strong>' . $total_actual . ' productos</strong>. No es necesario agregar más.</div>';
}

echo '<hr>';
echo '<p>Base de datos actualizada correctamente.</p>';
echo '<div class="mt-3">';
echo '<a href="setup.php" class="btn btn-primary me-2"><i class="fas fa-cog me-1"></i>Ejecutar Setup</a>';
echo '<a href="views/pages/login.php" class="btn btn-outline-secondary"><i class="fas fa-right-to-bracket me-1"></i>Ir al Login</a>';
echo '</div>';

echo '</div></div></body></html>';
