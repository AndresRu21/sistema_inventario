<?php

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

if (!es_admin()) {
    header('Location: productos.php');
    exit;
}

$ruta_assets = '../../assets';
$titulo = 'Eliminar Producto - Sistema de Inventario';

$id = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute([':id' => $id]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: productos.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    // Eliminar imagen si existe
    $ruta_img = __DIR__ . '/../../assets/img/productos/' . $producto['imagen'];
    if ($producto['imagen'] && file_exists($ruta_img)) {
        unlink($ruta_img);
    }

    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: productos.php?eliminado=1');
    exit;
}

include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="main-content">
    <div class="mobile-header">
        <button id="sidebarToggle" class="btn btn-light">
            <i class="fas fa-bars"></i>
        </button>
        <span class="fw-bold ms-2">Eliminar Producto</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0">
            <i class="fas fa-trash me-2 text-danger"></i>Eliminar Producto
        </h4>
        <a href="productos.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Volver
        </a>
    </div>

    <div class="card border-danger">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="fas fa-triangle-exclamation me-2"></i>Confirmar Eliminación</h5>
        </div>
        <div class="card-body text-center py-5">
            <i class="fas fa-box-open fa-4x text-danger mb-4"></i>
            <h4 class="mb-2">¿Estás seguro de eliminar este producto?</h4>
            <p class="text-muted mb-4">Esta acción no se puede deshacer.</p>

            <div class="row justify-content-center mb-4">
                <div class="col-md-6">
                    <table class="table table-bordered text-start">
                        <tr>
                            <th class="bg-light">Nombre</th>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Categoría</th>
                            <td><?php echo htmlspecialchars($producto['categoria']); ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Precio</th>
                            <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Stock</th>
                            <td><?php echo $producto['stock']; ?> uds.</td>
                        </tr>
                    </table>
                </div>
            </div>

            <form method="POST" action="">
                <button type="submit" name="confirmar" class="btn btn-danger btn-lg">
                    <i class="fas fa-trash me-2"></i>Sí, eliminar producto
                </button>
                <a href="productos.php" class="btn btn-outline-secondary btn-lg ms-2">
                    <i class="fas fa-times me-2"></i>Cancelar
                </a>
            </form>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
