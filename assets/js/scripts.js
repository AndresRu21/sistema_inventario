/**
 * Sistema de Inventario - Scripts personalizados
 */

document.addEventListener('DOMContentLoaded', function () {
    // ============================================================
    // Toggle del sidebar en dispositivos móviles
    // ============================================================
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const toggleBtn = document.getElementById('sidebarToggle');

    function toggleSidebar() {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', toggleSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', toggleSidebar);
    }

    // ============================================================
    // Auto-ocultar alertas después de 5 segundos
    // ============================================================
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // ============================================================
    // Activar tooltips de Bootstrap
    // ============================================================
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    if (tooltips.length) {
        tooltips.forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }

    // ============================================================
    // Confirmación antes de eliminar (seguridad extra)
    // ============================================================
    const deleteForms = document.querySelectorAll('form[action*="eliminar"]');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm('¿Estás seguro de eliminar este producto?')) {
                e.preventDefault();
            }
        });
    });

    // ============================================================
    // Detectar parámetro "eliminado" en la URL y mostrar mensaje
    // ============================================================
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('eliminado') === '1') {
        const container = document.querySelector('.main-content > .card') ||
                          document.querySelector('.main-content');
        if (container) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>Producto eliminado exitosamente.' +
                                 '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            container.parentNode.insertBefore(alertDiv, container);

            setTimeout(function () {
                const bsAlert = new bootstrap.Alert(alertDiv);
                bsAlert.close();
                // Limpiar el parámetro de la URL sin recargar
                const url = new URL(window.location);
                url.searchParams.delete('eliminado');
                window.history.replaceState({}, '', url);
            }, 4000);
        }
    }
});
