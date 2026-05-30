<?php

require_once __DIR__ . '/config/database.php';

$admin_existe = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE usuario = 'admin'")->fetchColumn();

echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">';
echo '<title>Configuración - Sistema de Inventario</title>';
echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">';
echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">';
echo '<style>body{font-family:Poppins,sans-serif;background:#f1f5f9;display:flex;align-items:center;justify-content:center;min-height:100vh;}</style>';
echo '</head><body><div class="card shadow" style="max-width:600px;padding:40px;border-radius:16px;">';

if ($admin_existe > 0) {
    echo '<div class="text-center">';
    echo '<i class="fas fa-check-circle text-success fa-3x mb-3"></i>';
    echo '<h2>Configuración ya completada</h2>';
    echo '<p class="text-muted">El usuario <strong>admin</strong> ya existe.</p>';
    echo '<a href="views/pages/login.php" class="btn btn-primary mt-3"><i class="fas fa-right-to-bracket me-2"></i>Ir al Login</a>';
    echo '</div>';
} else {
    // Crear admin
    $stmt = $pdo->prepare("INSERT INTO usuarios (usuario, contrasena, rol) VALUES (:u, :c, :r)");
    $stmt->execute([
        ':u' => 'admin',
        ':c' => password_hash('admin123', PASSWORD_DEFAULT),
        ':r' => 'admin',
    ]);
    $admin_id = $pdo->lastInsertId();

    // Crear vendedor de ejemplo
    $stmt = $pdo->prepare("INSERT INTO usuarios (usuario, contrasena, rol) VALUES (:u, :c, :r)");
    $stmt->execute([
        ':u' => 'vendedor1',
        ':c' => password_hash('vendedor123', PASSWORD_DEFAULT),
        ':r' => 'vendedor',
    ]);

    echo '<div class="text-center">';
    echo '<i class="fas fa-check-circle text-success fa-3x mb-3"></i>';
    echo '<h2>Configuración completada</h2>';
    echo '<p class="text-muted">Usuarios creados exitosamente.</p>';
    echo '<div class="text-start bg-light p-3 rounded mb-3">';
    echo '<strong>Administrador:</strong><br>';
    echo '<i class="fas fa-user me-2"></i>admin / admin123 <span class="badge bg-danger">admin</span><br><br>';
    echo '<strong>Vendedor (solo lectura):</strong><br>';
    echo '<i class="fas fa-user me-2"></i>vendedor1 / vendedor123 <span class="badge bg-warning text-dark">vendedor</span>';
    echo '</div>';
    echo '<a href="views/pages/login.php" class="btn btn-primary"><i class="fas fa-right-to-bracket me-2"></i>Ir al Login</a>';
    echo '</div>';
}

echo '</div></body></html>';
