<?php

$pagina_actual = basename($_SERVER['PHP_SELF']);
?>

<aside id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-boxes-stacked sidebar-logo-icon"></i>
        <span class="sidebar-brand">Inventario</span>
    </div>

    <nav class="sidebar-nav">
        <a href="dashboard.php" class="sidebar-link <?php echo $pagina_actual === 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <a href="productos.php" class="sidebar-link <?php echo $pagina_actual === 'productos.php' ? 'active' : ''; ?>">
            <i class="fas fa-box"></i>
            <span>Productos</span>
        </a>

        <?php if (es_admin()): ?>
            <a href="producto_crear.php" class="sidebar-link <?php echo $pagina_actual === 'producto_crear.php' ? 'active' : ''; ?>">
                <i class="fas fa-plus-circle"></i>
                <span>Agregar Producto</span>
            </a>

            <div class="sidebar-divider"></div>

            <a href="movimientos.php" class="sidebar-link <?php echo strpos($pagina_actual, 'movimiento') !== false ? 'active' : ''; ?>">
                <i class="fas fa-clock-rotate"></i>
                <span>Movimientos</span>
            </a>
        <?php endif; ?>

        <div class="sidebar-divider"></div>

        <a href="perfil.php" class="sidebar-link <?php echo $pagina_actual === 'perfil.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-cog"></i>
            <span>Mi Perfil</span>
        </a>

        <a href="../../logout.php" class="sidebar-link">
            <i class="fas fa-right-from-bracket"></i>
            <span>Cerrar Sesión</span>
        </a>
    </nav>
</aside>

<div id="sidebar-overlay" class="sidebar-overlay"></div>
