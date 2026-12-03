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

// Verificar directamente en MySQL que el usuario tenga rol admin
$stmt = $conn->prepare("SELECT rol FROM usuarios WHERE id_user = ? LIMIT 1");
$stmt->bind_param('i', $id_user);
$stmt->execute();
$usuario_actual = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$usuario_actual || strtolower($usuario_actual['rol']) !== 'admin') {
    header('Location: index.php');
    exit;
}

$dir_portadas = __DIR__ . '/assets/img/portadas/';

function guardar_alerta_admin(string $tipo, string $texto): void
{
    $_SESSION['admin_alerta'] = [
        'tipo'  => $tipo,
        'texto' => $texto,
    ];
}

function normalizar_hex(string $color): string
{
    $hex = ltrim(trim($color), '#');
    if (preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
        return '#' . strtolower($hex);
    }
    return '#161616';
}

function extraer_spotify_id(string $entrada): ?string
{
    $raw = trim($entrada);
    if ($raw === '') {
        return null;
    }

    if (str_contains($raw, '/album/')) {
        $partes = explode('/album/', $raw);
        $raw = explode('?', $partes[1])[0];
        $raw = explode('/', $raw)[0];
    } else {
        $raw = explode('?', $raw)[0];
    }

    $raw = trim($raw);
    if ($raw === '' || strlen($raw) > 50) {
        return null;
    }

    return $raw;
}

