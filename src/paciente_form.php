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
$prefijos = ['0412', '0414', '0416', '0422', '0424', '0426'];
$p = ['tipo_documento' => 'V', 'documento' => '', 'nombre' => '', 'apellido' => '', 'fecha_nacimiento' => '', 'prefijo_telefono' => '', 'num_telefono' => '', 'id_condicion' => 0, 'id_estilo' => 0];

// Catálogos para selects de condición médica y estilo de vida
$condiciones = $pdo->query('SELECT id_condicion, nombre FROM condiciones ORDER BY nombre')->fetchAll();
$estilos = $pdo->query('SELECT id_estilo, nombre FROM estilos_vida ORDER BY id_estilo')->fetchAll();

if ($id > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $sqlBuscar = 'SELECT * FROM pacientes WHERE id_paciente = :id';
    $stmt = $pdo->prepare($sqlBuscar);
    $stmt->execute([':id' => $id]);
    $fila = $stmt->fetch();
    if (!$fila) {
        header('Location: pacientes.php?error=Paciente+no+encontrado');
        exit;
    }
    $tel = (string) ($fila['telefono'] ?? '');
    $p = $fila;
    $p['prefijo_telefono'] = strlen($tel) === 11 ? substr($tel, 0, 4) : '';
    $p['num_telefono'] = strlen($tel) === 11 ? substr($tel, 4) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = [
        'tipo_documento' => $_POST['tipo_documento'] ?? '',
        'documento' => trim($_POST['documento'] ?? ''),
        'nombre' => trim($_POST['nombre'] ?? ''),
        'apellido' => trim($_POST['apellido'] ?? ''),
        'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? '',
        'prefijo_telefono' => $_POST['prefijo_telefono'] ?? '',
        'num_telefono' => trim($_POST['num_telefono'] ?? ''),
        'id_condicion' => (int) ($_POST['id_condicion'] ?? 0),
        'id_estilo' => (int) ($_POST['id_estilo'] ?? 0),
    ];

    $fechaObj = DateTime::createFromFormat('Y-m-d', $p['fecha_nacimiento']);
    $fechaValida = $fechaObj && $fechaObj->format('Y-m-d') === $p['fecha_nacimiento'] && $p['fecha_nacimiento'] <= date('Y-m-d');

    $stmtCond = $pdo->prepare('SELECT 1 FROM condiciones WHERE id_condicion = :id');
    $stmtCond->execute([':id' => $p['id_condicion']]);
    $stmtEst = $pdo->prepare('SELECT 1 FROM estilos_vida WHERE id_estilo = :id');
    $stmtEst->execute([':id' => $p['id_estilo']]);

    $telOk = true;
    $telefonoFinal = null;
    if ($p['prefijo_telefono'] !== '' || $p['num_telefono'] !== '') {
        if (!in_array($p['prefijo_telefono'], $prefijos, true) || !ctype_digit($p['num_telefono']) || strlen($p['num_telefono']) !== 7) {
            $telOk = false;
        } else {
            $telefonoFinal = $p['prefijo_telefono'] . $p['num_telefono'];
        }
    }

    if (!in_array($p['tipo_documento'], ['V', 'E'], true)) {
        $error = 'Seleccione un tipo de documento válido (V o E).';
    } elseif (!ctype_digit($p['documento']) || strlen($p['documento']) < 6 || strlen($p['documento']) > 10) {
        $error = 'El documento de identidad debe contener solo entre 6 y 10 dígitos.';
    } elseif ($p['nombre'] === '' || $p['apellido'] === '' || !$fechaValida) {
        $error = 'Complete nombre, apellido y una fecha de nacimiento válida no futura.';
    } elseif (mb_strlen($p['nombre']) > 50 || mb_strlen($p['apellido']) > 50) {
        $error = 'Nombre y apellido no deben superar los 50 caracteres.';
    } elseif (!$stmtCond->fetchColumn() || !$stmtEst->fetchColumn()) {
        $error = 'Seleccione una condición médica y un estilo de vida válidos.';
    } elseif (!$telOk) {
        $error = 'Teléfono inválido: seleccione un prefijo válido y 7 dígitos numéricos.';
    } else {
        try {
            $params = [
                ':tipo' => $p['tipo_documento'], ':doc' => $p['documento'],
                ':nombre' => $p['nombre'], ':apellido' => $p['apellido'],
                ':fecha' => $p['fecha_nacimiento'], ':tel' => $telefonoFinal,
                ':cond' => $p['id_condicion'], ':est' => $p['id_estilo'],
            ];
            if ($id > 0) {
                $sqlActualizar = 'UPDATE pacientes SET tipo_documento = :tipo, documento = :doc, nombre = :nombre, apellido = :apellido, fecha_nacimiento = :fecha, telefono = :tel, id_condicion = :cond, id_estilo = :est WHERE id_paciente = :id';
                $params[':id'] = $id;
                $pdo->prepare($sqlActualizar)->execute($params);
                header('Location: pacientes.php?msg=Paciente+actualizado');
            } else {
                $sqlInsertar = 'INSERT INTO pacientes (tipo_documento, documento, nombre, apellido, fecha_nacimiento, telefono, id_condicion, id_estilo) VALUES (:tipo, :doc, :nombre, :apellido, :fecha, :tel, :cond, :est)';
                $pdo->prepare($sqlInsertar)->execute($params);
                header('Location: pacientes.php?msg=Paciente+registrado');
            }
            exit;
        } catch (PDOException $e) {
            $error = ($e->getCode() === '23505') ? 'Ya existe un paciente con ese documento de identidad.' : 'Error al guardar el paciente.';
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
        <div class="col-md-4">
            <label class="form-label">Documento de identidad</label>
            <div class="input-group">
                <select name="tipo_documento" class="form-select" style="max-width: 145px;" required>
                    <option value="V" <?= $p['tipo_documento'] === 'V' ? 'selected' : '' ?>>V - Venezolano</option>
                    <option value="E" <?= $p['tipo_documento'] === 'E' ? 'selected' : '' ?>>E - Extranjero</option>
                </select>
                <input type="text" name="documento" class="form-control" inputmode="numeric" pattern="[0-9]{6,10}" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')" value="<?= htmlspecialchars($p['documento'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
        </div>
        <div class="col-md-4"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-control" maxlength="50" value="<?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Apellido</label><input type="text" name="apellido" class="form-control" maxlength="50" value="<?= htmlspecialchars($p['apellido'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Fecha de nacimiento</label><input type="date" name="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($p['fecha_nacimiento'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-md-4">
            <label class="form-label">Teléfono (opcional)</label>
            <div class="input-group">
                <select name="prefijo_telefono" class="form-select" style="max-width: 100px;">
                    <option value="">--</option>
                    <?php foreach ($prefijos as $pref): ?>
                        <option value="<?= $pref ?>" <?= $p['prefijo_telefono'] === $pref ? 'selected' : '' ?>><?= $pref ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="num_telefono" class="form-control" inputmode="numeric" pattern="[0-9]{7}" maxlength="7" oninput="this.value=this.value.replace(/[^0-9]/g,'')" placeholder="7 dígitos" value="<?= htmlspecialchars($p['num_telefono'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Condición médica</label>
            <select name="id_condicion" class="form-select" required>
                <option value="">Seleccione condición...</option>
                <?php foreach ($condiciones as $c): ?>
                    <option value="<?= (int) $c['id_condicion'] ?>" <?= (int) $p['id_condicion'] === (int) $c['id_condicion'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Estilo de vida</label>
            <select name="id_estilo" class="form-select" required>
                <option value="">Seleccione estilo...</option>
                <?php foreach ($estilos as $e): ?>
                    <option value="<?= (int) $e['id_estilo'] ?>" <?= (int) $p['id_estilo'] === (int) $e['id_estilo'] ? 'selected' : '' ?>><?= htmlspecialchars($e['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-turquesa"><i class="bi bi-save me-1"></i>Guardar</button>
            <a href="pacientes.php" class="btn btn-outline-light">Cancelar</a>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
