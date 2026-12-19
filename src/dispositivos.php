<?php
require_once __DIR__ . '/config/db.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

$puedeEditar = in_array($_SESSION['rol'], ['administrador', 'tecnico'], true);
$tipo = $_GET['tipo'] ?? '';
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

// Listado de dispositivos con filtro opcional por tipo y fecha de vencimiento
$sqlDispositivos = "SELECT d.id_dispositivo, d.nombre, d.tipo, d.zona_corporal, d.material, d.stock, d.fecha_vencimiento,
                           COUNT(a.id_asignacion) AS total_asignaciones
                    FROM dispositivos d
                    LEFT JOIN asignaciones a ON d.id_dispositivo = a.id_dispositivo
                    WHERE (:tipo1 = '' OR d.tipo = :tipo2)
                    GROUP BY d.id_dispositivo, d.nombre, d.tipo, d.zona_corporal, d.material, d.stock, d.fecha_vencimiento
                    ORDER BY d.id_dispositivo ASC";
$stmt = $pdo->prepare($sqlDispositivos);
$stmt->execute([':tipo1' => $tipo, ':tipo2' => $tipo]);
$dispositivos = $stmt->fetchAll();

$hoy = date('Y-m-d');
$en30Dias = date('Y-m-d', strtotime('+30 days'));

require_once __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Dispositivos</h2>
    <?php if ($puedeEditar): ?>
        <a href="dispositivo_form.php" class="btn btn-turquesa btn-sm"><i class="bi bi-plus-lg me-1"></i>Nuevo Dispositivo</a>
    <?php endif; ?>
</div>

<?php if ($msg !== ''): ?><div class="alert alert-success py-2"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

<form method="GET" action="dispositivos.php" class="row g-2 mb-3">
    <div class="col-sm-3">
        <select name="tipo" class="form-select form-select-sm">
            <option value="">Todos los tipos</option>
            <option value="protesis" <?= $tipo === 'protesis' ? 'selected' : '' ?>>Prótesis</option>
            <option value="ortesis" <?= $tipo === 'ortesis' ? 'selected' : '' ?>>Órtesis</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-turquesa"><i class="bi bi-funnel me-1"></i>Filtrar</button>
        <a href="dispositivos.php" class="btn btn-sm btn-outline-light">Limpiar</a>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover table-dark-custom align-middle mb-0">
            <thead>
                <tr><th>Nombre</th><th>Tipo</th><th>Zona corporal</th><th>Material</th><th>Stock</th><th>Vence</th><?php if ($puedeEditar): ?><th>Acciones</th><?php endif; ?></tr>
            </thead>
            <tbody>
            <?php foreach ($dispositivos as $d): ?>
                <?php
                if ($d['fecha_vencimiento'] < $hoy) {
                    $venceBadge = '<span class="badge bg-danger">Vencido</span>';
                } elseif ($d['fecha_vencimiento'] <= $en30Dias) {
                    $venceBadge = '<span class="badge bg-warning text-dark">Vence en ≤30 días</span>';
                } else {
                    $venceBadge = '<span class="badge bg-success">Vigente</span>';
                }
                ?>
                <tr>
                    <td><?= htmlspecialchars($d['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge badge-<?= htmlspecialchars($d['tipo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($d['tipo'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= htmlspecialchars($d['zona_corporal'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) ($d['material'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge <?= (int) $d['stock'] <= 1 ? 'bg-danger' : 'badge-ortesis' ?>"><?= (int) $d['stock'] ?></span></td>
                    <td><?= $venceBadge ?> <small class="text-muted ms-1"><?= htmlspecialchars($d['fecha_vencimiento'], ENT_QUOTES, 'UTF-8') ?></small></td>
                    <?php if ($puedeEditar): ?>
                    <td>
                        <a href="dispositivo_form.php?id=<?= (int) $d['id_dispositivo'] ?>" class="btn btn-sm btn-outline-light"><i class="bi bi-pencil"></i> Editar</a>
                        <form method="POST" action="dispositivo_eliminar.php" class="d-inline" onsubmit="return confirm('¿Eliminar dispositivo?');">
                            <input type="hidden" name="id" value="<?= (int) $d['id_dispositivo'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Eliminar</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
