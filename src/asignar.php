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

$idPaciente = (int) ($_POST['id_paciente'] ?? 0);
$idAsignacion = (int) ($_POST['id_asignacion'] ?? 0);

// Cambio de estado de una asignación existente
if ($idAsignacion > 0) {
    $estado = $_POST['estado'] ?? '';
    if (!in_array($estado, ['asignado', 'entregado', 'devuelto'], true)) {
        header("Location: paciente_ver.php?id=$idPaciente&error=Estado+inválido");
        exit;
    }
    $sqlEstado = 'UPDATE asignaciones SET estado = :estado WHERE id_asignacion = :id';
    $stmt = $pdo->prepare($sqlEstado);
    $stmt->execute([':estado' => $estado, ':id' => $idAsignacion]);
    header("Location: paciente_ver.php?id=$idPaciente&msg=Estado+actualizado");
    exit;
}

// Validar y consumir token para evitar doble envío del formulario de asignar
$token = $_POST['token'] ?? '';
$tokenSesion = $_SESSION['token_asignar'] ?? '';
unset($_SESSION['token_asignar']);
if ($tokenSesion === '' || !hash_equals($tokenSesion, $token)) {
    header("Location: paciente_ver.php?id=$idPaciente&error=Envío+duplicado+o+sesión+expirada");
    exit;
}

// Nueva asignación: comprobar vencimiento y ejecutar procedimiento en transacción
$idDispositivo = (int) ($_POST['id_dispositivo'] ?? 0);
$observaciones = trim($_POST['observaciones'] ?? '') ?: null;
if ($observaciones !== null && mb_strlen($observaciones) > 200) {
    header('Location: paciente_ver.php?id=' . $idPaciente . '&error=' . urlencode('Observaciones no deben superar 200 caracteres.'));
    exit;
}

$sqlDisp = 'SELECT stock, fecha_vencimiento FROM dispositivos WHERE id_dispositivo = :id';
$stmtDisp = $pdo->prepare($sqlDisp);
$stmtDisp->execute([':id' => $idDispositivo]);
$disp = $stmtDisp->fetch();
if (!$disp) {
    header("Location: paciente_ver.php?id=$idPaciente&error=Dispositivo+no+encontrado");
    exit;
}
if ($disp['fecha_vencimiento'] < date('Y-m-d')) {
    header("Location: paciente_ver.php?id=$idPaciente&error=Dispositivo+vencido");
    exit;
}

try {
    $pdo->beginTransaction();
    $sqlCall = 'CALL sp_asignar_dispositivo(:paciente, :dispositivo, :usuario, :obs)';
    $stmt = $pdo->prepare($sqlCall);
    $stmt->execute([
        ':paciente' => $idPaciente,
        ':dispositivo' => $idDispositivo,
        ':usuario' => (int) $_SESSION['id_usuario'],
        ':obs' => $observaciones,
    ]);
    $pdo->commit();
    header("Location: paciente_ver.php?id=$idPaciente&msg=Dispositivo+asignado");
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $mensaje = str_contains($e->getMessage(), 'Sin stock') ? 'Sin stock' : 'Error al asignar dispositivo';
    header('Location: paciente_ver.php?id=' . $idPaciente . '&error=' . urlencode($mensaje));
}
exit;
