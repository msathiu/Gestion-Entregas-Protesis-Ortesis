<?php
require_once __DIR__ . '/config/db.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
if (!in_array($_SESSION['rol'], ['administrador', 'tecnico'], true)) {
    header('Location: pacientes.php?error=Acceso+denegado');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pacientes.php?error=Método+no+permitido');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: pacientes.php?error=ID+inválido');
    exit;
}

// Verificar si el paciente tiene asignaciones antes de eliminar
$sqlContar = 'SELECT COUNT(*) FROM asignaciones WHERE id_paciente = :id';
$stmt = $pdo->prepare($sqlContar);
$stmt->execute([':id' => $id]);

if ((int) $stmt->fetchColumn() > 0) {
    header('Location: pacientes.php?error=No+se+puede+eliminar:+el+paciente+tiene+asignaciones');
    exit;
}

$sqlEliminar = 'DELETE FROM pacientes WHERE id_paciente = :id';
$stmt = $pdo->prepare($sqlEliminar);
$stmt->execute([':id' => $id]);

header('Location: pacientes.php?msg=Paciente+eliminado');
exit;
