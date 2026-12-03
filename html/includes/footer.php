</main>

    <footer class="container-fluid footer-vinil text-light py-5 mt-auto wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-3">
            <div class="row g-4 justify-content-between align-items-center">
                <div class="col-md-6">
                   <div class="d-flex align-items-center mb-2">
                        <img src="assets/img/Logo.png" alt="Zogovinl" class="me-2" style="height: 36px; width: auto; object-fit: contain;">
                        <h4 class="text-uppercase text-white mb-0">
                            Zogo<span class="text-primary">vinl</span>
                        </h4>
                    </div>
                    <p class="text-secondary mb-0">
                        Ediciones en vinilo de Rock en Español.
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-inline-flex flex-wrap gap-3 mb-2">
                        <a class="text-light text-decoration-none" href="index.php">Inicio</a>
                        <a class="text-light text-decoration-none" href="catalogo.php">Catálogo</a>
                        <a class="text-light text-decoration-none" href="carrito.php">Carrito</a>
                        <a class="text-light text-decoration-none" href="<?= isset($_SESSION['id_user']) ? 'perfil.php' : 'login.php' ?>">Mi Cuenta</a>
                    </div>
                    <p class="text-secondary small mb-0">
                        &copy; <?php echo date('Y'); ?> Zogovinl. Todos los derechos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>



    <a href="#" class="btn btn-lg btn-vinil btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/assets/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <script src="js/main.js"></script>

   
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('input[type="password"]').forEach(function (input) {
                if (input.dataset.toggleListo) return;
                input.dataset.toggleListo = '1';

                const contenedor = document.createElement('div');
                contenedor.className = 'position-relative';
                input.parentNode.insertBefore(contenedor, input);
                contenedor.appendChild(input);

                input.style.paddingRight = '2.75rem';

                const boton = document.createElement('button');
                boton.type = 'button';
                boton.className = 'btn btn-link position-absolute top-50 end-0 translate-middle-y text-secondary border-0 text-decoration-none shadow-none p-0 me-3';
                boton.style.zIndex = '5';
                boton.setAttribute('aria-label', 'Mostrar u ocultar contraseña');
                boton.innerHTML = '<i class="bi bi-eye"></i>';

                boton.addEventListener('click', function () {
                    const estaOculta = input.type === 'password';
                    input.type = estaOculta ? 'text' : 'password';
                    boton.innerHTML = estaOculta
                        ? '<i class="bi bi-eye-slash text-primary"></i>'
                        : '<i class="bi bi-eye"></i>';
                });

                contenedor.appendChild(boton);
            });
        });
    </script>
</body>
</html>