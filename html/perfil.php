<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/db.php';

$id_user = (int)$_SESSION['id_user'];

function guardar_alerta_perfil(string $tipo, string $texto): void
{
    $_SESSION['perfil_alerta'] = [
        'tipo'  => $tipo,
        'texto' => $texto,
    ];
}

// Procesar formularios de actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'actualizar_datos') {
        $nombre_user      = trim($_POST['nombre_user'] ?? '');
        $correo           = trim($_POST['correo'] ?? '');
        $fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
        $numero_tarjeta   = preg_replace('/\s+/', '', trim($_POST['numero_tarjeta'] ?? ''));
        $direccion_postal = trim($_POST['direccion_postal'] ?? '');

        if ($nombre_user === '' || $correo === '' || $fecha_nacimiento === '' || $numero_tarjeta === '' || $direccion_postal === '') {
            guardar_alerta_perfil('danger', 'Todos los campos de datos personales son obligatorios.');
        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            guardar_alerta_perfil('danger', 'Ingresa un correo electrónico válido.');
        } elseif (strlen($numero_tarjeta) > 20) {
            guardar_alerta_perfil('danger', 'El número de tarjeta no puede superar los 20 caracteres.');
        } else {
            // Verificar que el correo no pertenezca a otro usuario
            $stmt = $conn->prepare("SELECT id_user FROM usuarios WHERE correo = ? AND id_user != ? LIMIT 1");
            $stmt->bind_param('si', $correo, $id_user);
            $stmt->execute();
            $correo_duplicado = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($correo_duplicado) {
                guardar_alerta_perfil('danger', 'Ese correo electrónico ya está registrado en otra cuenta.');
            } else {
                $stmt = $conn->prepare(
                    "UPDATE usuarios
                     SET nombre_user = ?, correo = ?, fecha_nacimiento = ?, numero_tarjeta = ?, direccion_postal = ?
                     WHERE id_user = ?"
                );
                $stmt->bind_param('sssssi', $nombre_user, $correo, $fecha_nacimiento, $numero_tarjeta, $direccion_postal, $id_user);
                $stmt->execute();
                $stmt->close();

                // Reflejar el nuevo nombre en la barra superior al instante
                $_SESSION['nombre_user'] = $nombre_user;
                guardar_alerta_perfil('success', 'Tus datos se actualizaron correctamente.');
            }
        }

        header('Location: perfil.php?tab=datos');
        exit;
    }

    if ($accion === 'cambiar_contrasena') {
        $actual    = $_POST['contrasena_actual'] ?? '';
        $nueva     = $_POST['contrasena_nueva'] ?? '';
        $confirmar = $_POST['confirmar_contrasena'] ?? '';

        if ($actual === '' || $nueva === '' || $confirmar === '') {
            guardar_alerta_perfil('danger', 'Completa todos los campos de contraseña.');
        } elseif (strlen($nueva) < 6) {
            guardar_alerta_perfil('danger', 'La nueva contraseña debe tener al menos 6 caracteres.');
        } elseif ($nueva !== $confirmar) {
            guardar_alerta_perfil('danger', 'La confirmación de la nueva contraseña no coincide.');
        } else {
            $stmt = $conn->prepare("SELECT contrasena FROM usuarios WHERE id_user = ? LIMIT 1");
            $stmt->bind_param('i', $id_user);
            $stmt->execute();
            $fila = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$fila || !password_verify($actual, $fila['contrasena'])) {
                guardar_alerta_perfil('danger', 'Tu contraseña actual es incorrecta.');
            } else {
                $nuevo_hash = password_hash($nueva, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE usuarios SET contrasena = ? WHERE id_user = ?");
                $stmt->bind_param('si', $nuevo_hash, $id_user);
                $stmt->execute();
                $stmt->close();

                guardar_alerta_perfil('success', 'Tu contraseña se actualizó con éxito.');
            }
        }

        header('Location: perfil.php?tab=seguridad');
        exit;
    }
}

