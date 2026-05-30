<?php

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

$ruta_assets = '../../assets';
$titulo = 'Dashboard - Sistema de Inventario';

$total_productos = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$total_stock     = $pdo->query("SELECT COALESCE(SUM(stock), 0) FROM productos")->fetchColumn();
$valor_total     = $pdo->query("SELECT COALESCE(SUM(precio * stock), 0) FROM productos")->fetchColumn();
$stock_bajo      = $pdo->query("SELECT COUNT(*) FROM productos WHERE stock <= 5")->fetchColumn();

$stmt = $pdo->query("SELECT id, nombre, stock, precio FROM productos WHERE stock <= 5 ORDER BY stock ASC LIMIT 10");
$productos_bajo_stock = $stmt->fetchAll();

$stmt = $pdo->query("SELECT categoria, COUNT(*) as total FROM productos GROUP BY categoria ORDER BY total DESC");
$categorias_data = $stmt->fetchAll();
$cat_labels = json_encode(array_column($categorias_data, 'categoria'));
$cat_values = json_encode(array_column($categorias_data, 'total'));

// Últimos movimientos (solo admin)
$movimientos_recientes = [];
if (es_admin()) {
    $stmt = $pdo->query("
        SELECT m.tipo, m.cantidad, m.fecha, p.nombre AS producto
        FROM movimientos m
        JOIN productos p ON m.producto_id = p.id
        ORDER BY m.fecha DESC LIMIT 5
    ");
    $movimientos_recientes = $stmt->fetchAll();
}

include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="main-content">
    <div class="mobile-header">
        <button id="sidebarToggle" class="btn btn-light">
            <i class="fas fa-bars"></i>
        </button>
        <span class="fw-bold ms-2">Dashboard</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0">
            <i class="fas fa-chart-pie me-2"></i>Dashboard
        </h4>
        <div>
            <?php if (es_admin()): ?>
                <span class="badge bg-danger me-2">Admin</span>
            <?php else: ?>
                <span class="badge bg-warning text-dark me-2">Vendedor</span>
            <?php endif; ?>
            <span class="text-muted small">
                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card card-kpi kpi-primary">
                <div class="card-body">
                    <div class="kpi-icon"><i class="fas fa-box"></i></div>
                    <div class="kpi-content">
                        <h3><?php echo $total_productos; ?></h3>
                        <p>Total Productos</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-kpi kpi-success">
                <div class="card-body">
                    <div class="kpi-icon"><i class="fas fa-cubes"></i></div>
                    <div class="kpi-content">
                        <h3><?php echo $total_stock; ?></h3>
                        <p>Stock Total</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-kpi kpi-warning">
                <div class="card-body">
                    <div class="kpi-icon"><i class="fas fa-dollar-sign"></i></div>
                    <div class="kpi-content">
                        <h3>$<?php echo number_format($valor_total, 2); ?></h3>
                        <p>Valor Inventario</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-kpi kpi-danger">
                <div class="card-body">
                    <div class="kpi-icon"><i class="fas fa-triangle-exclamation"></i></div>
                    <div class="kpi-content">
                        <h3><?php echo $stock_bajo; ?></h3>
                        <p>Stock Bajo</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-triangle-exclamation me-2 text-danger"></i>Productos con Stock Bajo</h5>
                    <a href="productos.php" class="btn btn-sm btn-outline-primary">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Stock</th>
                                    <th>Precio</th>
                                    <?php if (es_admin()): ?>
                                        <th>Acción</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($productos_bajo_stock)): ?>
                                    <tr>
                                        <td colspan="<?php echo es_admin() ? 4 : 3; ?>" class="text-center text-muted py-4">
                                            <i class="fas fa-check-circle text-success me-2"></i>No hay productos con stock bajo
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($productos_bajo_stock as $p): ?>
                                        <tr class="table-danger">
                                            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                                            <td><span class="badge bg-danger"><?php echo $p['stock']; ?></span></td>
                                            <td>$<?php echo number_format($p['precio'], 2); ?></td>
                                            <?php if (es_admin()): ?>
                                                <td>
                                                    <a href="producto_editar.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <?php if (es_admin() && !empty($movimientos_recientes)): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-clock-rotate me-2 text-primary"></i>Movimientos Recientes</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php foreach ($movimientos_recientes as $m): ?>
                                <div class="list-group-item d-flex align-items-center gap-3">
                                    <?php if ($m['tipo'] === 'entrada'): ?>
                                        <span class="badge bg-success rounded-pill p-2">
                                            <i class="fas fa-arrow-down"></i>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger rounded-pill p-2">
                                            <i class="fas fa-arrow-up"></i>
                                        </span>
                                    <?php endif; ?>
                                    <div class="flex-grow-1">
                                        <strong><?php echo htmlspecialchars($m['producto']); ?></strong>
                                        <small class="d-block text-muted">
                                            <?php echo $m['tipo'] === 'entrada' ? '+' : '-'; ?><?php echo $m['cantidad']; ?> uds
                                        </small>
                                    </div>
                                    <small class="text-muted"><?php echo date('d/m', strtotime($m['fecha'])); ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="card-footer text-center p-2">
                        <a href="movimientos.php" class="btn btn-sm btn-outline-primary">Ver todos los movimientos</a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i>Productos por Categoría</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartCategorias" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('chartCategorias').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo $cat_labels; ?>,
                datasets: [{
                    label: 'Cantidad',
                    data: <?php echo $cat_values; ?>,
                    backgroundColor: [
                        'rgba(14, 165, 233, 0.7)', 'rgba(34, 197, 94, 0.7)',
                        'rgba(245, 158, 11, 0.7)', 'rgba(239, 68, 68, 0.7)',
                        'rgba(168, 85, 247, 0.7)', 'rgba(236, 72, 153, 0.7)',
                    ],
                    borderColor: ['#0ea5e9','#22c55e','#f59e0b','#ef4444','#a855f7','#ec4899'],
                    borderWidth: 2,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    });
</script>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
