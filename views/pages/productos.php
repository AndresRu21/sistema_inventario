<?php

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

$ruta_assets = '../../assets';
$titulo = 'Productos - Sistema de Inventario';

$busqueda = trim($_GET['busqueda'] ?? '');
$categoria_filtro = trim($_GET['categoria'] ?? '');

$sql = "SELECT * FROM productos WHERE 1=1";
$params = [];

if ($busqueda !== '') {
    $sql .= " AND (nombre LIKE :busqueda OR descripcion LIKE :busqueda2)";
    $params[':busqueda'] = "%$busqueda%";
    $params[':busqueda2'] = "%$busqueda%";
}

if ($categoria_filtro !== '') {
    $sql .= " AND categoria = :categoria";
    $params[':categoria'] = $categoria_filtro;
}

$sql .= " ORDER BY fecha_creacion DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

$categorias = $pdo->query("SELECT DISTINCT categoria FROM productos ORDER BY categoria")->fetchAll(PDO::FETCH_COLUMN);

// Verificar si se eliminó correctamente
$eliminado = isset($_GET['eliminado']);

include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="main-content">
    <div class="mobile-header">
        <button id="sidebarToggle" class="btn btn-light">
            <i class="fas fa-bars"></i>
        </button>
        <span class="fw-bold ms-2">Productos</span>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0">
            <i class="fas fa-box me-2"></i>Productos
        </h4>
        <?php if (es_admin()): ?>
            <a href="producto_crear.php" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Nuevo Producto
            </a>
        <?php endif; ?>
    </div>

    <?php if ($eliminado): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>Producto eliminado exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="busqueda" class="form-label"><i class="fas fa-search me-1"></i>Buscar producto</label>
                    <input type="text" class="form-control" id="busqueda" name="busqueda"
                           placeholder="Nombre o descripción..."
                           value="<?php echo htmlspecialchars($busqueda); ?>">
                </div>
                <div class="col-md-4">
                    <label for="categoria" class="form-label"><i class="fas fa-tag me-1"></i>Categoría</label>
                    <select class="form-select" id="categoria" name="categoria">
                        <option value="">Todas las categorías</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>"
                                <?php echo $categoria_filtro === $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Listado de Productos
                <span class="badge bg-secondary ms-2"><?php echo count($productos); ?></span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Fecha</th>
                            <?php if (es_admin()): ?>
                                <th>Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($productos)): ?>
                            <tr>
                                <td colspan="<?php echo es_admin() ? 8 : 7; ?>" class="text-center text-muted py-5">
                                    <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                                    No se encontraron productos
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($productos as $index => $p): ?>
                                <?php
                                    $stock_class = 'bg-success';
                                    if ($p['stock'] <= 5) {
                                        $stock_class = 'bg-danger';
                                    } elseif ($p['stock'] <= 10) {
                                        $stock_class = 'bg-warning text-dark';
                                    }
                                    $fila_class = $p['stock'] <= 5 ? 'table-danger' : '';

                                    $img_src = '../../assets/img/productos/' . $p['imagen'];
                                    $has_img = $p['imagen'] && file_exists(__DIR__ . '/../../assets/img/productos/' . $p['imagen']);
                                ?>
                                <tr class="<?php echo $fila_class; ?>">
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <?php if ($has_img): ?>
                                            <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>"
                                                 class="rounded" style="width:48px;height:48px;object-fit:cover;">
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="width:48px;height:48px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($p['nombre']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($p['categoria']); ?></span>
                                    </td>
                                    <td>$<?php echo number_format($p['precio'], 2); ?></td>
                                    <td>
                                        <span class="badge <?php echo $stock_class; ?>">
                                            <?php echo $p['stock']; ?> uds.
                                        </span>
                                    </td>
                                    <td class="small"><?php echo date('d/m/Y', strtotime($p['fecha_creacion'])); ?></td>
                                    <?php if (es_admin()): ?>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="producto_editar.php?id=<?php echo $p['id']; ?>"
                                                   class="btn btn-outline-primary" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="producto_eliminar.php?id=<?php echo $p['id']; ?>"
                                                   class="btn btn-outline-danger" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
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

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
