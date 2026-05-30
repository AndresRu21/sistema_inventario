<?php
/**
 * Cerrar sesión
 * Destruye la sesión y redirige al login.
 */

session_start();
session_destroy();
header('Location: views/pages/login.php');
exit;
