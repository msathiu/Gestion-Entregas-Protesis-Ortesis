<?php
require_once __DIR__ . '/config/db.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

// 1. Asignaciones detalladas (vista v_asignaciones_detalle)
$sql1 = "SELECT id_asignacion, paciente, dispositivo, tipo, tecnico, fecha, estado
FROM v_asignaciones_detalle
ORDER BY id_asignacion DESC";

// 2. Pacientes sin dispositivos (LEFT JOIN + WHERE IS NULL)
$sql2 = "SELECT p.id_paciente, p.cedula, p.nombre, p.apellido, p.condicion
FROM pacientes p
LEFT JOIN asignaciones a ON p.id_paciente = a.id_paciente
WHERE a.id_asignacion IS NULL
ORDER BY p.id_paciente ASC";

// 3. Dispositivos nunca asignados (subconsulta NOT IN de consultas.sql)
$sql3 = "SELECT id_dispositivo, nombre, tipo, zona_corporal, stock
FROM dispositivos
WHERE id_dispositivo NOT IN (
    SELECT id_dispositivo
    FROM asignaciones
)
ORDER BY id_dispositivo ASC";

// 4. Pacientes con más de una asignación (CTE de consultas.sql)
$sql4 = "WITH conteo_asignaciones AS (
    SELECT p.id_paciente, p.nombre, p.apellido, COUNT(a.id_asignacion) AS total_asignaciones
    FROM pacientes p
    INNER JOIN asignaciones a ON p.id_paciente = a.id_paciente
    GROUP BY p.id_paciente, p.nombre, p.apellido
)
SELECT id_paciente, nombre, apellido, total_asignaciones
FROM conteo_asignaciones
WHERE total_asignaciones > 1
ORDER BY total_asignaciones DESC";

$reportes = [
    ['titulo' => '1. Asignaciones detalladas (v_asignaciones_detalle)', 'sql' => $sql1, 'filas' => $pdo->query($sql1)->fetchAll()],
    ['titulo' => '2. Pacientes sin dispositivos (LEFT JOIN ... IS NULL)', 'sql' => $sql2, 'filas' => $pdo->query($sql2)->fetchAll()],
    ['titulo' => '3. Dispositivos nunca asignados (Subconsulta NOT IN)', 'sql' => $sql3, 'filas' => $pdo->query($sql3)->fetchAll()],
    ['titulo' => '4. Pacientes con más de una asignación (CTE)', 'sql' => $sql4, 'filas' => $pdo->query($sql4)->fetchAll()],
];

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="h4 mb-4">Reportes SQL</h2>

<?php foreach ($reportes as $rep): ?>
<div class="card p-3 mb-4">
    <h5 class="h6 mb-2"><?= htmlspecialchars($rep['titulo'], ENT_QUOTES, 'UTF-8') ?></h5>
    <pre class="sql-pre p-2 rounded small mb-3"><?= htmlspecialchars($rep['sql'], ENT_QUOTES, 'UTF-8') ?></pre>
    <?php if (empty($rep['filas'])): ?>
        <p class="text-muted small mb-0">Sin resultados.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm table-hover table-dark-custom mb-0">
                <thead><tr><?php foreach (array_keys($rep['filas'][0]) as $col): ?><th><?= htmlspecialchars($col, ENT_QUOTES, 'UTF-8') ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                <?php foreach ($rep['filas'] as $fila): ?>
                    <tr><?php foreach ($fila as $val): ?><td><?= htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8') ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
