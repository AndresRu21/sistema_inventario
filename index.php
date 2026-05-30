<?php
/**
 * Punto de entrada principal
 * Redirige al login o al dashboard según la sesión.
 */

session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: views/pages/dashboard.php');
} else {
    header('Location: views/pages/login.php');
}
exit;
