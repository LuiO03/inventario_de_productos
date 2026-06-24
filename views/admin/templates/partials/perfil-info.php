<form action="<?= BASE_URL ?>usuario/actualizarPerfil" method="post" enctype="multipart/form-data" class="formulario" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF(); ?>">
    <input type="hidden" name="id" value="<?= htmlspecialchars($usuario->getId()) ?>">
    
    
    <div class="formulario-contenido">
        <div class="formulario-columna-nowrap">
            <small class="form-aviso">
                Actualizar tu perfil te ayudará a mantener tu cuenta segura y personalizada. <br>
                Los campos con asterisco (<span class="text-primario"><i class="ri-asterisk"></i></span>) son obligatorios.
            </small>
            <?php alertValidate(); ?>

            <div class="input-group-nowrap">
                <h3 class="formulario-subtitulo">Información Personal</h3>
            </div>
            <!-- Nombre -->
            <div class="input-group-nowrap">
                <label for="nombre" class="form-label">Nombre<small class="text-primario"><i class="ri-asterisk"></i></small></label>
                <div class="input-contenedor">
                    <i class="ri-user-line input-icono" id="input-icono-nombre"></i>
                    <input type="text" id="nombre" name="nombre" placeholder="Ingrese el nombre" value="<?= htmlspecialchars($usuario->getNombre()) ?>" required>
                    <i id="input-estado-nombre" class="input-estado"></i>
                </div>
                <small id="error-nombre" class="error-text"></small>
            </div>

            <!-- Apellido -->
            <div class="input-group-nowrap">
                <label for="apellido" class="form-label">Apellido<small class="text-primario"><i class="ri-asterisk"></i></small></label>
                <div class="input-contenedor">
                    <i class="ri-user-follow-line input-icono" id="input-icono-apellido"></i>
                    <input type="text" id="apellido" placeholder="Ingrese el apellido" name="apellido" value="<?= htmlspecialchars($usuario->getApellido()) ?>" required>
                    <i id="input-estado-apellido" class="input-estado"></i>
                </div>
                <small id="error-apellido" class="error-text"></small>
            </div>
            <!-- Correo -->
            <div class="input-group-nowrap">
                <label for="correo" class="form-label">Correo electrónico<small class="text-primario"><i class="ri-asterisk"></i></small></label>
                <div class="input-contenedor">
                    <i class="ri-mail-line input-icono" id="input-icono-correo"></i>
                    <input type="email" id="correo" name="correo" placeholder="Ingrese el correo: ejemplo@correo.com" value="<?= htmlspecialchars($usuario->getCorreo()) ?>" required>
                    <i id="input-estado-correo" class="input-estado"></i>
                </div>
                <small id="error-correo" class="error-text"></small>
            </div>

        </div>

        <div class="formulario-columna-nowrap">
            <div class="input-group-nowrap">
                <h3 class="formulario-subtitulo">Información Adicional</h3>
            </div>
            <!-- Rol -->
            <div class="input-group-nowrap">
                <label for="rol" class="form-label">Rol</label>
                <div class="input-contenedor">
                    <i class="ri-shield-user-line input-icono" id="input-icono-rol"></i>
                    <input type="text" id="rol" name="rol" value="<?= htmlspecialchars($usuario->getNombreRol()) ?>" disabled>
                </div>
            </div>
            <!-- DNI -->
            <div class="input-group-nowrap">
                <label for="dni" class="form-label">DNI</label>
                <div class="input-contenedor">
                    <i class="ri-id-card-line input-icono" id="input-icono-dni"></i>
                    <input type="text" id="dni" name="dni" placeholder="Ingrese el DNI" value="<?= htmlspecialchars($usuario->getDni() ?? '') ?>">
                    <i id="input-estado-dni" class="input-estado"></i>
                </div>
                <small id="error-dni" class="error-text"></small>
            </div>
            <!-- Teléfono -->
            <div class="input-group-nowrap">
                <label for="telefono" class="form-label">Teléfono</label>
                <div class="input-contenedor">
                    <i class="ri-phone-line input-icono" id="input-icono-telefono"></i>
                    <input type="text" id="telefono" name="telefono" placeholder="Ingrese el teléfono" value="<?= htmlspecialchars($usuario->getTelefono() ?? '') ?>">
                    <i id="input-estado-telefono" class="input-estado"></i>
                </div>
                <small id="error-telefono" class="error-text"></small>
            </div>

            <!-- Dirección -->
            <div class="input-group-nowrap">
                <label for="direccion" class="form-label">Dirección</label>
                <div class="input-contenedor">
                    <i class="ri-map-pin-line input-icono" id="input-icono-direccion"></i>
                    <textarea id="direccion" name="direccion" placeholder="Ingrese la dirección" rows="3"><?= htmlspecialchars($usuario->getDireccion() ?? '') ?></textarea>
                    <i id="input-estado-direccion" class="input-estado"></i>
                </div>
                <small id="error-direccion" class="error-text"></small>
            </div>
        </div>
    </div>

    <div class="formulario-acciones edit">
        <a href="<?= BASE_URL ?>main" class="boton-form boton-volver">
            <i class="ri-home-smile-2-fill"></i> Volver al inicio
        </a>
        <button type="submit" class="boton-form boton-actualizar">
            <i class="ri-loop-left-line"></i> Actualizar perfil
        </button>
    </div>
</form>

<script type="module">
  import { validarCampo, validarFormulario, validarImagen } from '<?= BASE_URL ?>public/js/validaciones-generales.js';

  const campos = [
    { id: 'nombre', iconoId: 'input-icono-nombre', estadoId: 'input-estado-nombre', errorId: 'error-nombre', label: 'Nombre', min: 3, max: 50, requerido: true },
    { id: 'apellido', iconoId: 'input-icono-apellido', estadoId: 'input-estado-apellido', errorId: 'error-apellido', label: 'Apellido', min: 3, max: 50, requerido: true },
    { id: 'correo', iconoId: 'input-icono-correo', estadoId: 'input-estado-correo', errorId: 'error-correo', label: 'Correo', tipo: 'correo', requerido: true },
    { id: 'dni', iconoId: 'input-icono-dni', estadoId: 'input-estado-dni', errorId: 'error-dni', label: 'DNI', tipo: 'dni', requerido: false },
    { id: 'telefono', iconoId: 'input-icono-telefono', estadoId: 'input-estado-telefono', errorId: 'error-telefono', label: 'Teléfono', tipo: 'telefono', requerido: false },
    { id: 'direccion', iconoId: 'input-icono-direccion', estadoId: 'input-estado-direccion', errorId: 'error-direccion', label: 'Dirección', min: 5, max: 150, requerido: false }
  ];

  campos.forEach(validarCampo);
  validarFormulario({ formSelector: '.formulario', campos, imagen: { requerido: false } });
</script>