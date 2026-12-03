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
            <h2 class="text-uppercase text-white mb-0">Historial de Compras</h2>
        </div>
        <a href="catalogo.php" class="btn btn-outline-primary btn-sm px-3 py-2">
            <i class="bi bi-vinyl me-1"></i>Seguir Explorando
        </a>
    </div>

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
</div>

<?php include 'includes/footer.php'; ?>