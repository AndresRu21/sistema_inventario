<?php

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

$ruta_assets = '../../assets';
$titulo = 'Mi Perfil - Sistema de Inventario';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = $_POST['contrasena_actual'] ?? '';
    $nueva = $_POST['contrasena_nueva'] ?? '';
    $confirmar = $_POST['contrasena_confirmar'] ?? '';

    if ($actual === '' || $nueva === '' || $confirmar === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif ($nueva !== $confirmar) {
        $error = 'Las contraseñas nuevas no coinciden.';
    } elseif (strlen($nueva) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        $stmt = $pdo->prepare("SELECT contrasena FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $_SESSION['usuario_id']]);
        $hash_actual = $stmt->fetchColumn();

        if (!password_verify($actual, $hash_actual)) {
            $error = 'La contraseña actual es incorrecta.';
        } else {
            $stmt = $pdo->prepare("UPDATE usuarios SET contrasena = :c WHERE id = :id");
            $stmt->execute([
                ':c' => password_hash($nueva, PASSWORD_DEFAULT),
                ':id' => $_SESSION['usuario_id'],
            ]);
            $success = 'Contraseña actualizada exitosamente.';
        }
    }
}

include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="main-content">
    <div class="mobile-header">
        <button id="sidebarToggle" class="btn btn-light">
            <i class="fas fa-bars"></i>
        </button>
        <span class="fw-bold ms-2">Mi Perfil</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0">
            <i class="fas fa-user-cog me-2"></i>Mi Perfil
        </h4>
    </div>

    <!-- Info del usuario -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="display-1 text-primary mb-3">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h4><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></h4>
                    <?php if (es_admin()): ?>
                        <span class="badge bg-danger">Administrador</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Vendedor</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Cambiar Contraseña</h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-circle-exclamation me-2"></i><?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="contrasena_actual" class="form-label">
                                <i class="fas fa-key me-2"></i>Contraseña Actual
                            </label>
                            <input type="password" class="form-control" id="contrasena_actual"
                                   name="contrasena_actual" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contrasena_nueva" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Nueva Contraseña
                                </label>
                                <input type="password" class="form-control" id="contrasena_nueva"
                                       name="contrasena_nueva" minlength="6" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contrasena_confirmar" class="form-label">
                                    <i class="fas fa-check-double me-2"></i>Confirmar Contraseña
                                </label>
                                <input type="password" class="form-control" id="contrasena_confirmar"
                                       name="contrasena_confirmar" minlength="6" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-4">
                            <i class="fas fa-save me-1"></i>Actualizar Contraseña
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
