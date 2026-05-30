<?php

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

if (!es_admin()) {
    header('Location: productos.php');
    exit;
}

$ruta_assets = '../../assets';
$titulo = 'Agregar Producto - Sistema de Inventario';

$error = '';
$success = '';
$nombre = $descripcion = $categoria = '';
$precio = $stock = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $categoria   = trim($_POST['categoria'] ?? '');
    $precio      = floatval($_POST['precio'] ?? 0);
    $stock       = intval($_POST['stock'] ?? 0);

    if ($nombre === '') {
        $error = 'El nombre del producto es obligatorio.';
    } elseif ($categoria === '') {
        $error = 'La categoría es obligatoria.';
    } elseif ($precio <= 0) {
        $error = 'El precio debe ser mayor a 0.';
    } elseif ($stock < 0) {
        $error = 'El stock no puede ser negativo.';
    } else {
        // Procesar imagen
        $imagen_nombre = null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $error = 'Formato de imagen no válido. Permitidos: ' . implode(', ', $allowed);
            } elseif ($_FILES['imagen']['size'] > 2 * 1024 * 1024) {
                $error = 'La imagen no debe superar los 2MB.';
            } else {
                $imagen_nombre = uniqid('prod_') . '.' . $ext;
                $destino = __DIR__ . '/../../assets/img/productos/' . $imagen_nombre;
                if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
                    $error = 'Error al subir la imagen.';
                    $imagen_nombre = null;
                }
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, categoria, precio, stock, imagen)
                                   VALUES (:nombre, :descripcion, :categoria, :precio, :stock, :imagen)");
            $stmt->execute([
                ':nombre'      => $nombre,
                ':descripcion' => $descripcion,
                ':categoria'   => $categoria,
                ':precio'      => $precio,
                ':stock'       => $stock,
                ':imagen'      => $imagen_nombre,
            ]);

            $success = 'Producto agregado exitosamente.';
            $nombre = $descripcion = $categoria = '';
            $precio = $stock = 0;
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
        <span class="fw-bold ms-2">Agregar Producto</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0"><i class="fas fa-plus-circle me-2"></i>Agregar Producto</h4>
        <a href="productos.php" class="btn btn-outline-secondary">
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
            <h5 class="mb-0"><i class="fas fa-box me-2"></i>Datos del Producto</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                               value="<?php echo htmlspecialchars($nombre); ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="categoria" class="form-label">Categoría <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="categoria" name="categoria"
                               value="<?php echo htmlspecialchars($categoria); ?>"
                               placeholder="Ej: Electrónica, Muebles..."
                               list="lista-categorias" required>
                        <datalist id="lista-categorias">
                            <option value="Equipos de Cómputo">
                            <option value="Monitores">
                            <option value="Periféricos">
                            <option value="Impresión">
                            <option value="Muebles">
                            <option value="Redes">
                            <option value="Almacenamiento">
                        </datalist>
                    </div>

                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion"
                                  rows="3" placeholder="Descripción opcional del producto"><?php echo htmlspecialchars($descripcion); ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="precio" class="form-label">Precio <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="precio" name="precio"
                                   value="<?php echo $precio > 0 ? $precio : ''; ?>"
                                   step="0.01" min="0.01" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="stock" name="stock"
                               value="<?php echo $stock > 0 ? $stock : ''; ?>"
                               min="0" required>
                    </div>

                    <div class="col-12">
                        <label for="imagen" class="form-label">Imagen del Producto</label>
                        <input type="file" class="form-control" id="imagen" name="imagen"
                               accept="image/jpeg,image/png,image/gif,image/webp">
                        <small class="text-muted">Formatos: JPG, PNG, GIF, WebP. Máximo 2MB.</small>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Guardar Producto
                        </button>
                        <a href="productos.php" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-times me-1"></i>Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
