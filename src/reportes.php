<?php
require_once __DIR__ . '/config/db.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

// Consultas cortas para gráficos
$sqlG1 = 'SELECT tipo, COUNT(*) AS total FROM dispositivos GROUP BY tipo';
$dispTipo = $pdo->query($sqlG1)->fetchAll();

$sqlG2 = 'SELECT zona_corporal, COUNT(*) AS total FROM dispositivos GROUP BY zona_corporal ORDER BY total DESC';
$dispZona = $pdo->query($sqlG2)->fetchAll();

$sqlG3 = 'SELECT estado, COUNT(*) AS total FROM asignaciones GROUP BY estado ORDER BY total DESC';
$asigEstado = $pdo->query($sqlG3)->fetchAll();

$sqlG4 = 'SELECT c.nombre, COUNT(p.id_paciente) AS total FROM condiciones c INNER JOIN pacientes p ON c.id_condicion = p.id_condicion GROUP BY c.nombre ORDER BY total DESC';
$pacCondicion = $pdo->query($sqlG4)->fetchAll();

$sqlG5 = 'SELECT e.nombre, COUNT(p.id_paciente) AS total FROM estilos_vida e INNER JOIN pacientes p ON e.id_estilo = p.id_estilo GROUP BY e.id_estilo, e.nombre ORDER BY total DESC';
$pacEstilo = $pdo->query($sqlG5)->fetchAll();

$sqlG6 = 'SELECT nombre, stock FROM dispositivos ORDER BY stock ASC, nombre ASC';
$stockLista = $pdo->query($sqlG6)->fetchAll();

$sqlG7 = "SELECT to_char(fecha_asignacion, 'YYYY-MM') AS mes, COUNT(*) AS total FROM asignaciones GROUP BY mes ORDER BY mes ASC";
$asigMes = $pdo->query($sqlG7)->fetchAll();

$sqlVencer = "SELECT nombre, tipo, stock, fecha_vencimiento FROM dispositivos WHERE fecha_vencimiento <= CURRENT_DATE + INTERVAL '30 days' ORDER BY fecha_vencimiento ASC";
$porVencer = $pdo->query($sqlVencer)->fetchAll();

// 4 tablas de reportes existentes (con documento y JOIN a condiciones)
$sql1 = "SELECT id_asignacion, paciente, dispositivo, tipo, tecnico, fecha, estado
FROM v_asignaciones_detalle
ORDER BY id_asignacion DESC";

$sql2 = "SELECT p.id_paciente, p.tipo_documento || '-' || p.documento AS documento, p.nombre, p.apellido, c.nombre AS condicion
FROM pacientes p
INNER JOIN condiciones c ON p.id_condicion = c.id_condicion
LEFT JOIN asignaciones a ON p.id_paciente = a.id_paciente
WHERE a.id_asignacion IS NULL
ORDER BY p.id_paciente ASC";

$sql3 = "SELECT id_dispositivo, nombre, tipo, zona_corporal, stock
FROM dispositivos
WHERE id_dispositivo NOT IN (
    SELECT id_dispositivo
    FROM asignaciones
)
ORDER BY id_dispositivo ASC";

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
<h2 class="h4 mb-4">Reportes y Analítica</h2>

