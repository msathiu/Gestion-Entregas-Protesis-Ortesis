<?php
require_once __DIR__ . '/config/db.php';

// Si ya existe sesión activa, ir directo al panel
if (isset($_SESSION['id_usuario'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Consulta del usuario activo junto con el nombre de su rol
    $sqlLogin = "SELECT u.id_usuario, u.nombre, u.email, u.password_hash, u.activo, r.nombre AS rol
                 FROM usuarios u
                 INNER JOIN roles r ON u.id_rol = r.id_rol
                 WHERE u.email = :email
                 LIMIT 1";
    $stmt = $pdo->prepare($sqlLogin);
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch();

    if ($usuario && $usuario['activo'] && password_verify($password, $usuario['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['email'] = $usuario['email'];
        $_SESSION['rol'] = $usuario['rol'];
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Credenciales inválidas o usuario inactivo.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Prótesis y Órtesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-bg d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card p-4">
                <div class="text-center mb-3">
                    <i class="bi bi-heart-pulse fs-1" style="color: var(--turquesa);"></i>
                    <h4 class="mt-2 mb-1">Prótesis y Órtesis</h4>
                    <p class="text-muted small mb-0">Acceso al sistema</p>
                </div>
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger py-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-turquesa w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Ingresar</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
