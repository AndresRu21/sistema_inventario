<?php

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

if (!es_admin()) {
    header('Location: dashboard.php');
    exit;
}

$ruta_assets = '../../assets';
$titulo = 'Movimientos - Sistema de Inventario';

$stmt = $pdo->query("
    SELECT m.id, m.tipo, m.cantidad, m.motivo, m.fecha,
           p.nombre AS producto_nombre,
           u.usuario AS usuario_nombre
    FROM movimientos m
    JOIN productos p ON m.producto_id = p.id
    JOIN usuarios u ON m.usuario_id = u.id
    ORDER BY m.fecha DESC
    LIMIT 100
");
$movimientos = $stmt->fetchAll();

include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="main-content">
    <div class="mobile-header">
        <button id="sidebarToggle" class="btn btn-light">
            <i class="fas fa-bars"></i>
        </button>
        <span class="fw-bold ms-2">Movimientos</span>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0">
            <i class="fas fa-clock-rotate me-2"></i>Movimientos del Inventario
        </h4>
        <a href="movimiento_crear.php" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Nuevo Movimiento
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Historial de Movimientos
                <span class="badge bg-secondary ms-2"><?php echo count($movimientos); ?></span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tipo</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Motivo</th>
                            <th>Usuario</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($movimientos)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="fas fa-clock fa-3x mb-3 d-block"></i>
                                    No hay movimientos registrados
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($movimientos as $index => $m): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <?php if ($m['tipo'] === 'entrada'): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-arrow-down me-1"></i>Entrada
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                <i class="fas fa-arrow-up me-1"></i>Salida
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($m['producto_nombre']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="fw-bold"><?php echo $m['cantidad']; ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($m['motivo'] ?? '-'); ?></td>
                                    <td>
                                        <i class="fas fa-user me-1 text-muted"></i>
                                        <?php echo htmlspecialchars($m['usuario_nombre']); ?>
                                    </td>
                                    <td class="small">
                                        <?php echo date('d/m/Y H:i', strtotime($m['fecha'])); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
