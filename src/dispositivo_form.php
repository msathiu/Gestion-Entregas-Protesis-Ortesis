<?php
require_once __DIR__ . '/config/db.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
if (!in_array($_SESSION['rol'], ['administrador', 'tecnico'], true)) {
    header('Location: dispositivos.php?error=Acceso+denegado');
    exit;
}

$id = (int) ($_GET['id'] ?? $_POST['id_dispositivo'] ?? 0);
$error = '';
$d = ['nombre' => '', 'tipo' => 'protesis', 'zona_corporal' => '', 'material' => '', 'stock' => 0];

if ($id > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $sqlBuscar = 'SELECT * FROM dispositivos WHERE id_dispositivo = :id';
    $stmt = $pdo->prepare($sqlBuscar);
    $stmt->execute([':id' => $id]);
    $d = $stmt->fetch();
    if (!$d) {
        header('Location: dispositivos.php?error=Dispositivo+no+encontrado');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stockRaw = trim($_POST['stock'] ?? '');
    $d = [
        'nombre' => trim($_POST['nombre'] ?? ''),
        'tipo' => $_POST['tipo'] ?? 'protesis',
        'zona_corporal' => trim($_POST['zona_corporal'] ?? ''),
        'material' => trim($_POST['material'] ?? '') ?: null,
        'stock' => ctype_digit($stockRaw) ? (int) $stockRaw : -1,
    ];

    if ($d['nombre'] === '' || $d['zona_corporal'] === '') {
        $error = 'Complete el nombre y la zona corporal.';
    } elseif (mb_strlen($d['nombre']) > 80 || mb_strlen($d['zona_corporal']) > 30 || mb_strlen((string) $d['material']) > 40) {
        $error = 'Uno o más campos superan la longitud máxima permitida (nombre 80, zona 30, material 40).';
    } elseif (!ctype_digit($stockRaw)) {
        $error = 'El stock debe ser un número entero mayor o igual a 0.';
    } else {
        try {
            if ($id > 0) {
                $sqlActualizar = 'UPDATE dispositivos SET nombre = :nombre, tipo = :tipo, zona_corporal = :zona, material = :material, stock = :stock WHERE id_dispositivo = :id';
                $stmt = $pdo->prepare($sqlActualizar);
                $stmt->execute([':nombre' => $d['nombre'], ':tipo' => $d['tipo'], ':zona' => $d['zona_corporal'], ':material' => $d['material'], ':stock' => $d['stock'], ':id' => $id]);
                header('Location: dispositivos.php?msg=Dispositivo+actualizado');
            } else {
                $sqlInsertar = 'INSERT INTO dispositivos (nombre, tipo, zona_corporal, material, stock) VALUES (:nombre, :tipo, :zona, :material, :stock)';
                $stmt = $pdo->prepare($sqlInsertar);
                $stmt->execute([':nombre' => $d['nombre'], ':tipo' => $d['tipo'], ':zona' => $d['zona_corporal'], ':material' => $d['material'], ':stock' => $d['stock']]);
                header('Location: dispositivos.php?msg=Dispositivo+registrado');
            }
            exit;
        } catch (PDOException $e) {
            $error = 'Verifique los datos: tipo válido y stock mayor o igual a 0.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<h2 class="h4 mb-3"><?= $id > 0 ? 'Editar Dispositivo' : 'Nuevo Dispositivo' ?></h2>
<?php if ($error !== ''): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<div class="card p-4">
    <form method="POST" action="dispositivo_form.php" class="row g-3">
        <input type="hidden" name="id_dispositivo" value="<?= $id ?>">
        <div class="col-md-6"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-control" maxlength="80" value="<?= htmlspecialchars($d['nombre'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-md-3">
            <label class="form-label">Tipo</label>
            <select name="tipo" class="form-select" required>
                <option value="protesis" <?= $d['tipo'] === 'protesis' ? 'selected' : '' ?>>protesis</option>
                <option value="ortesis" <?= $d['tipo'] === 'ortesis' ? 'selected' : '' ?>>ortesis</option>
            </select>
        </div>
        <div class="col-md-3"><label class="form-label">Stock</label><input type="number" name="stock" class="form-control" min="0" value="<?= (int) $d['stock'] ?>" required></div>
        <div class="col-md-6"><label class="form-label">Zona corporal</label><input type="text" name="zona_corporal" class="form-control" maxlength="30" value="<?= htmlspecialchars($d['zona_corporal'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="col-md-6"><label class="form-label">Material</label><input type="text" name="material" class="form-control" maxlength="40" value="<?= htmlspecialchars((string) $d['material'], ENT_QUOTES, 'UTF-8') ?>"></div>
        <div class="col-12">
            <button type="submit" class="btn btn-turquesa"><i class="bi bi-save me-1"></i>Guardar</button>
            <a href="dispositivos.php" class="btn btn-outline-light">Cancelar</a>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
