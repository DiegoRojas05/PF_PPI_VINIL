<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Requiere sesión activa para usar el carrito
if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/db.php';

$id_user = (int)$_SESSION['id_user'];

function guardar_alerta(string $tipo, string $texto): void
{
    $_SESSION['carrito_alerta'] = [
        'tipo'  => $tipo,
        'texto' => $texto,
    ];
}

// Procesamiento de acciones del carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    switch ($accion) {
        case 'agregar':
            $id_disco = filter_input(INPUT_POST, 'id_disco', FILTER_VALIDATE_INT);
            $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

            if (!$id_disco || !$cantidad || $cantidad < 1) {
                guardar_alerta('danger', 'Datos inválidos para agregar al carrito.');
                break;
            }

            $stmt = $conn->prepare("SELECT nombre_disco, stock FROM discos WHERE id_disco = ? LIMIT 1");
            $stmt->bind_param('i', $id_disco);
            $stmt->execute();
            $disco = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$disco) {
                guardar_alerta('danger', 'El disco seleccionado no existe.');
                break;
            }

            $stock_disponible = (int)$disco['stock'];
            if ($stock_disponible < 1) {
                guardar_alerta('danger', 'Este disco se encuentra agotado.');
                break;
            }

            // Revisar si el disco ya está en el carrito del usuario
            $stmt = $conn->prepare("SELECT id_carrito, cantidad FROM carrito WHERE id_user = ? AND id_disco = ? LIMIT 1");
            $stmt->bind_param('ii', $id_user, $id_disco);
            $stmt->execute();
            $existente = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($existente) {
                $nueva_cantidad = (int)$existente['cantidad'] + $cantidad;
                if ($nueva_cantidad > $stock_disponible) {
                    guardar_alerta(
                        'warning',
                        'Solo hay ' . $stock_disponible . ' unidad(es) disponibles de "' . $disco['nombre_disco'] . '" y ya tienes ' . (int)$existente['cantidad'] . ' en tu carrito.'
                    );
                    break;
                }

                $stmt = $conn->prepare("UPDATE carrito SET cantidad = ? WHERE id_carrito = ? AND id_user = ?");
                $stmt->bind_param('iii', $nueva_cantidad, $existente['id_carrito'], $id_user);
                $stmt->execute();
                $stmt->close();
            } else {
                if ($cantidad > $stock_disponible) {
                    guardar_alerta('warning', 'Solo hay ' . $stock_disponible . ' unidad(es) disponibles de "' . $disco['nombre_disco'] . '".');
                    break;
                }

                $stmt = $conn->prepare("INSERT INTO carrito (id_user, id_disco, cantidad) VALUES (?, ?, ?)");
                $stmt->bind_param('iii', $id_user, $id_disco, $cantidad);
                $stmt->execute();
                $stmt->close();
            }

            guardar_alerta('success', '"' . $disco['nombre_disco'] . '" se agregó a tu carrito.');
            break;

        case 'actualizar':
            $id_carrito = filter_input(INPUT_POST, 'id_carrito', FILTER_VALIDATE_INT);
            $cantidad   = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

            if (!$id_carrito || $cantidad === false || $cantidad === null) {
                guardar_alerta('danger', 'Cantidad inválida.');
                break;
            }

            if ($cantidad <= 0) {
                $stmt = $conn->prepare("DELETE FROM carrito WHERE id_carrito = ? AND id_user = ?");
                $stmt->bind_param('ii', $id_carrito, $id_user);
                $stmt->execute();
                $stmt->close();
                guardar_alerta('info', 'Disco eliminado del carrito.');
                break;
            }

            $stmt = $conn->prepare(
                "SELECT d.nombre_disco, d.stock
                 FROM carrito c
                 INNER JOIN discos d ON c.id_disco = d.id_disco
                 WHERE c.id_carrito = ? AND c.id_user = ?
                 LIMIT 1"
            );
            $stmt->bind_param('ii', $id_carrito, $id_user);
            $stmt->execute();
            $fila = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$fila) {
                guardar_alerta('danger', 'El artículo no existe en tu carrito.');
                break;
            }

            if ($cantidad > (int)$fila['stock']) {
                guardar_alerta('warning', 'Solo hay ' . (int)$fila['stock'] . ' unidad(es) en stock de "' . $fila['nombre_disco'] . '".');
                break;
            }

            $stmt = $conn->prepare("UPDATE carrito SET cantidad = ? WHERE id_carrito = ? AND id_user = ?");
            $stmt->bind_param('iii', $cantidad, $id_carrito, $id_user);
            $stmt->execute();
            $stmt->close();

            guardar_alerta('success', 'Cantidad actualizada.');
            break;

        case 'eliminar':
            $id_carrito = filter_input(INPUT_POST, 'id_carrito', FILTER_VALIDATE_INT);
            if ($id_carrito) {
                $stmt = $conn->prepare("DELETE FROM carrito WHERE id_carrito = ? AND id_user = ?");
                $stmt->bind_param('ii', $id_carrito, $id_user);
                $stmt->execute();
                $stmt->close();
                guardar_alerta('info', 'Disco eliminado del carrito.');
            }
            break;

        case 'vaciar':
            $stmt = $conn->prepare("DELETE FROM carrito WHERE id_user = ?");
            $stmt->bind_param('i', $id_user);
            $stmt->execute();
            $stmt->close();
            guardar_alerta('info', 'Tu carrito ha sido vaciado.');
            break;

        case 'comprar':
            $conn->begin_transaction();

            try {
                // Bloquea los registros de discos involucrados para evitar sobreventa
                $stmt = $conn->prepare(
                    "SELECT c.id_carrito, c.id_disco, c.cantidad, d.nombre_disco, d.stock
                     FROM carrito c
                     INNER JOIN discos d ON c.id_disco = d.id_disco
                     WHERE c.id_user = ?
                     FOR UPDATE"
                );
                $stmt->bind_param('i', $id_user);
                $stmt->execute();
                $articulos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();

                if (empty($articulos)) {
                    throw new RuntimeException('Tu carrito está vacío.');
                }

                // 1. Validar stock de todos los artículos antes de modificar nada
                foreach ($articulos as $item) {
                    if ((int)$item['cantidad'] > (int)$item['stock']) {
                        throw new RuntimeException(
                            'Stock insuficiente para "' . $item['nombre_disco'] . '" (disponibles: ' . (int)$item['stock'] . ').'
                        );
                    }
                }

                // 2. Registrar en historial y descontar stock
                $stmt_historial = $conn->prepare("INSERT INTO historial (id_user, id_disco, cantidad) VALUES (?, ?, ?)");
                $stmt_stock     = $conn->prepare("UPDATE discos SET stock = stock - ? WHERE id_disco = ?");

                foreach ($articulos as $item) {
                    $id_disco = (int)$item['id_disco'];
                    $cant     = (int)$item['cantidad'];

                    $stmt_historial->bind_param('iii', $id_user, $id_disco, $cant);
                    $stmt_historial->execute();

                    $stmt_stock->bind_param('ii', $cant, $id_disco);
                    $stmt_stock->execute();
                }

                $stmt_historial->close();
                $stmt_stock->close();

                // 3. Vaciar carrito del usuario
                $stmt_limpiar = $conn->prepare("DELETE FROM carrito WHERE id_user = ?");
                $stmt_limpiar->bind_param('i', $id_user);
                $stmt_limpiar->execute();
                $stmt_limpiar->close();

                $conn->commit();
                guardar_alerta('success', '¡Compra realizada con éxito! Tu pedido ya aparece en tu historial.');
            } catch (RuntimeException $e) {
                $conn->rollback();
                guardar_alerta('danger', $e->getMessage());
            } catch (Throwable $e) {
                $conn->rollback();
                guardar_alerta('danger', 'No se pudo completar la compra. Intenta de nuevo.');
            }
            break;
    }

    header('Location: carrito.php');
    exit;
}

