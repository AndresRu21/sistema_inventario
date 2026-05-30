<?php
/**
 * Página 404 - No encontrada
 */
$titulo = 'Página no encontrada';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> - Sistema de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-wrapper">
        <div class="login-card text-center">
            <i class="fas fa-triangle-exclamation fa-4x text-warning mb-4"></i>
            <h2>404 - Página no encontrada</h2>
            <p class="text-muted">La página que buscas no existe o fue movida.</p>
            <a href="dashboard.php" class="btn btn-primary mt-3">
                <i class="fas fa-home me-2"></i>Volver al Dashboard
            </a>
        </div>
    </div>
</body>
</html>
