<form action="<?= BASE_URL ?>usuario/actualizarPassword" method="post" class="formulario" autocomplete="off">
  <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF(); ?>">
  <input type="hidden" name="id" value="<?= htmlspecialchars($usuario->getId()) ?>">

  

  <div class="formulario-contenido">
    <?php alertValidate(); ?>
    
      <div class="formulario-columna-nowrap">
        
        <!-- Nueva contraseña -->
        <div class="input-group-nowrap">
          <label for="contrasena" class="form-label">Nueva contraseña</label>
          <div class="input-contenedor">
            <i class="ri-lock-password-line input-icono" id="input-icono-contrasena"></i>
            <input type="password" id="contrasena" name="contrasena" placeholder="Dejar vacío si no deseas cambiarla">
            <i id="input-estado-contrasena" class="input-estado"></i>
          </div>
          <small id="error-contrasena" class="error-text"></small>
        </div>
    
      </div>
      <div class="formulario-columna-nowrap">
        <!-- Confirmar contraseña -->
        <div class="input-group-nowrap">
          <label for="contrasena-confirm" class="form-label">Repetir nueva contraseña</label>
          <div class="input-contenedor">
            <i class="ri-lock-2-line input-icono" id="input-icono-contrasena-confirm"></i>
            <input type="password" id="contrasena-confirm" name="contrasena-confirm" placeholder="Repita la nueva contraseña">
            <i id="input-estado-contrasena-confirm" class="input-estado"></i>
          </div>
          <small id="error-contrasena-confirm" class="error-text"></small>
        </div>
      </div>
      <div class="formulario-columna-nowrap">
        <small class="form-aviso">
          Si no deseas cambiar tu contraseña, deja los campos en blanco.
        </small>
    </div>
  </div>

  <div class="formulario-acciones">
    <a href="<?= BASE_URL ?>usuario/perfil" class="boton-form boton-volver">
      <i class="ri-home-smile-2-fill"></i> Volver al inicio
    </a>
    <button type="submit" class="boton-form bg-danger">
      <i class="ri-lock-2-fill"></i> Cambiar Contraseña
    </button>
  </div>
</form>

<script type="module">
  import { validarCampo, validarFormulario } from '<?= BASE_URL ?>public/js/validaciones-generales.js';

  const campos = [
    { id: 'contrasena', iconoId: 'input-icono-contrasena', estadoId: 'input-estado-contrasena', errorId: 'error-contrasena', label: 'Contraseña', tipo: 'contrasena', requerido: false },
    { id: 'contrasena-confirm', iconoId: 'input-icono-contrasena-confirm', estadoId: 'input-estado-contrasena-confirm', errorId: 'error-contrasena-confirm', label: 'Confirmación de contraseña', tipo: 'contrasena-confirm', requerido: false }
  ];

  campos.forEach(validarCampo);
  validarFormulario({ formSelector: '.formulario', campos });
</script>
