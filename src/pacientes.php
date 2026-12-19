<?php
require_once __DIR__ . '/config/db.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

$puedeEditar = in_array($_SESSION['rol'], ['administrador', 'tecnico'], true);
$buscar = trim($_GET['buscar'] ?? '');
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

// Listado de pacientes con edad calculada y cantidad de dispositivos asignados
$sqlPacientes = "SELECT p.id_paciente, p.cedula, p.nombre, p.apellido,
                        fn_edad(p.fecha_nacimiento) AS edad, p.condicion,
                        COUNT(a.id_asignacion) AS total_dispositivos
                 FROM pacientes p
                 LEFT JOIN asignaciones a ON p.id_paciente = a.id_paciente
                 WHERE p.apellido LIKE :buscar
                 GROUP BY p.id_paciente, p.cedula, p.nombre, p.apellido, p.fecha_nacimiento, p.condicion
                 ORDER BY p.id_paciente ASC";
$stmt = $pdo->prepare($sqlPacientes);
$stmt->execute([':buscar' => '%' . $buscar . '%']);
$pacientes = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Pacientes</h2>
    <?php if ($puedeEditar): ?>
        <a href="paciente_form.php" class="btn btn-turquesa btn-sm"><i class="bi bi-person-plus me-1"></i>Nuevo Paciente</a>
    <?php endif; ?>
</div>

<?php if ($msg !== ''): ?>
    <div class="alert alert-success py-2"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="alert alert-danger py-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="GET" action="pacientes.php" class="row g-2 mb-3">
    <div class="col-sm-4">
        <input type="text" name="buscar" class="form-control form-control-sm" placeholder="Buscar por apellido..." value="<?= htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-turquesa"><i class="bi bi-search me-1"></i>Buscar</button>
        <a href="pacientes.php" class="btn btn-sm btn-outline-light">Limpiar</a>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover table-dark-custom align-middle mb-0">
            <thead>
                <tr><th>Cédula</th><th>Nombre</th><th>Edad</th><th>Condición</th><th>Dispositivos</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($pacientes as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['cedula'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($p['nombre'] . ' ' . $p['apellido'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $p['edad'] ?> años</td>
                    <td><?= htmlspecialchars($p['condicion'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge badge-asignado"><?= (int) $p['total_dispositivos'] ?></span></td>
                    <td>
                        <a href="paciente_ver.php?id=<?= (int) $p['id_paciente'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i> Ver</a>
                        <?php if ($puedeEditar): ?>
                            <a href="paciente_form.php?id=<?= (int) $p['id_paciente'] ?>" class="btn btn-sm btn-outline-light"><i class="bi bi-pencil"></i> Editar</a>
                            <form method="POST" action="paciente_eliminar.php" class="d-inline" onsubmit="return confirm('¿Eliminar paciente?');">
                                <input type="hidden" name="id" value="<?= (int) $p['id_paciente'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Eliminar</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
