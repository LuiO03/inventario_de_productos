          
        </main>
    </div>
    <!-- Asegúrate de incluir CSS/JS de GLightbox antes de este script -->
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        function abrirGaleria(img) {
            const grupo = img.dataset.lgGroup || 'default';
            const links = Array.from(document.querySelectorAll(`img.imagen-visoreable[data-lg-group="${grupo}"]`));
            const dynamicEl = links.map(el => ({
                src: el.src,
                thumb: el.src,
                subHtml: `<h4>${el.dataset.nombre || ''}</h4><p>${el.dataset.descripcion || ''}</p>`
            }));
            const index = links.findIndex(el => el === img);

            const gallery = lightGallery(document.createElement('div'), {
                dynamic: true,
                dynamicEl,
                plugins: [lgThumbnail, lgZoom],
                thumbnail: true,
                zoom: true,
                download: false
            });
            gallery.openGallery(index);
        }

        // Delegar click en todo el documento
        document.addEventListener('click', e => {
            const img = e.target.closest('img.imagen-visoreable');
            if (img) abrirGaleria(img);
        });
    });

    </script>
    <?php 
      $entidad = getEntidadDinamica(); 
      $controlador = $entidad['controlador'];
      $metodo = $entidad['metodo'];
    ?>
    <!-- Overlay reutilizable -->
    <div class="overlay" id="overlay"></div>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Bootstrap Bundle (incluye Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables Core -->
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <!-- DataTables Bootstrap 5 JS -->
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <?php if ($metodo === 'index'): ?>
      <script src="<?= BASE_URL ?>public/js/datatable.js" defer></script>
      <script src="<?= BASE_URL ?>public/js/tabla-interacciones.js" defer></script>
    <?php endif; ?>
    <script src="<?= BASE_URL ?>public/js/modales.js" defer></script>
      
    <?php if (in_array($metodo, ['create', 'edit'])): ?>
      <script src="<?= BASE_URL ?>public/js/formularios.js" defer></script>
    <?php endif; ?>
    
    <script src="<?= BASE_URL ?>public/js/dashboard.js" defer></script>
    <script src="<?= BASE_URL ?>public/js/mensaje-conexion.js" defer></script>
  </body>
</html>