// Leer alerta flash (si existe)
$alerta = $_SESSION['carrito_alerta'] ?? null;
unset($_SESSION['carrito_alerta']);

// Consultar artículos actuales del carrito
$stmt = $conn->prepare(
    "SELECT c.id_carrito, c.id_disco, c.cantidad,
            d.nombre_disco, d.artista, d.portada, d.precio, d.stock
     FROM carrito c
     INNER JOIN discos d ON c.id_disco = d.id_disco
     WHERE c.id_user = ?
     ORDER BY c.id_carrito DESC"
);
$stmt->bind_param('i', $id_user);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total_general  = 0.0;
$total_unidades = 0;
foreach ($items as $item) {
    $total_general  += (float)$item['precio'] * (int)$item['cantidad'];
    $total_unidades += (int)$item['cantidad'];
}

include 'includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <p class="text-uppercase text-primary fw-bold mb-1">Tu Selección</p>
            <h2 class="text-uppercase text-white mb-0">Carrito de Compras</h2>
        </div>
        <a href="perfil.php?tab=historial" class="btn btn-outline-light btn-sm px-3 py-2">
            <i class="bi bi-clock-history me-1"></i>Ver Historial de Compras
        </a>
    </div>

    <?php if ($alerta): ?>
        <div class="alert alert-<?= htmlspecialchars($alerta['tipo']) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($alerta['texto']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="card-disco rounded p-5 text-center mx-auto" style="max-width: 650px;">
            <i class="bi bi-cart3 display-1 text-primary"></i>
            <h4 class="text-white mt-3">Tu carrito está vacío</h4>
            <p class="text-secondary mb-4">Explora nuestro catálogo para agregar tus vinilos favoritos.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="catalogo.php" class="btn btn-vinil px-4 py-2">Ir al Catálogo</a>
                <a href="perfil.php?tab=historial" class="btn btn-outline-light px-4 py-2">Mis Compras</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($items as $item): ?>
                        <?php
                            $ruta_portada = str_contains($item['portada'], '/')
                                ? $item['portada']
                                : 'assets/img/portadas/' . $item['portada'];
                            $subtotal = (float)$item['precio'] * (int)$item['cantidad'];
                        ?>
                        <div class="card-disco rounded p-3">
                            <div class="row g-3 align-items-center">
                                <div class="col-4 col-sm-2">
                                    <a href="disco.php?id=<?= (int)$item['id_disco'] ?>">
                                        <img
                                            src="<?= htmlspecialchars($ruta_portada) ?>"
                                            alt="<?= htmlspecialchars($item['nombre_disco']) ?>"
                                            class="img-fluid rounded"
                                            style="aspect-ratio: 1 / 1; object-fit: cover;"
                                        >
                                    </a>
                                </div>

                                <div class="col-8 col-sm-4">
                                    <p class="text-primary small text-uppercase fw-bold mb-0">
                                        <?= htmlspecialchars($item['artista']) ?>
                                    </p>
                                    <h6 class="text-white mb-1">
                                        <a href="disco.php?id=<?= (int)$item['id_disco'] ?>" class="text-white text-decoration-none">
                                            <?= htmlspecialchars($item['nombre_disco']) ?>
                                        </a>
                                    </h6>
                                    <small class="text-secondary d-block">
                                        $<?= number_format((float)$item['precio'], 2) ?> MXN c/u
                                    </small>
                                    <small class="text-secondary">
                                        Stock: <?= (int)$item['stock'] ?>
                                    </small>
                                </div>

                                <div class="col-7 col-sm-3">
                                    <form action="carrito.php" method="POST" class="d-flex align-items-center gap-2">
                                        <input type="hidden" name="accion" value="actualizar">
                                        <input type="hidden" name="id_carrito" value="<?= (int)$item['id_carrito'] ?>">
                                        <input
                                            type="number"
                                            name="cantidad"
                                            class="form-control form-control-sm bg-dark text-white border-secondary text-center"
                                            style="max-width: 72px;"
                                            value="<?= (int)$item['cantidad'] ?>"
                                            min="1"
                                            max="<?= max(1, (int)$item['stock']) ?>"
                                            required
                                        >
                                        <button type="submit" class="btn btn-outline-primary btn-sm" title="Actualizar cantidad">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="col-5 col-sm-3 text-end">
                                    <div class="fw-bold text-white mb-2">
                                        $<?= number_format($subtotal, 2) ?> <small class="text-secondary">MXN</small>
                                    </div>
                                    <form action="carrito.php" method="POST">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id_carrito" value="<?= (int)$item['id_carrito'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i> Quitar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-disco rounded p-4">
                    <h5 class="text-uppercase text-white mb-4">Resumen del Pedido</h5>

                    <div class="d-flex justify-content-between text-secondary mb-2">
                        <span>Artículos (<?= $total_unidades ?>)</span>
                        <span>$<?= number_format($total_general, 2) ?> MXN</span>
                    </div>
                    <div class="d-flex justify-content-between text-secondary mb-3">
                        <span>Envío</span>
                        <span class="text-success">Gratis</span>
                    </div>

                    <hr class="border-secondary border-opacity-25">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-white fw-bold fs-5">Total</span>
                        <span class="text-primary fw-bold fs-4">$<?= number_format($total_general, 2) ?> MXN</span>
                    </div>

                    <form action="carrito.php" method="POST" class="mb-2">
                        <input type="hidden" name="accion" value="comprar">
                        <button type="submit" class="btn btn-vinil w-100 py-2">
                            <i class="bi bi-bag-check me-2"></i>Finalizar Compra
                        </button>
                    </form>

                    <form action="carrito.php" method="POST">
                        <input type="hidden" name="accion" value="vaciar">
                        <button type="submit" class="btn btn-outline-secondary w-100 btn-sm py-2">
                            Vaciar Carrito
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>