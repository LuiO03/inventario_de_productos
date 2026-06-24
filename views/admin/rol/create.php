<?php
headerAdmin();
partialBreadcrumb();
?>

<div class="contenedor-header">
    <h1>Agregar Rol</h1>
    <p>Aquí puedes agregar un nuevo rol para los usuarios del sistema.</p>
</div>

<form action="<?= BASE_URL ?>rol/store" method="post" class="formulario" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF(); ?>">
    <small class="form-aviso">
        Los campos con asterisco (<span class="text-primario"><i class="ri-asterisk"></i></span>) son obligatorios.
    </small>
    <div class="formulario-contenido">
        <div class="formulario-columna">
            <?php alertValidate(); ?>

            <!-- Nombre -->
            <div class="input-group">
                <label for="nombre" class="form-label">
                    Nombre del Rol<small class="text-primario"><i class="ri-asterisk"></i></small>
                </label>
                <div class="input-contenedor">
                    <i class="ri-shield-user-line input-icono" id="input-icono-nombre"></i>
                    <input type="text" id="nombre" name="nombre" required placeholder="Ingrese el nombre del rol" value="<?= htmlspecialchars($old['nombre'] ?? '') ?>">
                    <i id="input-estado-nombre" class="input-estado"></i>
                </div>
                <small id="error-nombre" class="error-text"></small>
            </div>

            <!-- Estado -->
            <div class="input-group">
                <label for="estado" class="form-label">
                    Estado<small class="text-primario"><i class="ri-asterisk"></i></small>
                </label>
                <div class="input-contenedor">
                    <i class="ri-focus-2-line input-icono" id="input-icono-estado"></i>
                    <select id="estado" name="estado" class="form-select" required>
                        <option value="">Seleccione un estado</option>
                        <option value="1" <?= (isset($old['estado']) && $old['estado'] == '1') ? 'selected' : '' ?>>Habilitado</option>
                        <option value="0" <?= (isset($old['estado']) && $old['estado'] == '0') ? 'selected' : '' ?>>Deshabilitado</option>
                    </select>
                    <i id="input-estado-estado" class="input-estado select"></i>
                </div>
                <small id="error-estado" class="error-text"></small>
            </div>

            
        </div>
        <div class="formulario-columna">
            <!-- Descripción -->
            <div class="input-group">
                <label for="descripcion" class="form-label">
                    Descripción
                </label>
                <div class="input-contenedor">
                    <i class="ri-file-text-line input-icono" id="input-icono-descripcion"></i>
                    <textarea id="descripcion" name="descripcion" rows="3" placeholder="Describe brevemente el rol..."><?= htmlspecialchars($old['descripcion'] ?? '') ?></textarea>
                    <i id="input-estado-descripcion" class="input-estado"></i>
                </div>
                <small id="error-descripcion" class="error-text"></small>
            </div>
        </div>
    </div>

    <div class="formulario-acciones">
        <a href="<?= BASE_URL ?>rol/" class="boton-form boton-volver">
            <i class="ri-arrow-left-circle-fill"></i> Volver
        </a>
        <button type="button" class="boton-form boton-limpiar" id="btnLimpiar">
            <i class="ri-paint-brush-fill"></i> Limpiar
        </button>
        <button type="submit" class="boton-form boton-agregar">
            <i class="ri-save-3-fill"></i> Guardar
        </button>
    </div>
</form>

<script type="module">
    import { validarCampo, validarFormulario } from '<?= BASE_URL ?>public/js/validaciones-generales.js';

    const campos = [
        { id: 'nombre', iconoId: 'input-icono-nombre', estadoId: 'input-estado-nombre', errorId: 'error-nombre', label: 'Nombre', min: 3, max: 50, requerido: true },
        { id: 'descripcion', iconoId: 'input-icono-descripcion', estadoId: 'input-estado-descripcion', errorId: 'error-descripcion', label: 'Descripción', min: 5, max: 150, requerido: false },
        { id: 'estado', iconoId: 'input-icono-estado', estadoId: 'input-estado-estado', errorId: 'error-estado', label: 'Estado', esSelect: true, requerido: true }
    ];

    campos.forEach(validarCampo);
    validarFormulario({ formSelector: '.formulario', campos });
</script>

<?php
modalFlash($mensaje);
footerAdmin();
?>