function procesar_portada(array $archivo, string $nombre_base, string $dir_portadas): array
{
    if (!isset($archivo['error']) || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'sin_archivo' => true];
    }

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Error al subir la portada (código ' . $archivo['error'] . ').'];
    }

    if ($archivo['size'] > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'La portada no debe superar los 5 MB.'];
    }

    $info_img = @getimagesize($archivo['tmp_name']);
    if ($info_img === false) {
        return ['ok' => false, 'error' => 'El archivo seleccionado no es una imagen válida.'];
    }

    $extensiones = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];

    $tipo_img = $info_img[2] ?? null;
    if (!isset($extensiones[$tipo_img])) {
        return ['ok' => false, 'error' => 'Solo se permiten imágenes JPG, PNG o WEBP.'];
    }

    if (!is_dir($dir_portadas) && !@mkdir($dir_portadas, 0775, true)) {
        return ['ok' => false, 'error' => 'No se pudo crear la carpeta de portadas. Revisa permisos.'];
    }

    if (!is_writable($dir_portadas)) {
        return ['ok' => false, 'error' => 'La carpeta html/assets/img/portadas/ no tiene permisos de escritura para Apache.'];
    }

    $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $nombre_base));
    $slug = trim($slug, '_');
    if ($slug === '') {
        $slug = 'vinilo';
    }
    $slug = substr($slug, 0, 40);

    $nombre_archivo = $slug . '_' . time() . '.' . $extensiones[$tipo_img];
    $ruta_destino   = $dir_portadas . $nombre_archivo;

    if (!move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
        return ['ok' => false, 'error' => 'No se pudo guardar la imagen en el servidor.'];
    }

    return ['ok' => true, 'archivo' => $nombre_archivo];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear' || $accion === 'editar') {
        $id_disco     = filter_input(INPUT_POST, 'id_disco', FILTER_VALIDATE_INT);
        $nombre_disco = trim($_POST['nombre_disco'] ?? '');
        $artista      = trim($_POST['artista'] ?? '');
        $disquera     = trim($_POST['disquera'] ?? '');
        $descripcion  = trim($_POST['descripcion'] ?? '');
        $precio       = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
        $stock        = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
        $anio         = filter_input(INPUT_POST, 'anio', FILTER_VALIDATE_INT);
        $color        = normalizar_hex($_POST['color'] ?? '#161616');
        $spotify      = extraer_spotify_id($_POST['spotify'] ?? '');

        $redir = ($accion === 'editar' && $id_disco)
            ? 'admin.php?tab=catalogo&editar=' . $id_disco
            : 'admin.php?tab=catalogo';

        if (
            $nombre_disco === '' ||
            $artista === '' ||
            $disquera === '' ||
            $descripcion === '' ||
            $precio === false || $precio < 0 ||
            $stock === false || $stock < 0 ||
            $anio === false || $anio < 1901 || $anio > 2155
        ) {
            guardar_alerta_admin('danger', 'Revisa los campos: todos los datos obligatorios deben ser válidos.');
            header('Location: ' . $redir);
            exit;
        }

        if ($accion === 'crear') {
            $subida = procesar_portada($_FILES['portada'] ?? [], $nombre_disco, $dir_portadas);
            if (!$subida['ok']) {
                $msg = !empty($subida['sin_archivo'])
                    ? 'Debes subir una imagen de portada para registrar un disco nuevo.'
                    : $subida['error'];
                guardar_alerta_admin('danger', $msg);
                header('Location: admin.php?tab=catalogo');
                exit;
            }

            $portada = $subida['archivo'];

            $stmt = $conn->prepare(
                "INSERT INTO discos (nombre_disco, descripcion, portada, precio, stock, artista, disquera, anio, color, spotify)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                'sssdississ',
                $nombre_disco,
                $descripcion,
                $portada,
                $precio,
                $stock,
                $artista,
                $disquera,
                $anio,
                $color,
                $spotify
            );
            $stmt->execute();
            $stmt->close();

            guardar_alerta_admin('success', 'El vinilo "' . $nombre_disco . '" se registró correctamente.');
            header('Location: admin.php?tab=catalogo');
            exit;
        }

        if ($accion === 'editar' && $id_disco) {
            $stmt = $conn->prepare("SELECT portada FROM discos WHERE id_disco = ? LIMIT 1");
            $stmt->bind_param('i', $id_disco);
            $stmt->execute();
            $actual = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$actual) {
                guardar_alerta_admin('danger', 'El disco que intentas editar no existe.');
                header('Location: admin.php?tab=catalogo');
                exit;
            }

            $portada = $actual['portada'];
            $subida  = procesar_portada($_FILES['portada'] ?? [], $nombre_disco, $dir_portadas);

            if ($subida['ok']) {
                if (!str_contains($actual['portada'], '/')) {
                    $vieja = $dir_portadas . basename($actual['portada']);
                    if (is_file($vieja)) {
                        @unlink($vieja);
                    }
                }
                $portada = $subida['archivo'];
            } elseif (empty($subida['sin_archivo'])) {
                guardar_alerta_admin('danger', $subida['error']);
                header('Location: ' . $redir);
                exit;
            }

            $stmt = $conn->prepare(
                "UPDATE discos
                 SET nombre_disco = ?, descripcion = ?, portada = ?, precio = ?, stock = ?, artista = ?, disquera = ?, anio = ?, color = ?, spotify = ?
                 WHERE id_disco = ?"
            );
            $stmt->bind_param(
                'sssdississi',
                $nombre_disco,
                $descripcion,
                $portada,
                $precio,
                $stock,
                $artista,
                $disquera,
                $anio,
                $color,
                $spotify,
                $id_disco
            );
            $stmt->execute();
            $stmt->close();

            guardar_alerta_admin('success', 'Los cambios en "' . $nombre_disco . '" se guardaron correctamente.');
            header('Location: admin.php?tab=catalogo');
            exit;
        }
    }

    if ($accion === 'eliminar') {
        $id_disco = filter_input(INPUT_POST, 'id_disco', FILTER_VALIDATE_INT);

        if ($id_disco) {
            $stmt = $conn->prepare("SELECT nombre_disco, portada FROM discos WHERE id_disco = ? LIMIT 1");
            $stmt->bind_param('i', $id_disco);
            $stmt->execute();
            $disco_borrar = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($disco_borrar) {
                try {
                    $stmt = $conn->prepare("DELETE FROM discos WHERE id_disco = ?");
                    $stmt->bind_param('i', $id_disco);
                    $stmt->execute();
                    $stmt->close();

                    if (!str_contains($disco_borrar['portada'], '/')) {
                        $ruta_local = $dir_portadas . basename($disco_borrar['portada']);
                        if (is_file($ruta_local)) {
                            @unlink($ruta_local);
                        }
                    }

                    guardar_alerta_admin('info', 'Se eliminó "' . $disco_borrar['nombre_disco'] . '" del catálogo.');
                } catch (mysqli_sql_exception $e) {
                    guardar_alerta_admin(
                        'warning',
                        'No se puede eliminar "' . $disco_borrar['nombre_disco'] . '" porque ya tiene compras registradas en el historial. Si ya no lo vendes, pon su stock en 0.'
                    );
                }
            }
        }

        header('Location: admin.php?tab=catalogo');
        exit;
    }

    if ($accion === 'cambiar_rol') {
        $id_objetivo = filter_input(INPUT_POST, 'id_objetivo', FILTER_VALIDATE_INT);
        $nuevo_rol   = strtolower(trim($_POST['nuevo_rol'] ?? ''));

        if (!$id_objetivo || !in_array($nuevo_rol, ['cliente', 'admin'], true)) {
            guardar_alerta_admin('danger', 'Datos inválidos para cambiar el rol.');
        } elseif ($id_objetivo === $id_user && $nuevo_rol !== 'admin') {
            guardar_alerta_admin('warning', 'No puedes quitarte a ti mismo el rol de administrador.');
        } else {
            $stmt = $conn->prepare("UPDATE usuarios SET rol = ? WHERE id_user = ?");
            $stmt->bind_param('si', $nuevo_rol, $id_objetivo);
            $stmt->execute();
            $stmt->close();
            guardar_alerta_admin('success', 'Rol actualizado correctamente.');
        }

        header('Location: admin.php?tab=usuarios');
        exit;
    }
}


