<?php

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

if (!es_admin()) {
    header('Location: productos.php');
    exit;
}

$ruta_assets = '../../assets';
$titulo = 'Editar Producto - Sistema de Inventario';

$id = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute([':id' => $id]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: productos.php');
    exit;
}

$error = '';
$success = '';
$imagen_actual = $producto['imagen'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $categoria   = trim($_POST['categoria'] ?? '');
    $precio      = floatval($_POST['precio'] ?? 0);
    $stock       = intval($_POST['stock'] ?? 0);
    $eliminar_img = isset($_POST['eliminar_imagen']);

    if ($nombre === '') {
        $error = 'El nombre del producto es obligatorio.';
    } elseif ($categoria === '') {
        $error = 'La categoría es obligatoria.';
    } elseif ($precio <= 0) {
        $error = 'El precio debe ser mayor a 0.';
    } elseif ($stock < 0) {
        $error = 'El stock no puede ser negativo.';
    } else {
        $imagen_nombre = $imagen_actual;

        // Eliminar imagen si se solicitó
        if ($eliminar_img && $imagen_actual) {
            $ruta_img = __DIR__ . '/../../assets/img/productos/' . $imagen_actual;
            if (file_exists($ruta_img)) unlink($ruta_img);
            $imagen_nombre = null;
        }

        // Subir nueva imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $error = 'Formato de imagen no válido. Permitidos: ' . implode(', ', $allowed);
            } elseif ($_FILES['imagen']['size'] > 2 * 1024 * 1024) {
                $error = 'La imagen no debe superar los 2MB.';
            } else {
                // Eliminar imagen anterior
                if ($imagen_actual) {
                    $ruta_ant = __DIR__ . '/../../assets/img/productos/' . $imagen_actual;
                    if (file_exists($ruta_ant)) unlink($ruta_ant);
                }
                $imagen_nombre = uniqid('prod_') . '.' . $ext;
                move_uploaded_file($_FILES['imagen']['tmp_name'], __DIR__ . '/../../assets/img/productos/' . $imagen_nombre);
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("UPDATE productos SET nombre=:nombre, descripcion=:descripcion,
                                    categoria=:categoria, precio=:precio, stock=:stock, imagen=:imagen
                                    WHERE id=:id");
            $stmt->execute([
                ':nombre'      => $nombre,
                ':descripcion' => $descripcion,
                ':categoria'   => $categoria,
                ':precio'      => $precio,
                ':stock'       => $stock,
                ':imagen'      => $imagen_nombre,
                ':id'          => $id,
            ]);

            $success = 'Producto actualizado exitosamente.';
            $producto['nombre'] = $nombre;
            $producto['descripcion'] = $descripcion;
            $producto['categoria'] = $categoria;
            $producto['precio'] = $precio;
            $producto['stock'] = $stock;
            $producto['imagen'] = $imagen_nombre;
            $imagen_actual = $imagen_nombre;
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
        <span class="fw-bold ms-2">Editar Producto</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0"><i class="fas fa-edit me-2"></i>Editar Producto</h4>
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
            <h5 class="mb-0">
                <i class="fas fa-box me-2"></i>Editando: <?php echo htmlspecialchars($producto['nombre']); ?>
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                               value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="categoria" class="form-label">Categoría <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="categoria" name="categoria"
                               value="<?php echo htmlspecialchars($producto['categoria']); ?>"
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
                                  rows="3"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="precio" class="form-label">Precio <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="precio" name="precio"
                                   value="<?php echo $producto['precio']; ?>"
                                   step="0.01" min="0.01" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="stock" name="stock"
                               value="<?php echo $producto['stock']; ?>" min="0" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Imagen del Producto</label>
                        <?php if ($imagen_actual): ?>
                            <?php
                                $ruta_img = '../../assets/img/productos/' . $imagen_actual;
                                $ruta_file = __DIR__ . '/../../assets/img/productos/' . $imagen_actual;
                            ?>
                            <?php if (file_exists($ruta_file)): ?>
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <img src="<?php echo $ruta_img; ?>" alt="Imagen actual"
                                         class="rounded" style="width:80px;height:80px;object-fit:cover;">
                                    <div>
                                        <p class="mb-1">Imagen actual</p>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="eliminar_imagen"
                                                   name="eliminar_imagen">
                                            <label class="form-check-label text-danger" for="eliminar_imagen">
                                                Eliminar imagen
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="imagen" name="imagen"
                               accept="image/jpeg,image/png,image/gif,image/webp">
                        <small class="text-muted">Formatos: JPG, PNG, GIF, WebP. Máximo 2MB.</small>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Actualizar Producto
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
