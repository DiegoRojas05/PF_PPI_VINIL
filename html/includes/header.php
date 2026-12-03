<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$total_carrito_nav = 0;
$es_admin_nav = false;

if (isset($_SESSION['id_user'])) {
    require_once __DIR__ . '/../config/db.php';
    if (isset($conn) && $conn instanceof mysqli) {
        $id_nav = (int)$_SESSION['id_user'];

        $stmt_nav = $conn->prepare("SELECT COALESCE(SUM(cantidad), 0) AS total FROM carrito WHERE id_user = ?");
        $stmt_nav->bind_param('i', $id_nav);
        $stmt_nav->execute();
        $res_nav = $stmt_nav->get_result()->fetch_assoc();
        $total_carrito_nav = (int)($res_nav['total'] ?? 0);
        $stmt_nav->close();

        $stmt_rol = $conn->prepare("SELECT rol FROM usuarios WHERE id_user = ? LIMIT 1");
        $stmt_rol->bind_param('i', $id_nav);
        $stmt_rol->execute();
        $res_rol = $stmt_rol->get_result()->fetch_assoc();
        $es_admin_nav = isset($res_rol['rol']) && strtolower(trim($res_rol['rol'])) === 'admin';
        $stmt_rol->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Zogovinl | Tienda de Vinilos de Rock en Español</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">


    <link href="assets/css/styles.css?v=<?= time() ?>" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark navbar-zogo px-4 px-lg-5 py-3">
        <a href="index.php" class="navbar-brand d-flex align-items-center">
            <img src="assets/img/Logo.png" alt="Zogovinl" class="me-2" style="height: 45px; width: auto; object-fit: contain;">
            <h2 class="mb-0 text-uppercase text-white">
                Zogo<span class="text-primary">vinl</span>
            </h2>
        </a>
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto py-2 py-lg-0">
                <a href="index.php" class="nav-item nav-link">Inicio</a>
                <a href="catalogo.php" class="nav-item nav-link">Catálogo</a>
                <a href="carrito.php" class="nav-item nav-link">
                    <i class="bi bi-cart3 me-1"></i>Carrito
                    <?php if ($total_carrito_nav > 0): ?>
                        <span class="badge rounded-pill bg-primary ms-1"><?= $total_carrito_nav ?></span>
                    <?php endif; ?>
                </a>
                <?php if ($es_admin_nav): ?>
                    <a href="admin.php" class="nav-item nav-link text-primary fw-semibold">
                        <i class="bi bi-sliders me-1"></i>Admin
                    </a>
                <?php endif; ?>
            </div>
            <div class="d-flex align-items-center gap-2">
                <?php if (isset($_SESSION['id_user'])): ?>
                    <a href="perfil.php" class="btn btn-outline-light btn-sm px-3 py-2">
                        <i class="bi bi-person-circle text-primary me-1"></i>
                        <?= htmlspecialchars($_SESSION['nombre_user']) ?>
                    </a>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm px-3 py-2">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm px-3 py-2">Iniciar Sesión</a>
                    <a href="registro.php" class="btn btn-vinil btn-sm px-3 py-2">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>


    <main class="contenido-principal">