<div class="row g-4 mb-4">
    <!-- Gráfico 1: Dona Prótesis vs Órtesis -->
    <div class="col-12 col-lg-6">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Dispositivos: Prótesis vs Órtesis</h5>
            <?php $totDisp = array_sum(array_column($dispTipo, 'total')); ?>
            <?php if ($totDisp === 0): ?><p class="text-muted small mb-0">Sin datos</p><?php else: ?>
                <?php
                $mapT = array_column($dispTipo, 'total', 'tipo');
                $nProt = (int) ($mapT['protesis'] ?? 0);
                $nOrt = (int) ($mapT['ortesis'] ?? 0);
                $pctP = round(($nProt / $totDisp) * 100);
                ?>
                <div class="d-flex flex-column align-items-center my-auto">
                    <div class="dona-chart mb-3" style="background: conic-gradient(var(--azul) 0% <?= $pctP ?>%, var(--turquesa) <?= $pctP ?>% 100%);">
                        <div class="dona-hole"><span class="fs-4 fw-bold"><?= $totDisp ?></span><small class="text-muted">Total</small></div>
                    </div>
                    <div class="d-flex gap-3 small">
                        <span><span class="badge badge-protesis me-1">&nbsp;</span>Prótesis: <?= $nProt ?></span>
                        <span><span class="badge badge-ortesis me-1">&nbsp;</span>Órtesis: <?= $nOrt ?></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Gráfico 2: Barras horizontales por zona corporal -->
    <div class="col-12 col-lg-6">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Dispositivos por zona corporal</h5>
            <?php if (empty($dispZona)): ?><p class="text-muted small mb-0">Sin datos</p><?php else: ?>
                <?php $maxZ = max(array_column($dispZona, 'total')); ?>
                <?php foreach ($dispZona as $z): ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1"><span><?= htmlspecialchars($z['zona_corporal'], ENT_QUOTES, 'UTF-8') ?></span><span><?= (int) $z['total'] ?></span></div>
                        <div class="progress" style="height: 10px; background-color: var(--panel-2);">
                            <div class="progress-bar" style="width: <?= round(($z['total'] / $maxZ) * 100) ?>%; background: linear-gradient(90deg, var(--azul), var(--turquesa));"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Gráfico 3: Barras asignaciones por estado -->
    <div class="col-12 col-lg-6">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Asignaciones por estado</h5>
            <?php if (empty($asigEstado)): ?><p class="text-muted small mb-0">Sin datos</p><?php else: ?>
                <?php $maxE = max(array_column($asigEstado, 'total')); ?>
                <div class="d-flex align-items-end justify-content-around pt-3" style="height: 170px;">
                    <?php foreach ($asigEstado as $e): ?>
                        <?php $h = max(12, round(($e['total'] / $maxE) * 110)); ?>
                        <div class="text-center" style="width: 75px;">
                            <div class="small fw-bold mb-1"><?= (int) $e['total'] ?></div>
                            <div class="mx-auto rounded-top badge-<?= htmlspecialchars($e['estado'], ENT_QUOTES, 'UTF-8') ?>" style="width: 38px; height: <?= $h ?>px;"></div>
                            <small class="text-muted d-block mt-1"><?= htmlspecialchars($e['estado'], ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Gráfico 4: Barras pacientes por condición -->
    <div class="col-12 col-lg-6">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Pacientes por condición</h5>
            <?php if (empty($pacCondicion)): ?><p class="text-muted small mb-0">Sin datos</p><?php else: ?>
                <?php $maxC = max(array_column($pacCondicion, 'total')); ?>
                <?php foreach ($pacCondicion as $c): ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1"><span><?= htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') ?></span><span><?= (int) $c['total'] ?></span></div>
                        <div class="progress" style="height: 10px; background-color: var(--panel-2);">
                            <div class="progress-bar" style="width: <?= round(($c['total'] / $maxC) * 100) ?>%; background-color: var(--turquesa);"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Gráfico 5: Dona pacientes por estilo de vida -->
    <div class="col-12 col-lg-6">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Pacientes por estilo de vida</h5>
            <?php $totPac = array_sum(array_column($pacEstilo, 'total')); ?>
            <?php if ($totPac === 0): ?><p class="text-muted small mb-0">Sin datos</p><?php else: ?>
                <?php
                $colores = ['#2e86de', '#1abc9c', '#54a0ff', '#00cec9'];
                $tramos = [];
                $acum = 0;
                foreach ($pacEstilo as $idx => $es) {
                    $pct = ($es['total'] / $totPac) * 100;
                    $col = $colores[$idx % count($colores)];
                    $tramos[] = $col . ' ' . round($acum, 1) . '% ' . round($acum + $pct, 1) . '%';
                    $acum += $pct;
                }
                ?>
                <div class="d-flex flex-column align-items-center my-auto">
                    <div class="dona-chart mb-3" style="background: conic-gradient(<?= implode(', ', $tramos) ?>);">
                        <div class="dona-hole"><span class="fs-4 fw-bold"><?= $totPac ?></span><small class="text-muted">Pacientes</small></div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center gap-2 small">
                        <?php foreach ($pacEstilo as $idx => $es): ?>
                            <span><span class="badge me-1" style="background-color: <?= $colores[$idx % count($colores)] ?>;">&nbsp;</span><?= htmlspecialchars($es['nombre'], ENT_QUOTES, 'UTF-8') ?>: <?= (int) $es['total'] ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Gráfico 6: Barras de progreso stock por dispositivo -->
    <div class="col-12 col-lg-6">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Stock por dispositivo</h5>
            <?php if (empty($stockLista)): ?><p class="text-muted small mb-0">Sin datos</p><?php else: ?>
                <?php foreach ($stockLista as $st): ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?= htmlspecialchars($st['nombre'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="<?= (int) $st['stock'] <= 1 ? 'text-danger fw-bold' : 'text-muted' ?>"><?= (int) $st['stock'] ?> u.</span>
                        </div>
                        <div class="progress" style="height: 8px; background-color: var(--panel-2);">
                            <div class="progress-bar <?= (int) $st['stock'] <= 1 ? 'bg-danger' : '' ?>" style="width: <?= max(5, min(100, (int) $st['stock'] * 20)) ?>%; <?= (int) $st['stock'] > 1 ? 'background-color: var(--turquesa);' : '' ?>"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Gráfico 7: Línea SVG asignaciones por mes -->
    <div class="col-12 col-lg-6">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Asignaciones por mes</h5>
            <?php if (empty($asigMes)): ?><p class="text-muted small mb-0">Sin datos</p><?php else: ?>
                <?php
                $maxM = max(array_column($asigMes, 'total'));
                $nM = count($asigMes);
                $pts = [];
                foreach ($asigMes as $i => $m) {
                    $x = $nM === 1 ? 200 : round(40 + ($i / ($nM - 1)) * 320);
                    $y = round(95 - ($m['total'] / $maxM) * 65);
                    $pts[] = ['x' => $x, 'y' => $y, 'mes' => $m['mes'], 'total' => $m['total']];
                }
                $poly = implode(' ', array_map(fn($pt) => $pt['x'] . ',' . $pt['y'], $pts));
                ?>
                <svg viewBox="0 0 400 130" class="w-100" style="max-height: 150px;">
                    <line x1="25" y1="100" x2="375" y2="100" stroke="#8fb3c9" stroke-opacity="0.3"/>
                    <?php if ($nM > 1): ?><polyline fill="none" stroke="#1abc9c" stroke-width="3" points="<?= $poly ?>"/><?php endif; ?>
                    <?php foreach ($pts as $pt): ?>
                        <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="5" fill="#2e86de" stroke="#1abc9c" stroke-width="2"/>
                        <text x="<?= $pt['x'] ?>" y="<?= $pt['y'] - 10 ?>" fill="#e6f1f7" font-size="11" text-anchor="middle"><?= (int) $pt['total'] ?></text>
                        <text x="<?= $pt['x'] ?>" y="118" fill="#8fb3c9" font-size="11" text-anchor="middle"><?= htmlspecialchars($pt['mes'], ENT_QUOTES, 'UTF-8') ?></text>
                    <?php endforeach; ?>
                </svg>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tarjeta 8: Dispositivos por vencer o vencidos -->
    <div class="col-12 col-lg-6">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Dispositivos por vencer (≤30 días o vencidos)</h5>
            <?php if (empty($porVencer)): ?><p class="text-muted small mb-0">Sin datos</p><?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-dark-custom mb-0">
                        <thead><tr><th>Dispositivo</th><th>Tipo</th><th>Stock</th><th>Vence</th></tr></thead>
                        <tbody>
                        <?php $hoy = date('Y-m-d'); foreach ($porVencer as $pv): ?>
                            <tr>
                                <td><?= htmlspecialchars($pv['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="badge badge-<?= htmlspecialchars($pv['tipo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($pv['tipo'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= (int) $pv['stock'] ?></td>
                                <td><span class="badge <?= $pv['fecha_vencimiento'] < $hoy ? 'bg-danger' : 'bg-warning text-dark' ?>"><?= htmlspecialchars($pv['fecha_vencimiento'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- 4 Tablas de reportes SQL con botón "Ver consulta" en collapse -->
<?php foreach ($reportes as $idx => $rep): ?>
<div class="card p-3 mb-4">
    <h5 class="h6 mb-3"><?= htmlspecialchars($rep['titulo'], ENT_QUOTES, 'UTF-8') ?></h5>
    <?php if (empty($rep['filas'])): ?>
        <p class="text-muted small mb-2">Sin resultados.</p>
    <?php else: ?>
        <div class="table-responsive mb-2">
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
    <div>
        <button class="btn btn-sm btn-outline-info" type="button" data-bs-toggle="collapse" data-bs-target="#sqlCol<?= $idx ?>">Ver consulta</button>
        <div class="collapse mt-2" id="sqlCol<?= $idx ?>">
            <pre class="sql-pre p-2 rounded small mb-0"><?= htmlspecialchars($rep['sql'], ENT_QUOTES, 'UTF-8') ?></pre>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