// Leer pestaña activa y alertas
$tab_activa = $_GET['tab'] ?? 'datos';
if (!in_array($tab_activa, ['datos', 'seguridad', 'historial'], true)) {
    $tab_activa = 'datos';
}

$alerta = $_SESSION['perfil_alerta'] ?? null;
unset($_SESSION['perfil_alerta']);

// Cargar datos actuales del usuario
$stmt = $conn->prepare(
    "SELECT id_user, nombre_user, correo, fecha_nacimiento, numero_tarjeta, direccion_postal, rol
     FROM usuarios
     WHERE id_user = ?
     LIMIT 1"
);
$stmt->bind_param('i', $id_user);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$usuario) {
    header('Location: logout.php');
    exit;
}

// Cargar historial de compras del usuario
$stmt = $conn->prepare(
    "SELECT h.id_compra, h.id_disco, h.cantidad, h.fecha,
            d.nombre_disco, d.artista, d.portada, d.precio
     FROM historial h
     INNER JOIN discos d ON h.id_disco = d.id_disco
     WHERE h.id_user = ?
     ORDER BY h.fecha DESC, h.id_compra DESC"
);
$stmt->bind_param('i', $id_user);
$stmt->execute();
$compras = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

include 'includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <p class="text-uppercase text-primary fw-bold mb-1">Mi Cuenta</p>
            <h2 class="text-uppercase text-white mb-0"><?= htmlspecialchars($usuario['nombre_user']) ?></h2>
        </div>
        <span class="badge bg-dark border border-secondary text-uppercase px-3 py-2">
            <i class="bi bi-person-badge text-primary me-1"></i><?= htmlspecialchars($usuario['rol']) ?>
        </span>
    </div>

    <?php if ($alerta): ?>
        <div class="alert alert-<?= htmlspecialchars($alerta['tipo']) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($alerta['texto']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <ul class="nav nav-pills gap-2 mb-4">
        <li class="nav-item">
            <a class="nav-link <?= $tab_activa === 'datos' ? 'bg-primary text-white fw-semibold' : 'bg-dark text-light border border-secondary' ?>"
               href="perfil.php?tab=datos">
                <i class="bi bi-person-lines-fill me-1"></i>Mis Datos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tab_activa === 'historial' ? 'bg-primary text-white fw-semibold' : 'bg-dark text-light border border-secondary' ?>"
               href="perfil.php?tab=historial">
                <i class="bi bi-clock-history me-1"></i>Historial de Compras
                <span class="badge bg-dark text-white ms-1"><?= count($compras) ?></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tab_activa === 'seguridad' ? 'bg-primary text-white fw-semibold' : 'bg-dark text-light border border-secondary' ?>"
               href="perfil.php?tab=seguridad">
                <i class="bi bi-shield-lock me-1"></i>Contraseña
            </a>
        </li>
    </ul>

    <?php if ($tab_activa === 'datos'): ?>
        <div class="card-disco rounded p-4" style="max-width: 760px;">
            <h5 class="text-uppercase text-white mb-4">Información Personal y de Pago</h5>
            <form action="perfil.php" method="POST">
                <input type="hidden" name="accion" value="actualizar_datos">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-secondary small">Nombre completo</label>
                        <input
                            type="text"
                            name="nombre_user"
                            class="form-control bg-dark text-white border-secondary"
                            value="<?= htmlspecialchars($usuario['nombre_user']) ?>"
                            maxlength="100"
                            required
                        >
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary small">Fecha de nacimiento</label>
                        <input
                            type="date"
                            name="fecha_nacimiento"
                            class="form-control bg-dark text-white border-secondary"
                            value="<?= htmlspecialchars($usuario['fecha_nacimiento']) ?>"
                            required
                        >
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary small">Correo electrónico</label>
                        <input
                            type="email"
                            name="correo"
                            class="form-control bg-dark text-white border-secondary"
                            value="<?= htmlspecialchars($usuario['correo']) ?>"
                            maxlength="100"
                            required
                        >
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary small">Número de tarjeta</label>
                        <input
                            type="text"
                            name="numero_tarjeta"
                            class="form-control bg-dark text-white border-secondary"
                            value="<?= htmlspecialchars($usuario['numero_tarjeta']) ?>"
                            maxlength="20"
                            required
                        >
                    </div>
                    <div class="col-12">
                        <label class="form-label text-secondary small">Dirección postal</label>
                        <textarea
                            name="direccion_postal"
                            rows="3"
                            class="form-control bg-dark text-white border-secondary"
                            required
                        ><?= htmlspecialchars($usuario['direccion_postal']) ?></textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-vinil px-4 py-2">
                        <i class="bi bi-check-lg me-1"></i>Guardar Cambios
                    </button>
                </div>
            </form>
        </div>

    <?php elseif ($tab_activa === 'historial'): ?>
        <?php if (empty($compras)): ?>
            <div class="card-disco rounded p-5 text-center mx-auto" style="max-width: 650px;">
                <i class="bi bi-clock-history display-1 text-primary"></i>
                <h4 class="text-white mt-3">Aún no tienes compras registradas</h4>
                <p class="text-secondary mb-4">Cuando completes un pedido desde tu carrito, aparecerá aquí.</p>
                <a href="catalogo.php" class="btn btn-vinil px-4 py-2">Ir al Catálogo</a>
            </div>
        <?php else: ?>
            <div class="card-disco rounded p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small text-uppercase">
                                <th>Orden</th>
                                <th>Disco</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Total estimado</th>
                                <th class="text-end">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($compras as $compra): ?>
                                <?php
                                    $ruta_portada = str_contains($compra['portada'], '/')
                                        ? $compra['portada']
                                        : 'assets/img/portadas/' . $compra['portada'];
                                    $subtotal = (float)$compra['precio'] * (int)$compra['cantidad'];
                                ?>
                                <tr>
                                    <td class="text-secondary">#<?= (int)$compra['id_compra'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img
                                                src="<?= htmlspecialchars($ruta_portada) ?>"
                                                alt="<?= htmlspecialchars($compra['nombre_disco']) ?>"
                                                class="rounded"
                                                style="width: 48px; height: 48px; object-fit: cover;"
                                            >
                                            <div>
                                                <a href="disco.php?id=<?= (int)$compra['id_disco'] ?>" class="text-white fw-semibold text-decoration-none d-block">
                                                    <?= htmlspecialchars($compra['nombre_disco']) ?>
                                                </a>
                                                <small class="text-secondary"><?= htmlspecialchars($compra['artista']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center"><?= (int)$compra['cantidad'] ?></td>
                                    <td class="text-end fw-bold text-white">$<?= number_format($subtotal, 2) ?> MXN</td>
                                    <td class="text-end text-secondary small">
                                        <?= date('d/m/Y H:i', strtotime($compra['fecha'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    <?php elseif ($tab_activa === 'seguridad'): ?>
        <div class="card-disco rounded p-4" style="max-width: 560px;">
            <h5 class="text-uppercase text-white mb-4">Cambiar Contraseña</h5>
            <form action="perfil.php" method="POST">
                <input type="hidden" name="accion" value="cambiar_contrasena">

                <div class="mb-3">
                    <label class="form-label text-secondary small">Contraseña actual</label>
                    <input
                        type="password"
                        name="contrasena_actual"
                        class="form-control bg-dark text-white border-secondary"
                        required
                    >
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small">Nueva contraseña</label>
                    <input
                        type="password"
                        name="contrasena_nueva"
                        class="form-control bg-dark text-white border-secondary"
                        placeholder="Mínimo 6 caracteres"
                        minlength="6"
                        required
                    >
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary small">Confirmar nueva contraseña</label>
                    <input
                        type="password"
                        name="confirmar_contrasena"
                        class="form-control bg-dark text-white border-secondary"
                        minlength="6"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-vinil px-4 py-2">
                    <i class="bi bi-key me-1"></i>Actualizar Contraseña
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>