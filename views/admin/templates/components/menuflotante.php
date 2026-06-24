<?php
  $entidad = getEntidadDinamica();
  $entidadKey = strtolower($entidad['titulo']); 
?>

<?php if (
    PermisoHelper::tienePermiso($entidadKey, 'exportar') || 
    PermisoHelper::tienePermiso($entidadKey, 'crear')): 
?>
<div class="fab-wrapper" id="fabWrapper">
  <!-- Fondo externo independiente -->
  <div class="fab-overlay" id="fabOverlay"></div>

  <!-- Acciones ocultas -->
  <div class="fab-actions">
    <?php if (PermisoHelper::tienePermiso($entidadKey, 'exportar')): ?>
      <form id="formExportarPdfMovil" class="formExportar" action="<?= BASE_URL ?><?= $entidad['titulo'] ?>/exportarPdf" method="POST" target="_blank">
        <input type="hidden" name="ids" id="idsSeleccionadosPdfMovil">
        <button class="fab-btn pdf" title="Exportar PDF"><i class="ri-file-pdf-2-fill"></i></button>
      </form>
    <?php endif; ?>
    <?php if (PermisoHelper::tienePermiso($entidadKey, 'exportar')): ?>
      <form id="formExportarExcelMovil" class="formExportar" action="<?= BASE_URL ?><?= $entidad['titulo'] ?>/exportarExcel" method="POST">
        <input type="hidden" name="ids" id="idsSeleccionadosExcelMovil">
        <button class="fab-btn excel" title="Exportar Excel"><i class="ri-file-excel-fill"></i></button>
      </form>
    <?php endif; ?>
    <?php if (PermisoHelper::tienePermiso($entidadKey, 'crear')): ?>
      <a href="<?= BASE_URL .$entidad['titulo']?>/create" class="fab-btn agregar" title="Agregar <?= $entidad['titulo'] ?>">
        <i class="ri-add-circle-fill"></i>
      </a>
    <?php endif; ?>
  </div>

  <!-- Botón principal -->
  <button class="fab-btn toggle" id="fabToggle"><i class="ri-add-large-fill"></i></button>
</div>
<?php endif; ?>

<script>
  const fabWrapper = document.getElementById('fabWrapper');
  const fabToggle = document.getElementById('fabToggle');
  const fabOverlay = document.getElementById('fabOverlay');

  fabToggle.addEventListener('click', (e) => {
    e.stopPropagation();
    fabWrapper.classList.toggle('open');
    fabOverlay.classList.toggle('open');
  });

  document.addEventListener('click', (e) => {
    if (!fabWrapper.contains(e.target)) {
      fabWrapper.classList.remove('open');
      fabOverlay.classList.remove('open');
    }
  });
</script>