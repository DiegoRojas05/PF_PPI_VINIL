<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['id_user'])) {
    header('Location: index.php');
    exit;
}

require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre_user'] ?? '');
    $correo    = trim($_POST['correo'] ?? '');
    $pass      = $_POST['contrasena'] ?? '';
    $fecha_nac = $_POST['fecha_nacimiento'] ?? '';
    $tarjeta   = trim($_POST['numero_tarjeta'] ?? '');
    $direccion = trim($_POST['direccion_postal'] ?? '');

    if ($nombre === '' || $correo === '' || $pass === '' || $fecha_nac === '' || $tarjeta === '' || $direccion === '') {
        $error = 'Por favor, completa todos los campos obligatorios.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'Ingresa un correo electrónico válido.';
    } elseif (strlen($pass) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        try {
            $stmt = $conn->prepare(
                "INSERT INTO usuarios (nombre_user, correo, contrasena, fecha_nacimiento, numero_tarjeta, direccion_postal)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('ssssss', $nombre, $correo, $hash, $fecha_nac, $tarjeta, $direccion);
            $stmt->execute();
            $stmt->close();

            header('Location: login.php?registrado=1');
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $error = 'Ese correo electrónico ya está registrado. Intenta iniciar sesión.';
            } else {
                $error = 'Ocurrió un error al crear la cuenta. Intenta de nuevo.';
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="card-disco rounded p-4 p-md-5 mx-auto" style="max-width: 620px;">
        <div class="text-center mb-4">
            <p class="text-uppercase text-primary fw-bold mb-1">Únete a Zogovinl</p>
            <h3 class="text-uppercase text-white">Crear Cuenta</h3>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="registro.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nombre_user" class="form-label text-light">Nombre completo</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="nombre_user" name="nombre_user" maxlength="100" value="<?= htmlspecialchars($_POST['nombre_user'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="fecha_nacimiento" class="form-label text-light">Fecha de nacimiento</label>
                    <input type="date" class="form-control bg-dark text-white border-secondary" id="fecha_nacimiento" name="fecha_nacimiento" value="<?= htmlspecialchars($_POST['fecha_nacimiento'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="correo" class="form-label text-light">Correo electrónico</label>
                    <input type="email" class="form-control bg-dark text-white border-secondary" id="correo" name="correo" maxlength="100" value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="contrasena" class="form-label text-light">Contraseña</label>
                    <input type="password" class="form-control bg-dark text-white border-secondary" id="contrasena" name="contrasena" minlength="6" placeholder="Mínimo 6 caracteres" required>
                </div>
                <div class="col-12">
                    <label for="numero_tarjeta" class="form-label text-light">Número de tarjeta</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="numero_tarjeta" name="numero_tarjeta" maxlength="20" placeholder="1234 5678 9012 3456" value="<?= htmlspecialchars($_POST['numero_tarjeta'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <label for="direccion_postal" class="form-label text-light">Dirección postal</label>
                    <textarea class="form-control bg-dark text-white border-secondary" id="direccion_postal" name="direccion_postal" rows="2" required><?= htmlspecialchars($_POST['direccion_postal'] ?? '') ?></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-vinil w-100 py-2 mt-4">Registrarse</button>
        </form>

        <div class="text-center mt-4">
            <small class="text-secondary">¿Ya tienes cuenta? <a href="login.php" class="text-primary text-decoration-none">Inicia sesión</a></small>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>