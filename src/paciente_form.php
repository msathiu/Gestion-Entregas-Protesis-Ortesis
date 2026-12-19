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

$id = (int) ($_GET['id'] ?? $_POST['id_paciente'] ?? 0);
$error = '';
$p = ['cedula' => '', 'nombre' => '', 'apellido' => '', 'fecha_nacimiento' => '', 'telefono' => '', 'condicion' => ''];

// Si hay ID por GET, cargar datos actuales para editar
if ($id > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $sqlBuscar = 'SELECT * FROM pacientes WHERE id_paciente = :id';
    $stmt = $pdo->prepare($sqlBuscar);
    $stmt->execute([':id' => $id]);
    $p = $stmt->fetch();
    if (!$p) {
        header('Location: pacientes.php?error=Paciente+no+encontrado');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = [
        'cedula' => trim($_POST['cedula'] ?? ''),
        'nombre' => trim($_POST['nombre'] ?? ''),
        'apellido' => trim($_POST['apellido'] ?? ''),
        'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? '',
        'telefono' => trim($_POST['telefono'] ?? '') ?: null,
        'condicion' => trim($_POST['condicion'] ?? ''),
    ];

    $fechaObj = DateTime::createFromFormat('Y-m-d', $p['fecha_nacimiento']);
    $fechaValida = $fechaObj && $fechaObj->format('Y-m-d') === $p['fecha_nacimiento'] && $p['fecha_nacimiento'] <= date('Y-m-d');

    if ($p['cedula'] === '' || $p['nombre'] === '' || $p['apellido'] === '' || $p['condicion'] === '' || !$fechaValida) {
        $error = 'Complete todos los campos obligatorios con una fecha de nacimiento válida no futura.';
    } elseif (mb_strlen($p['cedula']) > 15 || mb_strlen($p['nombre']) > 50 || mb_strlen($p['apellido']) > 50 || mb_strlen((string) $p['telefono']) > 20 || mb_strlen($p['condicion']) > 100) {
        $error = 'Uno o más campos superan la longitud máxima permitida (cédula 15, nombre/apellido 50, teléfono 20, condición 100).';
    } else {
        try {
            if ($id > 0) {
                $sqlActualizar = 'UPDATE pacientes SET cedula = :cedula, nombre = :nombre, apellido = :apellido, fecha_nacimiento = :fecha, telefono = :telefono, condicion = :condicion WHERE id_paciente = :id';
                $stmt = $pdo->prepare($sqlActualizar);
                $stmt->execute([':cedula' => $p['cedula'], ':nombre' => $p['nombre'], ':apellido' => $p['apellido'], ':fecha' => $p['fecha_nacimiento'], ':telefono' => $p['telefono'], ':condicion' => $p['condicion'], ':id' => $id]);
                header('Location: pacientes.php?msg=Paciente+actualizado');
            } else {
                $sqlInsertar = 'INSERT INTO pacientes (cedula, nombre, apellido, fecha_nacimiento, telefono, condicion) VALUES (:cedula, :nombre, :apellido, :fecha, :telefono, :condicion)';
                $stmt = $pdo->prepare($sqlInsertar);
                $stmt->execute([':cedula' => $p['cedula'], ':nombre' => $p['nombre'], ':apellido' => $p['apellido'], ':fecha' => $p['fecha_nacimiento'], ':telefono' => $p['telefono'], ':condicion' => $p['condicion']]);
                header('Location: pacientes.php?msg=Paciente+registrado');
            }
            exit;
        } catch (PDOException $e) {
            $error = ($e->getCode() === '23505') ? 'Ya existe un paciente con esa cédula.' : 'Error al guardar el paciente.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="h4 mb-3"><?= $id > 0 ? 'Editar Paciente' : 'Nuevo Paciente' ?></h2>
<?php if ($error !== ''): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<div class="card p-4">
    <form method="POST" action="paciente_form.php" class="row g-3">
        <input type="hidden" name="id_paciente" value="<?= $id ?>">
        <div class="col-md-4"><label class="form-label">Cédula</label><input type="text" name="cedula" class="form-control" maxlength="15" value="<?= htmlspecialchars($p['cedula'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-control" maxlength="50" value="<?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Apellido</label><input type="text" name="apellido" class="form-control" maxlength="50" value="<?= htmlspecialchars($p['apellido'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Fecha de nacimiento</label><input type="date" name="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($p['fecha_nacimiento'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Teléfono</label><input type="text" name="telefono" class="form-control" maxlength="20" value="<?= htmlspecialchars((string) $p['telefono'], ENT_QUOTES, 'UTF-8') ?>"></div>
        <div class="col-md-4"><label class="form-label">Condición</label><input type="text" name="condicion" class="form-control" maxlength="100" value="<?= htmlspecialchars($p['condicion'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-12">
            <button type="submit" class="btn btn-turquesa"><i class="bi bi-save me-1"></i>Guardar</button>
            <a href="pacientes.php" class="btn btn-outline-light">Cancelar</a>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
