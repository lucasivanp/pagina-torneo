            </div> <!-- Fin del container-fluid -->
        </div> <!-- Fin del admin-content -->
    </div> <!-- Fin del admin-wrapper -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script para el sidebar móvil -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            sidebar.classList.toggle('show');
        }

        // Cerrar sidebar al hacer clic en un enlace en móviles
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.admin-sidebar a');
            const sidebar = document.getElementById('adminSidebar');
            
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('show');
                    }
                });
            });

            // Cerrar sidebar al hacer clic fuera en móviles
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    if (!sidebar.contains(e.target) && !e.target.closest('.mobile-menu-toggle')) {
                        sidebar.classList.remove('show');
                    }
                }
            });
        });

        // Ajustar sidebar en cambio de tamaño de ventana
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('adminSidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });
    </script>

    <!-- Scripts adicionales específicos de la página -->
    <?php if (isset($scripts_adicionales)): ?>
        <?php foreach ($scripts_adicionales as $script): ?>
            <script src="<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

</body>
</html>