$tab_activa = $_GET['tab'] ?? 'catalogo';
if (!in_array($tab_activa, ['catalogo', 'historial', 'usuarios'], true)) {
    $tab_activa = 'catalogo';
}


$alerta = $_SESSION['admin_alerta'] ?? null;
unset($_SESSION['admin_alerta']);

$disco_editar = null;
$id_editar = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);
if ($id_editar) {
    $tab_activa = 'catalogo';
    $stmt = $conn->prepare("SELECT * FROM discos WHERE id_disco = ? LIMIT 1");
    $stmt->bind_param('i', $id_editar);
    $stmt->execute();
    $disco_editar = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$discos = $conn->query("SELECT * FROM discos ORDER BY id_disco DESC")->fetch_all(MYSQLI_ASSOC);

$historial_global = $conn->query(
    "SELECT h.id_compra, h.cantidad, h.fecha,
            u.nombre_user, u.correo,
            d.id_disco, d.nombre_disco, d.artista, d.portada, d.precio
     FROM historial h
     INNER JOIN usuarios u ON h.id_user = u.id_user
     INNER JOIN discos d ON h.id_disco = d.id_disco
     ORDER BY h.fecha DESC, h.id_compra DESC"
)->fetch_all(MYSQLI_ASSOC);

$usuarios = $conn->query(
    "SELECT id_user, nombre_user, correo, rol
     FROM usuarios
     ORDER BY id_user ASC"
)->fetch_all(MYSQLI_ASSOC);

$total_unidades_vendidas = 0;
$ingresos_totales = 0.0;
foreach ($historial_global as $venta) {
    $total_unidades_vendidas += (int)$venta['cantidad'];
    $ingresos_totales += (float)$venta['precio'] * (int)$venta['cantidad'];
}

$color_formulario = $disco_editar ? normalizar_hex($disco_editar['color']) : '#161616';

include 'includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <p class="text-uppercase text-primary fw-bold mb-1">Panel de Administración</p>
            <h2 class="text-uppercase text-white mb-0">Control de Tienda</h2>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge bg-dark border border-secondary px-3 py-2">
                Discos: <strong class="text-primary"><?= count($discos) ?></strong>
            </span>
            <span class="badge bg-dark border border-secondary px-3 py-2">
                Ventas: <strong class="text-primary"><?= count($historial_global) ?></strong>
            </span>
            <span class="badge bg-dark border border-secondary px-3 py-2">
                Usuarios: <strong class="text-primary"><?= count($usuarios) ?></strong>
            </span>
        </div>
    </div>

    <?php if ($alerta): ?>
        <div class="alert alert-<?= htmlspecialchars($alerta['tipo']) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($alerta['texto']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <ul class="nav nav-pills gap-2 mb-4">
        <li class="nav-item">
            <a class="nav-link <?= $tab_activa === 'catalogo' ? 'bg-primary text-white fw-semibold' : 'bg-dark text-light border border-secondary' ?>"
               href="admin.php?tab=catalogo">
                <i class="bi bi-vinyl-fill me-1"></i>Catálogo
                <span class="badge bg-dark text-white ms-1"><?= count($discos) ?></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tab_activa === 'historial' ? 'bg-primary text-white fw-semibold' : 'bg-dark text-light border border-secondary' ?>"
               href="admin.php?tab=historial">
                <i class="bi bi-receipt-cutoff me-1"></i>Historial de Ventas
                <span class="badge bg-dark text-white ms-1"><?= count($historial_global) ?></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tab_activa === 'usuarios' ? 'bg-primary text-white fw-semibold' : 'bg-dark text-light border border-secondary' ?>"
               href="admin.php?tab=usuarios">
                <i class="bi bi-people-fill me-1"></i>Usuarios y Roles
                <span class="badge bg-dark text-white ms-1"><?= count($usuarios) ?></span>
            </a>
        </li>
    </ul>

    <?php if ($tab_activa === 'catalogo'): ?>
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="card-disco rounded p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="text-uppercase text-white mb-0">
                            <?= $disco_editar ? 'Editar Disco #' . (int)$disco_editar['id_disco'] : 'Agregar Nuevo Disco' ?>
                        </h5>
                        <?php if ($disco_editar): ?>
                            <a href="admin.php?tab=catalogo" class="btn btn-outline-secondary btn-sm">Cancelar</a>
                        <?php endif; ?>
                    </div>

                    <form action="admin.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="accion" value="<?= $disco_editar ? 'editar' : 'crear' ?>">
                        <?php if ($disco_editar): ?>
                            <input type="hidden" name="id_disco" value="<?= (int)$disco_editar['id_disco'] ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label text-secondary small">Nombre del álbum</label>
                            <input
                                type="text"
                                name="nombre_disco"
                                class="form-control bg-dark text-white border-secondary"
                                value="<?= htmlspecialchars($disco_editar['nombre_disco'] ?? '') ?>"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label text-secondary small">Artista / Banda</label>
                                <input
                                    type="text"
                                    name="artista"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?= htmlspecialchars($disco_editar['artista'] ?? '') ?>"
                                    maxlength="100"
                                    required
                                >
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label text-secondary small">Disquera</label>
                                <input
                                    type="text"
                                    name="disquera"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?= htmlspecialchars($disco_editar['disquera'] ?? '') ?>"
                                    maxlength="100"
                                    required
                                >
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-4">
                                <label class="form-label text-secondary small">Precio (MXN)</label>
                                <input
                                    type="number"
                                    name="precio"
                                    step="0.01"
                                    min="0"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?= htmlspecialchars($disco_editar['precio'] ?? '') ?>"
                                    required
                                >
                            </div>
                            <div class="col-4">
                                <label class="form-label text-secondary small">Stock</label>
                                <input
                                    type="number"
                                    name="stock"
                                    min="0"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?= htmlspecialchars($disco_editar['stock'] ?? '10') ?>"
                                    required
                                >
                            </div>
                            <div class="col-4">
                                <label class="form-label text-secondary small">Año</label>
                                <input
                                    type="number"
                                    name="anio"
                                    min="1901"
                                    max="2155"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?= htmlspecialchars($disco_editar['anio'] ?? date('Y')) ?>"
                                    required
                                >
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-4">
                                <label class="form-label text-secondary small">Color de fondo</label>
                                <input
                                    type="color"
                                    name="color"
                                    class="form-control form-control-color bg-dark border-secondary w-100"
                                    value="<?= htmlspecialchars($color_formulario) ?>"
                                    title="Elige el color de fondo para disco.php"
                                    required
                                >
                            </div>
                            <div class="col-sm-8">
                                <label class="form-label text-secondary small">Spotify (ID o enlace del álbum)</label>
                                <input
                                    type="text"
                                    name="spotify"
                                    class="form-control bg-dark text-white border-secondary"
                                    placeholder="Opcional: pega enlace o ID"
                                    value="<?= htmlspecialchars($disco_editar['spotify'] ?? '') ?>"
                                >
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary small">
                                Portada (JPG, PNG o WEBP) <?= $disco_editar ? '— opcional si conservas la actual' : '' ?>
                            </label>
                            <input
                                type="file"
                                name="portada"
                                accept="image/jpeg,image/png,image/webp"
                                class="form-control bg-dark text-white border-secondary"
                                <?= $disco_editar ? '' : 'required' ?>
                            >
                            <?php if ($disco_editar): ?>
                                <?php
                                    $ruta_actual = str_contains($disco_editar['portada'], '/')
                                        ? $disco_editar['portada']
                                        : 'assets/img/portadas/' . $disco_editar['portada'];
                                ?>
                                <div class="d-flex align-items-center gap-2 mt-2">
                                    <img
                                        src="<?= htmlspecialchars($ruta_actual) ?>"
                                        alt="Portada actual"
                                        class="rounded"
                                        style="width: 42px; height: 42px; object-fit: cover;"
                                    >
                                    <small class="text-secondary">Actual: <?= htmlspecialchars($disco_editar['portada']) ?></small>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-secondary small">Descripción</label>
                            <textarea
                                name="descripcion"
                                rows="4"
                                class="form-control bg-dark text-white border-secondary"
                                required
                            ><?= htmlspecialchars($disco_editar['descripcion'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-vinil w-100 py-2">
                            <i class="bi bi-<?= $disco_editar ? 'check-lg' : 'plus-circle' ?> me-2"></i>
                            <?= $disco_editar ? 'Guardar Cambios' : 'Registrar Disco' ?>
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card-disco rounded p-3 p-md-4">
                    <h5 class="text-uppercase text-white mb-3">Inventario Actual</h5>

                    <?php if (empty($discos)): ?>
                        <p class="text-secondary mb-0">Todavía no hay discos en la base de datos.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle mb-0">
                                <thead>
                                    <tr class="text-secondary small text-uppercase">
                                        <th>Disco</th>
                                        <th class="text-end">Precio</th>
                                        <th class="text-center">Stock</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($discos as $disco): ?>
                                        <?php
                                            $ruta_portada = str_contains($disco['portada'], '/')
                                                ? $disco['portada']
                                                : 'assets/img/portadas/' . $disco['portada'];
                                            $color_item = normalizar_hex($disco['color']);
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img
                                                        src="<?= htmlspecialchars($ruta_portada) ?>"
                                                        alt="<?= htmlspecialchars($disco['nombre_disco']) ?>"
                                                        class="rounded"
                                                        style="width: 48px; height: 48px; object-fit: cover; border: 2px solid <?= htmlspecialchars($color_item) ?>;"
                                                    >
                                                    <div>
                                                        <a href="disco.php?id=<?= (int)$disco['id_disco'] ?>" class="text-white fw-semibold text-decoration-none d-block">
                                                            <?= htmlspecialchars($disco['nombre_disco']) ?>
                                                        </a>
                                                        <small class="text-secondary">
                                                            <?= htmlspecialchars($disco['artista']) ?> &bull; <?= htmlspecialchars($disco['anio']) ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end text-white fw-semibold">
                                                $<?= number_format((float)$disco['precio'], 2) ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge <?= (int)$disco['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                                    <?= (int)$disco['stock'] ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    <a href="admin.php?tab=catalogo&editar=<?= (int)$disco['id_disco'] ?>" class="btn btn-outline-primary btn-sm" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="admin.php" method="POST" onsubmit="return confirm('¿Eliminar este disco del catálogo?');">
                                                        <input type="hidden" name="accion" value="eliminar">
                                                        <input type="hidden" name="id_disco" value="<?= (int)$disco['id_disco'] ?>">
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php elseif ($tab_activa === 'historial'): ?>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card-disco rounded p-3">
                    <span class="text-secondary small text-uppercase d-block">Compras registradas</span>
                    <span class="fs-3 fw-bold text-white"><?= count($historial_global) ?></span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-disco rounded p-3">
                    <span class="text-secondary small text-uppercase d-block">Vinilos vendidos</span>
                    <span class="fs-3 fw-bold text-white"><?= $total_unidades_vendidas ?></span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-disco rounded p-3">
                    <span class="text-secondary small text-uppercase d-block">Total acumulado</span>
                    <span class="fs-3 fw-bold text-primary">$<?= number_format($ingresos_totales, 2) ?> MXN</span>
                </div>
            </div>
        </div>

        <div class="card-disco rounded p-3 p-md-4">
            <h5 class="text-uppercase text-white mb-3">Historial General de Compras</h5>

            <?php if (empty($historial_global)): ?>
                <p class="text-secondary mb-0">Aún no se ha completado ninguna compra en la tienda.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small text-uppercase">
                                <th>Orden</th>
                                <th>Cliente</th>
                                <th>Disco</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historial_global as $venta): ?>
                                <?php
                                    $ruta_portada = str_contains($venta['portada'], '/')
                                        ? $venta['portada']
                                        : 'assets/img/portadas/' . $venta['portada'];
                                    $subtotal = (float)$venta['precio'] * (int)$venta['cantidad'];
                                ?>
                                <tr>
                                    <td class="text-secondary">#<?= (int)$venta['id_compra'] ?></td>
                                    <td>
                                        <span class="text-white fw-semibold d-block"><?= htmlspecialchars($venta['nombre_user']) ?></span>
                                        <small class="text-secondary"><?= htmlspecialchars($venta['correo']) ?></small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img
                                                src="<?= htmlspecialchars($ruta_portada) ?>"
                                                alt="<?= htmlspecialchars($venta['nombre_disco']) ?>"
                                                class="rounded"
                                                style="width: 40px; height: 40px; object-fit: cover;"
                                            >
                                            <div>
                                                <a href="disco.php?id=<?= (int)$venta['id_disco'] ?>" class="text-white text-decoration-none d-block">
                                                    <?= htmlspecialchars($venta['nombre_disco']) ?>
                                                </a>
                                                <small class="text-secondary"><?= htmlspecialchars($venta['artista']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center"><?= (int)$venta['cantidad'] ?></td>
                                    <td class="text-end fw-bold text-white">$<?= number_format($subtotal, 2) ?> MXN</td>
                                    <td class="text-end text-secondary small">
                                        <?= date('d/m/Y H:i', strtotime($venta['fecha'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif ($tab_activa === 'usuarios'): ?>
        <div class="card-disco rounded p-3 p-md-4">
            <h5 class="text-uppercase text-white mb-3">Cuentas Registradas</h5>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small text-uppercase">
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Correo</th>
                            <th class="text-center">Rol actual</th>
                            <th class="text-end">Cambiar rol</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <?php $es_propio = ((int)$u['id_user'] === $id_user); ?>
                            <tr>
                                <td class="text-secondary">#<?= (int)$u['id_user'] ?></td>
                                <td class="text-white fw-semibold">
                                    <?= htmlspecialchars($u['nombre_user']) ?>
                                    <?php if ($es_propio): ?>
                                        <span class="badge bg-secondary ms-1">Tú</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-secondary"><?= htmlspecialchars($u['correo']) ?></td>
                                <td class="text-center">
                                    <span class="badge text-uppercase <?= strtolower($u['rol']) === 'admin' ? 'bg-primary' : 'bg-secondary' ?>">
                                        <?= htmlspecialchars($u['rol']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if ($es_propio): ?>
                                        <small class="text-secondary">Sesión activa</small>
                                    <?php else: ?>
                                        <form action="admin.php" method="POST" class="d-inline">
                                            <input type="hidden" name="accion" value="cambiar_rol">
                                            <input type="hidden" name="id_objetivo" value="<?= (int)$u['id_user'] ?>">
                                            <?php if (strtolower($u['rol']) === 'admin'): ?>
                                                <input type="hidden" name="nuevo_rol" value="cliente">
                                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                                    Pasar a Cliente
                                                </button>
                                            <?php else: ?>
                                                <input type="hidden" name="nuevo_rol" value="admin">
                                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                                    Hacer Admin
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>