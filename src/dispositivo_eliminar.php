<?php
require_once __DIR__ . '/config/db.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
if (!in_array($_SESSION['rol'], ['administrador', 'tecnico'], true)) {
    header('Location: dispositivos.php?error=Acceso+denegado');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dispositivos.php?error=Método+no+permitido');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: dispositivos.php?error=ID+inválido');
    exit;
}

// Bloquear eliminación si el dispositivo posee asignaciones registradas
$sqlContar = 'SELECT COUNT(*) FROM asignaciones WHERE id_dispositivo = :id';
$stmt = $pdo->prepare($sqlContar);
$stmt->execute([':id' => $id]);

if ((int) $stmt->fetchColumn() > 0) {
    header('Location: dispositivos.php?error=No+se+puede+eliminar:+el+dispositivo+tiene+asignaciones');
    exit;
}

$sqlEliminar = 'DELETE FROM dispositivos WHERE id_dispositivo = :id';
$stmt = $pdo->prepare($sqlEliminar);
$stmt->execute([':id' => $id]);

header('Location: dispositivos.php?msg=Dispositivo+eliminado');
exit;
