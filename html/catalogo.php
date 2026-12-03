<?php
require_once 'config/db.php';

$busqueda = trim($_GET['q'] ?? '');

if ($busqueda !== '') {
    $like = '%' . $busqueda . '%';
    $stmt = $conn->prepare(
        "SELECT id_disco, nombre_disco, portada, precio, stock, artista, disquera, anio
         FROM discos
         WHERE nombre_disco LIKE ? OR artista LIKE ? OR disquera LIKE ?
         ORDER BY id_disco DESC"
    );
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $discos = $resultado->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $resultado = $conn->query(
        "SELECT id_disco, nombre_disco, portada, precio, stock, artista, disquera, anio
         FROM discos
         ORDER BY id_disco DESC"
    );
    $discos = $resultado->fetch_all(MYSQLI_ASSOC);
}

include 'includes/header.php';
?>

<div class="container py-4">
    <div class="row align-items-end justify-content-between mb-5 g-3">
        <div class="col-md-7">
            <p class="text-uppercase text-primary fw-bold mb-1">Colección Zogovinl</p>
            <h2 class="text-uppercase text-white mb-0">Catálogo de Vinilos</h2>
        </div>
        <div class="col-md-5">
            <form action="catalogo.php" method="GET" class="d-flex gap-2">
                <input
                    type="text"
                    name="q"
                    class="form-control bg-dark text-white border-secondary"
                    placeholder="Buscar álbum, artista o disquera..."
                    value="<?= htmlspecialchars($busqueda) ?>"
                >
                <button type="submit" class="btn btn-vinil px-3">
                    <i class="bi bi-search"></i>
                </button>
                <?php if ($busqueda !== ''): ?>
                    <a href="catalogo.php" class="btn btn-outline-light px-3" title="Limpiar búsqueda">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php if (empty($discos)): ?>
        <div class="card-disco rounded p-5 text-center mx-auto" style="max-width: 600px;">
            <i class="bi bi-disc display-1 text-primary"></i>
            <h4 class="text-white mt-3">No se encontraron vinilos</h4>
            <p class="text-secondary mb-4">
                <?= $busqueda !== '' ? 'No hay resultados para "' . htmlspecialchars($busqueda) . '".' : 'Aún no hay discos registrados en el catálogo.' ?>
            </p>
            <?php if ($busqueda !== ''): ?>
                <a href="catalogo.php" class="btn btn-outline-primary">Ver todo el catálogo</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($discos as $disco): ?>
                <?php
                    $ruta_portada = str_contains($disco['portada'], '/')
                        ? $disco['portada']
                        : 'assets/img/portadas/' . $disco['portada'];
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card-disco rounded overflow-hidden h-100 d-flex flex-column">
                        <a href="disco.php?id=<?= (int)$disco['id_disco'] ?>" class="position-relative d-block">
                            <img
                                src="<?= htmlspecialchars($ruta_portada) ?>"
                                alt="<?= htmlspecialchars($disco['nombre_disco']) ?>"
                                class="portada-catalogo"
                            >
                            <?php if ((int)$disco['stock'] > 0): ?>
                                <span class="badge bg-success position-absolute top-0 end-0 m-3">Disponible</span>
                            <?php else: ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-3">Agotado</span>
                            <?php endif; ?>
                        </a>

                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <p class="text-primary small text-uppercase fw-bold mb-1">
                                <?= htmlspecialchars($disco['artista']) ?> &bull; <?= htmlspecialchars($disco['anio']) ?>
                            </p>
                            <h5 class="text-white mb-2">
                                <a href="disco.php?id=<?= (int)$disco['id_disco'] ?>" class="text-white text-decoration-none">
                                    <?= htmlspecialchars($disco['nombre_disco']) ?>
                                </a>
                            </h5>

                            <p class="text-secondary small mb-3">
                                <?= htmlspecialchars($disco['disquera']) ?>
                            </p>

                            <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 d-flex align-items-center justify-content-between">
                                <span class="fs-5 fw-bold text-white">
                                    $<?= number_format((float)$disco['precio'], 2) ?> <small class="text-secondary fs-6">MXN</small>
                                </span>
                                <a href="disco.php?id=<?= (int)$disco['id_disco'] ?>" class="btn btn-outline-primary btn-sm px-3">
                                    Ver disco
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>