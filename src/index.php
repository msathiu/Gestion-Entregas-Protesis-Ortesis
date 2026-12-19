<?php
// Sesión sin conexión a BD para saber si ya ingresó el usuario
ini_set('display_errors', '0');
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
    session_start();
}
$haySesion = isset($_SESSION['id_usuario']);
$ctaUrl = $haySesion ? 'dashboard.php' : 'login.php';
$ctaTexto = $haySesion ? 'Ir al panel' : 'Iniciar sesión';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Prótesis y Órtesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top landing-nav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#inicio"><i class="bi bi-heart-pulse text-info me-2"></i>Prótesis &amp; Órtesis</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navLanding" aria-controls="navLanding" aria-expanded="false" aria-label="Mostrar menú de navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navLanding">
            <ul class="navbar-nav ms-auto me-3 mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#que-son">Qué son</a></li>
                <li class="nav-item"><a class="nav-link" href="#tipos">Tipos</a></li>
                <li class="nav-item"><a class="nav-link" href="#sobre-sistema">Sobre el sistema</a></li>
                <li class="nav-item"><a class="nav-link" href="#roles">Roles</a></li>
            </ul>
            <a class="btn btn-turquesa btn-sm px-3" href="<?= $ctaUrl ?>"><i class="bi bi-box-arrow-in-right me-1"></i><?= $ctaTexto ?></a>
        </div>
    </div>
</nav>

<header id="inicio" class="landing-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge badge-ortesis mb-3 px-3 py-2">Apoyo ortopédico y seguimiento</span>
                <h1 class="display-5 fw-bold mb-3">Sistema de Gestión de Prótesis y Órtesis</h1>
                <p class="lead text-muted mb-4">Plataforma diseñada para organizar el registro de pacientes, controlar el inventario de dispositivos y llevar un seguimiento claro de cada asignación.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= $ctaUrl ?>" class="btn btn-turquesa px-4 py-2"><i class="bi bi-box-arrow-in-right me-1"></i><?= $ctaTexto ?></a>
                    <a href="#que-son" class="btn btn-outline-light px-4 py-2"><i class="bi bi-arrow-down-circle me-1"></i>Conocer más</a>
                </div>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <div class="card hero-icon-box p-5 d-inline-flex align-items-center justify-content-center">
                    <i class="bi bi-heart-pulse hero-icon" aria-hidden="true"></i>
                </div>
            </div>
        </div>
    </div>
</header>

