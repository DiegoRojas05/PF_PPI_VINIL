<?php
require_once 'config/db.php';

$id_disco = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id_disco) {
    header('Location: catalogo.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM discos WHERE id_disco = ? LIMIT 1");
$stmt->bind_param('i', $id_disco);
$stmt->execute();
$resultado = $stmt->get_result();
$disco = $resultado->fetch_assoc();
$stmt->close();

// Normaliza y valida el color HEX (funciona con o sin #)
$color_fondo = '';
if ($disco && !empty($disco['color'])) {
    $hex_limpio = ltrim(trim($disco['color']), '#');
    if (preg_match('/^[0-9a-fA-F]{3}([0-9a-fA-F]{3})?$/', $hex_limpio)) {
        $color_fondo = '#' . $hex_limpio;
    }
}

include 'includes/header.php';
?>

<?php if ($color_fondo !== ''): ?>
<style>
    body {
        background-color: <?= $color_fondo ?> !important;
    }

    main.contenido-principal {
        background-color: transparent !important;
    }

    .card-disco {
        background-color: rgba(0, 0, 0, 0.30) !important;
        border-color: rgba(255, 255, 255, 0.14) !important;
    }
</style>
<?php endif; ?>

<div class="container py-4">
    <div class="mb-4">
        <a href="catalogo.php" class="text-secondary text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Volver al catálogo
        </a>
    </div>

    <?php if (!$disco): ?>
        <div class="card-disco rounded p-5 text-center mx-auto" style="max-width: 600px;">
            <i class="bi bi-exclamation-circle display-1 text-primary"></i>
            <h4 class="text-white mt-3">Disco no encontrado</h4>
            <p class="text-secondary mb-4">El vinilo que buscas no existe o fue retirado del catálogo.</p>
            <a href="catalogo.php" class="btn btn-vinil px-4">Ir al Catálogo</a>
        </div>
    <?php else: ?>
        <?php
            $ruta_portada = str_contains($disco['portada'], '/')
                ? $disco['portada']
                : 'assets/img/portadas/' . $disco['portada'];

            $spotify_id = '';
            if (!empty($disco['spotify'])) {
                $raw = trim($disco['spotify']);
                if (str_contains($raw, '/album/')) {
                    $partes = explode('/album/', $raw);
                    $spotify_id = explode('?', $partes[1])[0];
                } else {
                    $spotify_id = explode('?', $raw)[0];
                }
            }
        ?>

        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <img
                    src="<?= htmlspecialchars($ruta_portada) ?>"
                    alt="<?= htmlspecialchars($disco['nombre_disco']) ?>"
                    class="portada-detalle rounded shadow"
                >
            </div>

            <div class="col-lg-7">
                <p class="text-uppercase text-primary fw-bold mb-1">
                    <?= htmlspecialchars($disco['artista']) ?>
                </p>
                <h1 class="text-white fw-bold mb-3">
                    <?= htmlspecialchars($disco['nombre_disco']) ?>
                </h1>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="display-6 fw-bold text-white">
                        $<?= number_format((float)$disco['precio'], 2) ?> <small class="fs-5 text-secondary">MXN</small>
                    </span>
                    <?php if ((int)$disco['stock'] > 0): ?>
                        <span class="badge bg-success px-3 py-2">
                            En stock (<?= (int)$disco['stock'] ?> disponibles)
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger px-3 py-2">Agotado</span>
                    <?php endif; ?>
                </div>

                <p class="text-light lh-lg mb-4">
                    <?= nl2br(htmlspecialchars($disco['descripcion'])) ?>
                </p>

                <div class="card-disco rounded p-3 mb-4">
                    <div class="row g-3 small">
                        <div class="col-sm-6">
                            <span class="text-secondary d-block">Disquera</span>
                            <strong class="text-white"><?= htmlspecialchars($disco['disquera']) ?></strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-secondary d-block">Año</span>
                            <strong class="text-white"><?= htmlspecialchars($disco['anio']) ?></strong>
                        </div>
                    </div>
                </div>

                <?php if ((int)$disco['stock'] > 0): ?>
                    <form action="carrito.php" method="POST" class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <input type="hidden" name="accion" value="agregar">
                        <input type="hidden" name="id_disco" value="<?= (int)$disco['id_disco'] ?>">

                        <div class="input-group" style="max-width: 140px;">
                            <span class="input-group-text bg-dark text-secondary border-secondary">Cant.</span>
                            <input
                                type="number"
                                name="cantidad"
                                class="form-control bg-dark text-white border-secondary text-center"
                                value="1"
                                min="1"
                                max="<?= (int)$disco['stock'] ?>"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-vinil px-4 py-2">
                            <i class="bi bi-cart-plus me-2"></i>Agregar al Carrito
                        </button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-secondary px-4 py-2 mb-4" disabled>
                        <i class="bi bi-x-circle me-2"></i>Sin existencias por el momento
                    </button>
                <?php endif; ?>


                <?php if ($spotify_id !== ''): ?>
                    <div class="mt-4">
                        <p class="text-uppercase text-primary small fw-bold mb-2">
                            <i class="bi bi-spotify me-1"></i> Escucha un adelanto
                        </p>
                        <iframe
                            style="border-radius: 12px;"
                            src="https://open.spotify.com/embed/album/<?= urlencode($spotify_id) ?>?utm_source=generator&theme=0"
                            width="100%"
                            height="400"
                            frameborder="0"
                            allowfullscreen=""
                            allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                            loading="lazy">
                        </iframe>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>