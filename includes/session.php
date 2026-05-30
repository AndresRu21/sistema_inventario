<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Verificar rol desde la BD en cada carga
require_once __DIR__ . '/../config/database.php';
$stmt = $pdo->prepare("SELECT id, usuario, rol FROM usuarios WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $_SESSION['usuario_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$_SESSION['usuario_nombre'] = $user['usuario'];
$_SESSION['usuario_rol'] = $user['rol'];

function es_admin(): bool {
    return ($_SESSION['usuario_rol'] ?? '') === 'admin';
}

function es_vendedor(): bool {
    return ($_SESSION['usuario_rol'] ?? '') === 'vendedor';
}
