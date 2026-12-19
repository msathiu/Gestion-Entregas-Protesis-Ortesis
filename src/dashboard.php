<?php
require_once __DIR__ . '/config/db.php';

// Proteger la página si no existe sesión iniciada
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

// Consultas simples de resumen para las tarjetas KPI
$sqlTotalPacientes = 'SELECT COUNT(*) FROM pacientes';
$totalPacientes = (int) $pdo->query($sqlTotalPacientes)->fetchColumn();

$sqlTotalDispositivos = 'SELECT COUNT(*) FROM dispositivos';
$totalDispositivos = (int) $pdo->query($sqlTotalDispositivos)->fetchColumn();

$sqlTotalAsignaciones = 'SELECT COUNT(*) FROM asignaciones';
$totalAsignaciones = (int) $pdo->query($sqlTotalAsignaciones)->fetchColumn();

$sqlStockBajo = 'SELECT id_dispositivo, nombre, tipo, zona_corporal, stock FROM v_stock_bajo ORDER BY stock ASC, nombre ASC';
$alertasStock = $pdo->query($sqlStockBajo)->fetchAll();
$totalAlertas = count($alertasStock);

// Proporción prótesis vs órtesis para gráfico de dona CSS
$sqlTipos = 'SELECT tipo, COUNT(*) AS total FROM dispositivos GROUP BY tipo';
$conteoTipos = ['protesis' => 0, 'ortesis' => 0];
foreach ($pdo->query($sqlTipos)->fetchAll() as $fila) {
    $conteoTipos[$fila['tipo']] = (int) $fila['total'];
}
$pctProtesis = $totalDispositivos > 0 ? round(($conteoTipos['protesis'] / $totalDispositivos) * 100) : 0;

// Últimas 5 asignaciones y lista de stock por dispositivo
$sqlUltimas = 'SELECT id_asignacion, paciente, dispositivo, tipo, tecnico, fecha, estado FROM v_asignaciones_detalle ORDER BY id_asignacion DESC LIMIT 5';
$ultimasAsignaciones = $pdo->query($sqlUltimas)->fetchAll();

$sqlStockLista = 'SELECT nombre, tipo, stock FROM dispositivos ORDER BY stock ASC, nombre ASC';
$stockDispositivos = $pdo->query($sqlStockLista)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div><small class="opacity-75">Pacientes</small><h2 class="mb-0 fw-bold"><?= $totalPacientes ?></h2><small class="opacity-75">Registrados</small></div>
                <i class="bi bi-people kpi-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div><small class="opacity-75">Dispositivos</small><h2 class="mb-0 fw-bold"><?= $totalDispositivos ?></h2><small class="opacity-75">En catálogo</small></div>
                <i class="bi bi-cpu kpi-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div><small class="opacity-75">Asignaciones</small><h2 class="mb-0 fw-bold"><?= $totalAsignaciones ?></h2><small class="opacity-75">Histórico total</small></div>
                <i class="bi bi-clipboard-check kpi-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div><small class="opacity-75">Stock bajo</small><h2 class="mb-0 fw-bold"><?= $totalAlertas ?></h2><small class="opacity-75">Vista v_stock_bajo</small></div>
                <i class="bi bi-exclamation-triangle kpi-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Proporción Prótesis vs Órtesis</h5>
            <div class="d-flex flex-column align-items-center justify-content-center my-auto py-2">
                <div class="dona-chart mb-3" style="background: conic-gradient(var(--azul) 0% <?= $pctProtesis ?>%, var(--turquesa) <?= $pctProtesis ?>% 100%);">
                    <div class="dona-hole">
                        <span class="fs-4 fw-bold"><?= $totalDispositivos ?></span>
                        <small class="text-muted">Total</small>
                    </div>
                </div>
                <div class="d-flex gap-3 small">
                    <span><span class="badge badge-protesis me-1">&nbsp;</span>Prótesis: <?= $conteoTipos['protesis'] ?></span>
                    <span><span class="badge badge-ortesis me-1">&nbsp;</span>Órtesis: <?= $conteoTipos['ortesis'] ?></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card p-3 h-100">
            <h5 class="h6 mb-3">Últimas asignaciones (v_asignaciones_detalle)</h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover table-dark-custom align-middle mb-0">
                    <thead><tr><th>Paciente</th><th>Dispositivo</th><th>Tipo</th><th>Fecha</th><th>Estado</th></tr></thead>
                    <tbody>
                    <?php foreach ($ultimasAsignaciones as $a): ?>
                        <tr>
                            <td><?= htmlspecialchars($a['paciente'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($a['dispositivo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge badge-<?= htmlspecialchars($a['tipo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($a['tipo'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars($a['fecha'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge badge-<?= htmlspecialchars($a['estado'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($a['estado'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card p-3">
    <h5 class="h6 mb-3">Stock por dispositivo</h5>
    <div class="row g-3">
        <?php foreach ($stockDispositivos as $d): ?>
            <?php $pctStock = min(100, (int) $d['stock'] * 20); ?>
            <div class="col-md-6">
                <div class="d-flex justify-content-between small mb-1">
                    <span><?= htmlspecialchars($d['nombre'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="<?= (int) $d['stock'] <= 1 ? 'text-danger fw-bold' : 'text-muted' ?>"><?= (int) $d['stock'] ?> u.</span>
                </div>
                <div class="progress" style="height: 8px; background-color: var(--panel-2);">
                    <div class="progress-bar <?= (int) $d['stock'] <= 1 ? 'bg-danger' : '' ?>" style="width: <?= max(5, $pctStock) ?>%; <?= (int) $d['stock'] > 1 ? 'background-color: var(--turquesa);' : '' ?>"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
