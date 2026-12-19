<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nombreUsuario = $_SESSION['nombre'] ?? 'Invitado';
$rolUsuario = $_SESSION['rol'] ?? '';
$paginaActual = basename($_SERVER['PHP_SELF']);
$partes = preg_split('/\s+/', trim($nombreUsuario));
$iniciales = strtoupper(substr($partes[0] ?? 'U', 0, 1) . substr($partes[1] ?? '', 0, 1));
$titulos = [
    'dashboard.php' => 'Panel Principal',
    'pacientes.php' => 'Pacientes', 'paciente_form.php' => 'Formulario de Paciente', 'paciente_ver.php' => 'Ficha del Paciente',
    'dispositivos.php' => 'Dispositivos', 'dispositivo_form.php' => 'Formulario de Dispositivo', 'reportes.php' => 'Reportes SQL',
];
$tituloTopbar = $titulos[$paginaActual] ?? 'Sistema';
$menu = [
    ['url' => 'dashboard.php', 'icono' => 'bi-speedometer2', 'texto' => 'Inicio', 'match' => ['dashboard.php']],
    ['url' => 'pacientes.php', 'icono' => 'bi-people', 'texto' => 'Pacientes', 'match' => ['pacientes.php', 'paciente_form.php', 'paciente_ver.php']],
    ['url' => 'dispositivos.php', 'icono' => 'bi-cpu', 'texto' => 'Dispositivos', 'match' => ['dispositivos.php', 'dispositivo_form.php']],
    ['url' => 'reportes.php', 'icono' => 'bi-bar-chart-line', 'texto' => 'Reportes', 'match' => ['reportes.php']],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloTopbar, ENT_QUOTES, 'UTF-8') ?> - Prótesis y Órtesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<aside class="sidebar d-none d-lg-flex flex-column p-3">
    <a href="dashboard.php" class="text-decoration-none text-white fw-bold fs-5 mb-4 d-flex align-items-center gap-2">
        <i class="bi bi-heart-pulse text-info"></i> Prótesis & Órtesis
    </a>
    <nav class="nav flex-column nav-side">
        <?php foreach ($menu as $m): ?>
            <a class="nav-link <?= in_array($paginaActual, $m['match'], true) ? 'active' : '' ?>" href="<?= $m['url'] ?>">
                <i class="bi <?= $m['icono'] ?> me-2"></i><?= $m['texto'] ?>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>

<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="sidebarMovil" style="background-color: var(--panel); width: 230px;">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title"><i class="bi bi-heart-pulse text-info me-2"></i>Prótesis & Órtesis</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-2">
        <nav class="nav flex-column nav-side">
            <?php foreach ($menu as $m): ?>
                <a class="nav-link <?= in_array($paginaActual, $m['match'], true) ? 'active' : '' ?>" href="<?= $m['url'] ?>">
                    <i class="bi <?= $m['icono'] ?> me-2"></i><?= $m['texto'] ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</div>

<div class="main-wrap">
<header class="topbar d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm btn-outline-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMovil">
            <i class="bi bi-list"></i>
        </button>
        <h1 class="h5 mb-0 fw-semibold"><?= htmlspecialchars($tituloTopbar, ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="avatar-chip"><?= htmlspecialchars($iniciales, ENT_QUOTES, 'UTF-8') ?></span>
            <div class="d-none d-sm-block lh-1">
                <div class="small fw-semibold"><?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></div>
                <small class="text-muted"><?= htmlspecialchars($rolUsuario, ENT_QUOTES, 'UTF-8') ?></small>
            </div>
        </div>
        <a class="btn btn-sm btn-outline-light" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i>Salir</a>
    </div>
</header>
<main class="container-fluid px-4 pb-5">
