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
$mensaje_exito = isset($_GET['registrado']) ? 'Cuenta creada con éxito. Ahora puedes iniciar sesión.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $pass   = $_POST['contrasena'] ?? '';

    if ($correo === '' || $pass === '') {
        $error = 'Ingresa tu correo y contraseña.';
    } else {
        $stmt = $conn->prepare("SELECT id_user, nombre_user, correo, contrasena, rol FROM usuarios WHERE correo = ? LIMIT 1");
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario   = $resultado->fetch_assoc();
        $stmt->close();

        if ($usuario && password_verify($pass, $usuario['contrasena'])) {
            session_regenerate_id(true);
            $_SESSION['id_user']     = $usuario['id_user'];
            $_SESSION['nombre_user'] = $usuario['nombre_user'];
            $_SESSION['correo']      = $usuario['correo'];
            $_SESSION['rol']         = $usuario['rol'];

            header('Location: index.php');
            exit;
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="card-disco rounded p-4 p-md-5 mx-auto" style="max-width: 480px;">
        <div class="text-center mb-4">
            <p class="text-uppercase text-primary fw-bold mb-1">Bienvenido</p>
            <h3 class="text-uppercase text-white">Iniciar Sesión</h3>
        </div>

        <?php if ($mensaje_exito !== ''): ?>
            <div class="alert alert-success py-2" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($mensaje_exito) ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="correo" class="form-label text-light">Correo electrónico</label>
                <input type="email" class="form-control bg-dark text-white border-secondary" id="correo" name="correo" placeholder="usuario@correo.com" value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>" required>
            </div>
            <div class="mb-4">
                <label for="contrasena" class="form-label text-light">Contraseña</label>
                <input type="password" class="form-control bg-dark text-white border-secondary" id="contrasena" name="contrasena" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-vinil w-100 py-2">Entrar</button>
        </form>

        <div class="text-center mt-4">
            <small class="text-secondary">¿Aún no tienes cuenta? <a href="registro.php" class="text-primary text-decoration-none">Regístrate aquí</a></small>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>