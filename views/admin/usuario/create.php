<?php
headerAdmin();
partialBreadcrumb();
?>

<div class="contenedor-header">
    <h1>Agregar <span class="text-primario">Usuario</span></h1>
    <p>Aquí puedes registrar un nuevo usuario en el sistema.</p>
</div>

<form action="<?= BASE_URL ?>usuario/store" method="post" enctype="multipart/form-data" class="formulario" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF(); ?>">

    <div class="formulario-contenido">
        <div class="formulario-columna-nowrap">
            <?php alertValidate(); ?>
            <small class="form-aviso">
                Los campos con asterisco (<span class="text-primario"><i class="ri-asterisk"></i></span>) son obligatorios.
            </small>

            <!-- Nombre -->
            <div class="input-group-nowrap">
                <label for="nombre" class="form-label">
                    Nombre<small class="text-primario"><i class="ri-asterisk"></i></small>
                </label>
                <div class="input-contenedor">
                    <i class="ri-user-line input-icono" id="input-icono-nombre"></i>
                    <input type="text" id="nombre" name="nombre" required placeholder="Ingrese el nombre" value="<?= htmlspecialchars($old['nombre'] ?? '') ?>">
                    <i id="input-estado-nombre" class="input-estado"></i>
                </div>
                <small id="error-nombre" class="error-text"></small>
            </div>

            <!-- Apellido -->
            <div class="input-group-nowrap">
                <label for="apellido" class="form-label">
                    Apellido<small class="text-primario"><i class="ri-asterisk"></i></small>
                </label>
                <div class="input-contenedor">
                    <i class="ri-user-follow-line input-icono" id="input-icono-apellido"></i>
                    <input type="text" id="apellido" name="apellido" required placeholder="Ingrese el apellido" value="<?= htmlspecialchars($old['apellido'] ?? '') ?>">
                    <i id="input-estado-apellido" class="input-estado"></i>
                </div>
                <small id="error-apellido" class="error-text"></small>
            </div>

            <!-- Correo -->
            <div class="input-group-nowrap">
                <label for="correo" class="form-label">
                    Correo electrónico<small class="text-primario"><i class="ri-asterisk"></i></small>
                </label>
                <div class="input-contenedor">
                    <i class="ri-mail-line input-icono" id="input-icono-correo"></i>
                    <input type="email" id="correo" name="correo" required placeholder="Ingrese el correo electrónico" value="<?= htmlspecialchars($old['correo'] ?? '') ?>">
                    <i id="input-estado-correo" class="input-estado"></i>
                </div>
                <small id="error-correo" class="error-text"></small>
            </div>

            <!-- Contraseña -->
            <div class="input-group-nowrap">
                <label for="contrasena" class="form-label">
                    Contraseña<small class="text-primario"><i class="ri-asterisk"></i></small>
                </label>
                <div class="input-contenedor">
                    <i class="ri-lock-password-line input-icono" id="input-icono-contrasena"></i>
                    <input type="password" id="contrasena" name="contrasena" required placeholder="Ingrese una contraseña segura">
                    <i id="input-estado-contrasena" class="input-estado"></i>
                </div>
                <small id="error-contrasena" class="error-text"></small>
            </div>

            <!-- Rol -->
            <div class="input-group-nowrap">
                <label for="rol_id" class="form-label">
                    Rol<small class="text-primario"><i class="ri-asterisk"></i></small>
                </label>
                <div class="input-contenedor">
                    <i class="ri-shield-user-line input-icono" id="input-icono-rol"></i>
                    <select id="rol_id" name="rol_id" class="form-select" required>
                        <option value="">Seleccione un rol</option>
                        <?php foreach ($roles as $rol): ?>
                            <option value="<?= $rol->getId() ?>" <?= (isset($old['rol_id']) && $old['rol_id'] == $rol->getId()) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($rol->getNombre()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <i id="input-estado-rol" class="input-estado select"></i>
                </div>
                <small id="error-rol" class="error-text"></small>
            </div>

            <!-- Estado -->
            <div class="input-group-nowrap">
                <label for="estado" class="form-label">
                    Estado<small class="text-primario"><i class="ri-asterisk"></i></small>
                </label>
                <div class="input-contenedor">
                    <i class="ri-toggle-line input-icono" id="input-icono-estado"></i>
                    <select id="estado" name="estado" class="form-select" required>
                        <option value="">Seleccione un estado</option>
                        <option value="1" <?= (isset($old['estado']) && $old['estado'] == '1') ? 'selected' : '' ?>>Activo</option>
                        <option value="0" <?= (isset($old['estado']) && $old['estado'] == '0') ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                    <i id="input-estado-estado" class="input-estado select"></i>
                </div>
                <small id="error-estado" class="error-text"></small>
            </div>
        </div>

        <div class="formulario-columna-nowrap">
            <!-- Imagen -->
            <div class="input-group-nowrap">
                <label class="form-label">Foto de perfil</label>
                <div class="contenedor-upload">
                    <div class="upload-header" id="preview-container">
                        <img id="preview-imagen" src="" alt="Vista previa vacía" draggable="false" style="display: none;">
                        <i class="ri-image-add-line upload-icon" id="upload-icon" style="display: block;"></i>
                        <p id="preview-texto" style="display: block;">
                            <strong>Arrastra tu imagen aquí</strong><br>
                            o selecciónala desde tu dispositivo.
                        </p>
                    </div>
                    <small id="error-imagen" class="error-text"></small>
                    <div class="upload-footer">
                        <label for="imagen" class="btn-image boton-subir-imagen" title="Subir imagen">
                            <i class="ri-upload-cloud-2-fill"></i> <span>Subir imagen</span>
                        </label>
                        <button type="button" id="btn-quitar-imagen" class="btn-image boton-quitar-imagen" title="Quitar imagen actual">
                            <i class="ri-delete-bin-2-fill"></i> <span>Quitar imagen</span>
                        </button>
                        <input type="hidden" name="quitar_imagen" id="quitar-imagen" value="0">
                        <input type="file" name="imagen" id="imagen" accept="image/*">
                    </div>
                </div>
            </div>
            <!-- Teléfono -->
            <div class="input-group-nowrap">
                <label for="telefono" class="form-label">Teléfono</label>
                <div class="input-contenedor">
                    <i class="ri-phone-line input-icono" id="input-icono-telefono"></i>
                    <input type="text" id="telefono" name="telefono" placeholder="Ingrese el teléfono" value="<?= htmlspecialchars($old['telefono'] ?? '') ?>">
                    <i id="input-estado-telefono" class="input-estado"></i>
                </div>
                <small id="error-telefono" class="error-text"></small>
            </div>

            <!-- DNI -->
            <div class="input-group-nowrap">
                <label for="dni" class="form-label">DNI</label>
                <div class="input-contenedor">
                    <i class="ri-id-card-line input-icono" id="input-icono-dni"></i>
                    <input type="text" id="dni" name="dni" placeholder="Ingrese el DNI" value="<?= htmlspecialchars($old['dni'] ?? '') ?>">
                    <i id="input-estado-dni" class="input-estado"></i>
                </div>
                <small id="error-dni" class="error-text"></small>
            </div>

            <!-- Dirección -->
            <div class="input-group-nowrap">
                <label for="direccion" class="form-label">Dirección</label>
                <div class="input-contenedor">
                    <i class="ri-map-pin-line input-icono" id="input-icono-direccion"></i>
                    <textarea id="direccion" name="direccion" rows="3" placeholder="Ingrese la dirección"><?= htmlspecialchars($old['direccion'] ?? '') ?></textarea>
                    <i id="input-estado-direccion" class="input-estado"></i>
                </div>
                <small id="error-direccion" class="error-text"></small>
            </div>
        </div>
    </div>

    <div class="formulario-acciones">
        <a href="<?= BASE_URL ?>usuario/" class="boton-form boton-volver">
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
    import { validarCampo, validarFormulario, validarImagen } from '<?= BASE_URL ?>public/js/validaciones-generales.js';

    // Campos del formulario
    const campos = [
        { id: 'nombre', iconoId: 'input-icono-nombre', estadoId: 'input-estado-nombre', errorId: 'error-nombre', label: 'Nombre', min: 3, max: 50, requerido: true },
        { id: 'apellido', iconoId: 'input-icono-apellido', estadoId: 'input-estado-apellido', errorId: 'error-apellido', label: 'Apellido', min: 3, max: 50, requerido: true },
        { id: 'correo', iconoId: 'input-icono-correo', estadoId: 'input-estado-correo', errorId: 'error-correo', label: 'Correo', tipo: 'correo', requerido: true },
        { id: 'contrasena', iconoId: 'input-icono-contrasena', estadoId: 'input-estado-contrasena', errorId: 'error-contrasena', label: 'Contraseña', tipo: 'contrasena', requerido: true },
        { id: 'rol_id', iconoId: 'input-icono-rol', estadoId: 'input-estado-rol', errorId: 'error-rol', label: 'Rol', esSelect: true, requerido: true },
        { id: 'estado', iconoId: 'input-icono-estado', estadoId: 'input-estado-estado', errorId: 'error-estado', label: 'Estado', esSelect: true, requerido: true },
        { id: 'telefono', iconoId: 'input-icono-telefono', estadoId: 'input-estado-telefono', errorId: 'error-telefono', label: 'Teléfono', tipo: 'telefono', requerido: false },
        { id: 'dni', iconoId: 'input-icono-dni', estadoId: 'input-estado-dni', errorId: 'error-dni', label: 'DNI', tipo: 'dni', requerido: false },
        { id: 'direccion', iconoId: 'input-icono-direccion', estadoId: 'input-estado-direccion', errorId: 'error-direccion', label: 'Dirección', min: 5, max: 150, requerido: false }
    ];
    // Inicializamos validaciones
    campos.forEach(validarCampo);
    // Validación del formulario completo
    validarFormulario({ formSelector: '.formulario', campos, imagen: { requerido: false } });
</script>

<?php
modalFlash($mensaje);
footerAdmin();
?>