<main class="container py-5">
    <section id="que-son" class="mb-5">
        <h2 class="h3 fw-bold text-center mb-4">¿Qué es una prótesis y qué es una órtesis?</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-person-arms-up fs-2 text-info"></i>
                        <h3 class="h5 mb-0">Prótesis</h3>
                    </div>
                    <p>Dispositivo diseñado para <strong>reemplazar una parte del cuerpo que falta</strong>, ayudando a recuperar la movilidad o la función diaria.</p>
                    <p class="text-muted small mb-2"><strong>Ejemplos:</strong> prótesis de pierna, de brazo y de mano.</p>
                    <p class="small mb-0" style="color: var(--turquesa);"><i class="bi bi-check2-circle me-1"></i>Diferencia clave: ocupa el lugar de una extremidad ausente.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-shield-plus fs-2" style="color: var(--turquesa);"></i>
                        <h3 class="h5 mb-0">Órtesis</h3>
                    </div>
                    <p>Dispositivo externo que <strong>apoya, alinea o corrige una parte del cuerpo que existe</strong> pero presenta una lesión o debilidad.</p>
                    <p class="text-muted small mb-2"><strong>Ejemplos:</strong> rodillera articulada, plantilla ortopédica, corsé para escoliosis y férula para pie caído.</p>
                    <p class="small mb-0" style="color: var(--turquesa);"><i class="bi bi-check2-circle me-1"></i>Diferencia clave: acompaña y estabiliza una estructura existente.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="tipos" class="mb-5">
        <h2 class="h3 fw-bold text-center mb-4">Comparación rápida</h2>
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-hover table-dark-custom align-middle mb-0">
                    <thead>
                        <tr><th>Aspecto</th><th>Prótesis</th><th>Órtesis</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Función principal</td><td>Sustituir la extremidad faltante</td><td>Dar soporte, alinear o proteger</td></tr>
                        <tr><td>¿Reemplaza un miembro?</td><td><span class="badge badge-protesis">Sí</span></td><td><span class="badge badge-ortesis">No</span></td></tr>
                        <tr><td>Ejemplos comunes</td><td>Prótesis de pierna, brazo o mano</td><td>Rodillera, corsé, plantilla o férula</td></tr>
                        <tr><td>Quién las usa</td><td>Personas con ausencia o amputación de un miembro</td><td>Personas con lesiones, debilidad o desviaciones</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <h2 class="h3 fw-bold text-center mb-4">¿Para quién y cómo se asignan?</h2>
        <div class="row g-3">
            <?php
            $pasos = [
                ['1', 'bi-clipboard2-pulse', 'Evaluación médica', 'Se registra la condición y el estilo de vida del paciente.'],
                ['2', 'bi-cpu', 'Selección del dispositivo', 'Se elige el dispositivo adecuado y vigente en inventario.'],
                ['3', 'bi-tools', 'Ajuste y entrega', 'El técnico registra la asignación y entrega al paciente.'],
                ['4', 'bi-arrow-repeat', 'Seguimiento', 'Se actualiza el estado entre asignado, entregado o devuelto.'],
            ];
            foreach ($pasos as $paso): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card p-3 h-100 text-center">
                        <div class="step-num mx-auto mb-3"><?= $paso[0] ?></div>
                        <i class="bi <?= $paso[1] ?> fs-3 text-info mb-2"></i>
                        <h3 class="h6 fw-bold"><?= $paso[2] ?></h3>
                        <p class="text-muted small mb-0"><?= $paso[3] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="mb-5">
        <h2 class="h3 fw-bold text-center mb-4">Preguntas frecuentes</h2>
        <div class="accordion accordion-dark" id="faqAcordeon">
            <?php
            $faqs = [
                ['¿Cuál es la diferencia entre prótesis y órtesis?', 'La prótesis reemplaza una parte del cuerpo que falta, mientras que la órtesis sostiene, alinea o protege una parte del cuerpo que sí está presente.'],
                ['¿Los dispositivos tienen fecha de vencimiento?', 'Sí. Cada dispositivo registra su fecha de vencimiento para evitar asignar equipos vencidos y alertar sobre los próximos a vencer.'],
                ['¿Quién puede registrar nuevas asignaciones?', 'Únicamente el personal autorizado con rol de administrador o técnico ortopédico; el médico accede en modo consulta.'],
                ['¿El sistema controla la disponibilidad en inventario?', 'Sí. Al asignar un dispositivo se verifica que exista stock disponible y que esté vigente, descontándolo automáticamente.'],
            ];
            foreach ($faqs as $i => $faq): ?>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="faqHead<?= $i ?>">
                        <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqBody<?= $i ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faqBody<?= $i ?>">
                            <?= $faq[0] ?>
                        </button>
                    </h3>
                    <div id="faqBody<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" aria-labelledby="faqHead<?= $i ?>" data-bs-parent="#faqAcordeon">
                        <div class="accordion-body text-muted small"><?= $faq[1] ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="sobre-sistema" class="mb-5">
        <h2 class="h3 fw-bold text-center mb-4">Sobre el sistema</h2>
        <div class="row g-3">
            <?php
            $modulos = [
                ['bi-person-vcard', 'Registro de pacientes', 'Guarda documento de identidad, condición médica, estilo de vida y teléfono.'],
                ['bi-calendar-check', 'Inventario y vencimientos', 'Controla existencias disponibles y alertas por dispositivos próximos a vencer.'],
                ['bi-box-seam', 'Asignación con stock', 'Valida vigencia y stock antes de asignar, y repone unidades al devolver.'],
                ['bi-bar-chart-line', 'Reportes con gráficos', 'Visualiza estadísticas por tipo, estado, condición, estilo de vida y mes.'],
            ];
            foreach ($modulos as $mod): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card p-3 h-100">
                        <i class="bi <?= $mod[0] ?> fs-3 mb-2" style="color: var(--turquesa);"></i>
                        <h3 class="h6 fw-bold"><?= $mod[1] ?></h3>
                        <p class="text-muted small mb-0"><?= $mod[2] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="roles" class="mb-5">
        <h2 class="h3 fw-bold text-center mb-4">Roles del sistema</h2>
        <div class="row g-3">
            <div class="col-md-4"><div class="card p-4 h-100"><h3 class="h5 text-info"><i class="bi bi-shield-lock me-2"></i>Administrador</h3><p class="text-muted small mb-0">Gestiona usuarios, catálogos y todos los registros del sistema.</p></div></div>
            <div class="col-md-4"><div class="card p-4 h-100"><h3 class="h5" style="color: var(--turquesa);"><i class="bi bi-wrench-adjustable me-2"></i>Técnico</h3><p class="text-muted small mb-0">Gestiona el catálogo de dispositivos, su stock y las asignaciones a pacientes.</p></div></div>
            <div class="col-md-4"><div class="card p-4 h-100"><h3 class="h5 text-info"><i class="bi bi-heart-pulse me-2"></i>Médico</h3><p class="text-muted small mb-0">Realiza evaluaciones y consulta fichas, dispositivos y reportes clínicos.</p></div></div>
        </div>
    </section>

    <section class="card kpi-card p-4 p-md-5 text-center">
        <h2 class="h3 fw-bold mb-2">¿Listo para empezar?</h2>
        <p class="mb-4 opacity-75">Accede con tu cuenta institucional para gestionar pacientes, dispositivos y reportes.</p>
        <div><a href="<?= $ctaUrl ?>" class="btn btn-light fw-semibold px-4 py-2" style="color: #0a1f33;"><i class="bi bi-box-arrow-in-right me-1"></i><?= $ctaTexto ?></a></div>
    </section>
</main>

<footer class="py-4 text-center border-top border-secondary border-opacity-25">
    <div class="container">
        <p class="small mb-1">Proyecto educativo - Bases de Datos, Ingeniería, ULA &copy; <?= date('Y') ?></p>
        <p class="text-muted small mb-0">Contenido informativo con fines educativos</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
