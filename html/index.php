<?php
require_once 'config/db.php';

$resultado = $conn->query(
    "SELECT id_disco, nombre_disco, portada, precio, stock, artista, anio
     FROM discos
     ORDER BY id_disco DESC
     LIMIT 3"
);
$novedades = $resultado->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<div class="container-fluid p-0 mb-5 hero-carousel-wrap">
    <div id="zogo-carousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="hero-slide hero-slide-1 text-center px-4">
                    <div style="max-width: 800px;">
                        <p class="text-uppercase text-primary fw-bold mb-2">Sonido Analógico</p>
                        <h1 class="display-4 fw-bold text-uppercase text-white mb-4">Clásicos del Rock en Español</h1>
                        <a href="catalogo.php" class="btn btn-vinil py-3 px-5">Explorar Catálogo</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-slide hero-slide-2 text-center px-4">
                    <div style="max-width: 800px;">
                        <p class="text-uppercase text-primary fw-bold mb-2">Ediciones Especiales</p>
                        <h1 class="display-4 fw-bold text-uppercase text-white mb-4">Arma tu Colección en Vinilo</h1>
                        <a href="registro.php" class="btn btn-outline-light py-3 px-5">Crear Cuenta</a>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#zogo-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#zogo-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
</div>

<div class="container py-4">
    <div class="text-center mx-auto mb-5" style="max-width: 600px;">
        <p class="text-uppercase text-primary fw-bold mb-1">Selección Zogovinl</p>
        <h2 class="text-uppercase text-white">Novedades en Tienda</h2>
    </div>

    <?php if (empty($novedades)): ?>
        <div class="card-disco rounded p-5 text-center mx-auto" style="max-width: 600px;">
            <i class="bi bi-disc display-1 text-primary"></i>
            <h5 class="text-white mt-3">Próximamente nuevos lanzamientos</h5>
            <p class="text-secondary mb-0">Agrega discos en la base de datos para verlos aquí.</p>
        </div>
    <?php else: ?>
        <div class="row g-4 justify-content-center">
            <?php foreach ($novedades as $disco): ?>
                <?php
                    $ruta_portada = str_contains($disco['portada'], '/')
                        ? $disco['portada']
                        : 'assets/img/portadas/' . $disco['portada'];
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card-disco rounded overflow-hidden h-100 d-flex flex-column">
                        <a href="disco.php?id=<?= (int)$disco['id_disco'] ?>">
                            <img
                                src="<?= htmlspecialchars($ruta_portada) ?>"
                                alt="<?= htmlspecialchars($disco['nombre_disco']) ?>"
                                class="portada-catalogo"
                            >
                        </a>
                        <div class="p-4 text-center d-flex flex-column flex-grow-1">
                            <p class="text-primary small text-uppercase fw-bold mb-1">
                                <?= htmlspecialchars($disco['artista']) ?> &bull; <?= htmlspecialchars($disco['anio']) ?>
                            </p>
                            <h5 class="text-white mb-2"><?= htmlspecialchars($disco['nombre_disco']) ?></h5>
                            <p class="fw-bold text-white mb-3">
                                $<?= number_format((float)$disco['precio'], 2) ?> MXN
                            </p>
                            <a href="disco.php?id=<?= (int)$disco['id_disco'] ?>" class="btn btn-outline-primary btn-sm mt-auto">
                                Ver Detalle
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>