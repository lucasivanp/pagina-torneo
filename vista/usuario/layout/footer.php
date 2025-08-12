        </div>
    </main>
    
    <!-- Footer del área de usuario -->
    <footer class="footer-usuario mt-5 py-4 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Panel de Usuario</h5>
                    <p class="text-muted">Gestiona tus torneos y mantente actualizado con todo lo relacionado al pádel.</p>
                </div>
                <div class="col-md-4">
                    <h5>Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php?page=torneos-disponibles" class="text-decoration-none text-muted">Torneos</a></li>
                        <li><a href="index.php?page=mis-inscripciones" class="text-decoration-none text-muted">Mis Inscripciones</a></li>
                        <li><a href="index.php?page=mi-perfil" class="text-decoration-none text-muted">Mi Perfil</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contacto</h5>
                    <p class="text-muted">
                        <i class="fas fa-envelope"></i> info@tododeportessaenzpena.com<br>
                        <i class="fas fa-phone"></i> +54 9 1234-5678
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> Todo Deportes Saenz Peña. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script personalizado para tooltips y popovers -->
    <script>
        // Inicializar tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Marcar el enlace activo en el menú
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = new URLSearchParams(window.location.search).get('page');
            if (currentPage) {
                const activeLink = document.querySelector(`.navbar-usuario .nav-link[href*="${currentPage}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                }
            }
        });
    </script>
</body>
</html>