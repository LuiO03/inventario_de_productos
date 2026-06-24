<?php
headerAdmin();
partialBreadcrumb();
?>

<div class="contenedor-header">
  <h1>#<?= htmlspecialchars($marca->getId()) ?> - <?= htmlspecialchars($marca->getNombre()) ?></h1>
  <p>Editar <strong>Categoría</strong></p>
</div>

<form action="<?= BASE_URL ?>marca/update/<?= urlencode($marca->getSlug()) ?>" method="post" enctype="multipart/form-data" class="formulario" autocomplete="off">
  <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF(); ?>">
  <input type="hidden" name="id" value="<?= htmlspecialchars($marca->getId()) ?>">
  
  <div class="formulario-contenido">
    <div class="formulario-columna-nowrap">
      <?php alertValidate(); ?>
      <small class="form-aviso">
        Los campos con asterisco (<span class="text-primario"><i class="ri-asterisk"></i></span>) son obligatorios.
      </small>
      <!-- Nombre -->
      <div class="input-group-nowrap">
        <label for="nombre" class="form-label">
          Nombre de la Marca<small class="text-primario"><i class="ri-asterisk"></i></small>
        </label>
        <div class="input-contenedor">
          <i class="ri-price-tag-3-line input-icono" id="input-icono-nombre" ></i>
          <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($marca->getNombre()) ?>" required placeholder="Ingrese el nombre">
          <i id="input-estado-nombre" class="input-estado"></i>
        </div>
        <small id="error-nombre" class="error-text"></small>
      </div>

      <!-- Estado -->
      <div class="input-group-nowrap">
        <label for="estado" class="form-label">
          Estado<small class="text-primario"><i class="ri-asterisk"></i></small>
        </label>
        <div class="input-contenedor">
          <i class="ri-focus-2-line input-icono" id="input-icono-estado"></i>
          <select id="estado" name="estado" class="form-select">
            <option value="1" <?= $marca->getEstado() ? 'selected' : '' ?>>Habilitado</option>
            <option value="0" <?= !$marca->getEstado() ? 'selected' : '' ?>>Deshabilitado</option>
          </select>
          <i id="input-estado-estado" class="input-estado select"></i>
        </div>
        <small id="error-estado" class="error-text"></small>
      </div>

      <!-- Descripción -->
      <div class="input-group-nowrap">
        <label for="descripcion" class="form-label">
          Descripción<small class="text-primario"><i class="ri-asterisk"></i></small>
        </label>
        <div class="input-contenedor">
          <i class="ri-file-text-line input-icono" id="input-icono-descripcion"></i>
          <textarea id="descripcion" name="descripcion" rows="3" placeholder="Describe brevemente..."><?= htmlspecialchars($marca->getDescripcion()) ?></textarea>
          <i id="input-estado-descripcion" class="input-estado"></i>
        </div>
        <small id="error-descripcion" class="error-text"></small>
      </div>
    </div>

    <div class="formulario-columna-nowrap">
      <div class="input-group-nowrap">
        <label class="form-label">Imagen de la marca</label>
        <div class="contenedor-upload">
          <div class="upload-header" id="preview-container">
            <?php if ($marca->getImagen()) : ?>
              <img id="preview-imagen" src="<?= BASE_URL . 'public/images/marcas/' . $marca->getImagen() ?>" alt="Vista previa de la imagen" draggable="false" style="display: block;">
              <span class="info-imagen" id="nombre-archivo" title="<?= htmlspecialchars($marca->getImagen()) ?>"><?= htmlspecialchars($marca->getImagen()) ?></span>
              <i class="ri-image-add-line upload-icon" id="upload-icon" style="display: none;"></i>
              <p id="preview-texto" style="display: none;">
                <strong>Arrastra tu imagen aquí</strong><br>
                o selecciónala desde tu dispositivo.
              </p>
            <?php else : ?>
              <img id="preview-imagen" src="" alt="Vista previa vacía" draggable="false" style="display: none;">
              <i class="ri-file-close-line upload-icon text-muted" id="upload-icon" style="display: block;"></i>
              <p id="preview-texto" style="display: block;">
                <strong>Imagen no encontrada</strong> <br>
                La imagen registrada ya no existe en el servidor. <br>
                <span>Por favor, sube una nueva para continuar.</span>
              </p>
            <?php endif; ?>
          </div>
          <small id="error-imagen" class="error-text"></small>
          <div class="upload-footer">
            <label for="imagen" class="btn-image boton-subir-imagen" title="Subir nueva imagen">
              <i class="ri-upload-cloud-2-fill"></i> <span>Subir imagen</span>
            </label>
              <button type="button" id="btn-quitar-imagen" class="btn-image boton-quitar-imagen" title="Quitar imagen actual">
                <i class="ri-delete-bin-2-fill"></i> <span>Quitar imagen</span>
              </button>
            <input type="hidden" name="quitar_imagen" id="quitar-imagen" value="0">
            <input type="file" name="imagen" id="imagen" accept="image/*">
          </div>
        </div>
        <small id="error-imagen" class="error-text"></small>
      </div>
    </div>
  </div>

  <div class="formulario-acciones edit">
    <a href="<?= BASE_URL ?>marca/" class="boton-form boton-volver">
      <i class="ri-arrow-left-circle-fill"></i> Volver
    </a>
    <button type="submit" class="boton-form boton-actualizar">
      <i class="ri-loop-left-line"></i> Actualizar
    </button>
  </div>
</form>


<?php
  modalFlash($mensaje);
  footerAdmin();
?>
