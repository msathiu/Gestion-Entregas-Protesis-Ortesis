<?php
require_once __DIR__ . '/config/db.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);
$puedeEditar = in_array($_SESSION['rol'], ['administrador', 'tecnico'], true);
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

$sqlPaciente = "SELECT p.*, fn_edad(p.fecha_nacimiento) AS edad,
                       c.nombre AS condicion, e.nombre AS estilo_vida
                FROM pacientes p
                INNER JOIN condiciones c ON p.id_condicion = c.id_condicion
                INNER JOIN estilos_vida e ON p.id_estilo = e.id_estilo
                WHERE p.id_paciente = :id";
$stmt = $pdo->prepare($sqlPaciente);
$stmt->execute([':id' => $id]);
$paciente = $stmt->fetch();
if (!$paciente) {
    header('Location: pacientes.php?error=Paciente+no+encontrado');
    exit;
}

// Asignaciones del paciente consultando la vista v_asignaciones_detalle
$sqlAsig = 'SELECT id_asignacion, dispositivo, tipo, tecnico, fecha, estado FROM v_asignaciones_detalle WHERE paciente = :nombre ORDER BY id_asignacion DESC';
$stmt = $pdo->prepare($sqlAsig);
$stmt->execute([':nombre' => $paciente['nombre'] . ' ' . $paciente['apellido']]);
$asignaciones = $stmt->fetchAll();

// Solo dispositivos vigentes con stock > 0
$sqlDisp = 'SELECT id_dispositivo, nombre, stock, fecha_vencimiento FROM dispositivos WHERE stock > 0 AND fecha_vencimiento >= CURRENT_DATE ORDER BY nombre ASC';
$disponibles = $pdo->query($sqlDisp)->fetchAll();

// Token de un solo uso para evitar doble envío al asignar
$_SESSION['token_asignar'] = bin2hex(random_bytes(16));
$telFmt = !empty($paciente['telefono']) ? substr($paciente['telefono'], 0, 4) . '-' . substr($paciente['telefono'], 4) : '-';

require_once __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Ficha del Paciente</h2>
    <a href="pacientes.php" class="btn btn-sm btn-outline-light"><i class="bi bi-arrow-left me-1"></i>Volver</a>
</div>
<?php if ($msg !== ''): ?><div class="alert alert-success py-2"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

<div class="card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-4"><strong>Nombre:</strong> <?= htmlspecialchars($paciente['nombre'] . ' ' . $paciente['apellido'], ENT_QUOTES, 'UTF-8') ?></div>
        <div class="col-md-4"><strong>Documento de identidad:</strong> <?= htmlspecialchars($paciente['tipo_documento'] . '-' . $paciente['documento'], ENT_QUOTES, 'UTF-8') ?></div>
        <div class="col-md-4"><strong>Edad:</strong> <?= (int) $paciente['edad'] ?> años</div>
        <div class="col-md-4"><strong>Teléfono:</strong> <?= htmlspecialchars($telFmt, ENT_QUOTES, 'UTF-8') ?></div>
        <div class="col-md-4"><strong>Condición:</strong> <?= htmlspecialchars($paciente['condicion'], ENT_QUOTES, 'UTF-8') ?></div>
        <div class="col-md-4"><strong>Estilo de vida:</strong> <?= htmlspecialchars($paciente['estilo_vida'], ENT_QUOTES, 'UTF-8') ?></div>
    </div>
</div>

<?php if ($puedeEditar): ?>
<div class="card p-3 mb-4">
    <h5 class="h6 mb-3">Asignar dispositivo</h5>
    <form method="POST" action="asignar.php" class="row g-2">
        <input type="hidden" name="id_paciente" value="<?= $id ?>">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_asignar'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="col-md-5">
            <select name="id_dispositivo" class="form-select form-select-sm" required>
                <option value="">Seleccione dispositivo vigente con stock...</option>
                <?php foreach ($disponibles as $disp): ?>
                    <option value="<?= (int) $disp['id_dispositivo'] ?>"><?= htmlspecialchars($disp['nombre'], ENT_QUOTES, 'UTF-8') ?> (Stock: <?= (int) $disp['stock'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-5"><input type="text" name="observaciones" class="form-control form-control-sm" maxlength="200" placeholder="Observaciones (opcional)"></div>
        <div class="col-md-2"><button type="submit" class="btn btn-sm btn-turquesa w-100"><i class="bi bi-check2-circle me-1"></i>Asignar</button></div>
    </form>
</div>
<?php endif; ?>

<div class="card p-3">
    <h5 class="h6 mb-3">Asignaciones registradas</h5>
    <div class="table-responsive">
    <table class="table table-sm table-hover table-dark-custom align-middle mb-0">
        <thead><tr><th>Dispositivo</th><th>Tipo</th><th>Técnico</th><th>Fecha</th><th>Estado</th></tr></thead>
        <tbody>
        <?php foreach ($asignaciones as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['dispositivo'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><span class="badge badge-<?= htmlspecialchars($a['tipo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($a['tipo'], ENT_QUOTES, 'UTF-8') ?></span></td>
                <td><?= htmlspecialchars($a['tecnico'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($a['fecha'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                <?php if ($puedeEditar): ?>
                    <form method="POST" action="asignar.php" class="d-flex gap-1">
                        <input type="hidden" name="id_paciente" value="<?= $id ?>">
                        <input type="hidden" name="id_asignacion" value="<?= (int) $a['id_asignacion'] ?>">
                        <select name="estado" class="form-select form-select-sm w-auto">
                            <?php foreach (['asignado', 'entregado', 'devuelto'] as $est): ?>
                                <option value="<?= $est ?>" <?= $a['estado'] === $est ? 'selected' : '' ?>><?= $est ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-info">OK</button>
                    </form>
                <?php else: ?>
                    <span class="badge badge-<?= htmlspecialchars($a['estado'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($a['estado'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
