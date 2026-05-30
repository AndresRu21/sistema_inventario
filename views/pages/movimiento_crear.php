<?php

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

if (!es_admin()) {
    header('Location: dashboard.php');
    exit;
}

$ruta_assets = '../../assets';
$titulo = 'Registrar Movimiento - Sistema de Inventario';

$error = '';
$success = '';

// Obtener productos para el select
$productos = $pdo->query("SELECT id, nombre, stock FROM productos ORDER BY nombre")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = intval($_POST['producto_id'] ?? 0);
    $tipo = $_POST['tipo'] ?? '';
    $cantidad = intval($_POST['cantidad'] ?? 0);
    $motivo = trim($_POST['motivo'] ?? '');

    if ($producto_id <= 0) {
        $error = 'Seleccione un producto.';
    } elseif (!in_array($tipo, ['entrada', 'salida'])) {
        $error = 'Tipo de movimiento inválido.';
    } elseif ($cantidad <= 0) {
        $error = 'La cantidad debe ser mayor a 0.';
    } elseif ($motivo === '') {
        $error = 'El motivo es obligatorio.';
    } else {
        // Verificar stock si es salida
        if ($tipo === 'salida') {
            $stmt = $pdo->prepare("SELECT stock FROM productos WHERE id = :id");
            $stmt->execute([':id' => $producto_id]);
            $stock_actual = intval($stmt->fetchColumn());
            if ($cantidad > $stock_actual) {
                $error = "Stock insuficiente. Disponible: $stock_actual unidades.";
            }
        }

        if (!$error) {
            $pdo->beginTransaction();
            try {
                // Insertar movimiento
                $stmt = $pdo->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, motivo, usuario_id)
                                       VALUES (:pid, :tipo, :cant, :motivo, :uid)");
                $stmt->execute([
                    ':pid'    => $producto_id,
                    ':tipo'   => $tipo,
                    ':cant'   => $cantidad,
                    ':motivo' => $motivo,
                    ':uid'    => $_SESSION['usuario_id'],
                ]);

                // Actualizar stock
                $signo = ($tipo === 'entrada') ? '+' : '-';
                $stmt = $pdo->prepare("UPDATE productos SET stock = stock $signo :cant WHERE id = :id");
                $stmt->execute([':cant' => $cantidad, ':id' => $producto_id]);

                $pdo->commit();
                $success = 'Movimiento registrado y stock actualizado.';
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Error al registrar el movimiento.';
            }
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
        <span class="fw-bold ms-2">Registrar Movimiento</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0">
            <i class="fas fa-clock-rotate me-2"></i>Registrar Movimiento
        </h4>
        <a href="movimientos.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Volver
        </a>
    </div>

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

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-exchange-alt me-2"></i>Datos del Movimiento</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="producto_id" class="form-label">Producto <span class="text-danger">*</span></label>
                        <select class="form-select" id="producto_id" name="producto_id" required>
                            <option value="">Seleccione un producto</option>
                            <?php foreach ($productos as $p): ?>
                                <option value="<?php echo $p['id']; ?>">
                                    <?php echo htmlspecialchars($p['nombre']); ?> (Stock: <?php echo $p['stock']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="">Seleccione...</option>
                            <option value="entrada">
                                <i class="fas fa-arrow-down"></i> Entrada
                            </option>
                            <option value="salida">Salida</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="cantidad" class="form-label">Cantidad <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="cantidad" name="cantidad"
                               min="1" required>
                    </div>

                    <div class="col-12">
                        <label for="motivo" class="form-label">Motivo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="motivo" name="motivo"
                               placeholder="Ej: Compra a proveedor, venta al cliente, ajuste de inventario..." required>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Registrar Movimiento
                        </button>
                        <a href="movimientos.php" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-times me-1"></i>Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
