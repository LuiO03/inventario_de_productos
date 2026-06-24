<?php
$entidad = getEntidadDinamica();
?>

<!-- Modal de Confirmación Dinámica -->
<div class="modal fade modal-slide-animate" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <!-- Encabezado -->
      <div id="confirmModalHeader" class="modal-header border-0">
        <h6 class="modal-title fw-bold text-white" id="confirmModalLabel">Confirmar Acción</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <!-- Cuerpo -->
      <div class="modal-body py-3 px-0">
        <div class="row w-100 px-1">
          <!-- Texto -->
          <div class="col-9 d-flex flex-column">
            <h6 id="confirmModalTitulo" class="confirm-modal-titulo mb-2">¿Estás seguro?</h6>
            <p id="confirmModalTexto" class="mb-0">Esta acción no se puede deshacer.</p>
          </div>
          <!-- Ícono -->
          <div class="col-3 d-flex justify-content-center align-items-start">
            <i id="confirmModalIcon" class="ri-question-fill modal-icon"></i>
          </div>
        </div>
        <!-- Botones -->
        <form id="confirmModalForm" method="POST" action="" class="d-flex gap-2 justify-content-end align-items-center w-100 px-3 mt-2">
          <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF(); ?>">
          <div id="confirmModalCamposExtra"></div>
          <button type="button" class="boton bg-modal-close" data-bs-dismiss="modal">
            <span class="boton-icon text-base-inverted"><i class="ri-close-line"></i></span>
            <span class="boton-text">No, Cancelar</span>
          </button>
          <button id="confirmModalBtnSubmit" type="submit" class="boton">
            <span class="boton-icon"><i id="confirmModalBtnIcon"></i></span>
            <span id="confirmModalBtnText" class="boton-text">Sí, confirmar</span>
          </button>
        </form>
      </div>

    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // BOTONES DE POST (aprobar/rechazar)
  document.querySelectorAll('.btn-accion-post').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      const actionType = this.dataset.action;

      if (actionType === 'aprobar') {
        mostrarModalConfirmacion({
          titulo: '¿Aprobar este post?',
          mensaje: 'El post será publicado.',
          tipo: 'success',
          btnTexto: 'Sí, aprobar',
          btnIcon: 'ri-check-double-line',
          action: `<?= BASE_URL ?>post/aprobar/${id}`
        });
      }

      if (actionType === 'rechazar') {
        mostrarModalConfirmacion({
          titulo: '¿Rechazar este post?',
          mensaje: 'El post no será publicado.',
          tipo: 'danger',
          btnTexto: 'Sí, rechazar',
          btnIcon: 'ri-close-circle-line',
          action: `<?= BASE_URL ?>post/rechazar/${id}`
        });
      }
    });
  });

  // BOTONES DE ELIMINAR INDIVIDUAL
  document.querySelectorAll('[data-bs-target="#deleteModal"]').forEach(btn => {
    btn.addEventListener('click', function() {
      const id = this.dataset.id;
      mostrarModalConfirmacion({
        titulo: `¿Eliminar <?= $entidad['titulo'] ?>?`,
        tipo: 'danger',
        mensaje: 'Esta acción no se puede deshacer.',
        action: `<?= BASE_URL . $entidad['titulo'] ?>/delete/${id}`
      });
    });
  });

  // ELIMINAR SELECCIONADOS
  const btnEliminar = document.getElementById('btnEliminarSeleccionados');
  if (btnEliminar) {
    btnEliminar.addEventListener('click', function() {
      const ids = Array.from(document.querySelectorAll('.check-row:checked')).map(chk => chk.value);
      if (ids.length === 0) {
        alert('No hay elementos seleccionados');
        return;
      }
      mostrarModalConfirmacion({
        titulo: `¿Deseas eliminar estos ${ids.length} registro(s)?`,
        tipo: 'danger',
        mensaje: 'Se eliminarán permanentemente.',
        action: `<?= BASE_URL . $entidad['titulo'] ?>/deletemultiple`,
        camposExtra: { ids: ids.join(',') }
      });
    });
  }

  // CONFIRMAR CERRAR SESIÓN
  const btnLogout = document.getElementById('btnLogout');
  if (btnLogout) {
    btnLogout.addEventListener('click', function(e) {
      e.preventDefault();
      mostrarModalConfirmacion({
        titulo: '¿Cerrar sesión?',
        mensaje: 'Se cerrará tu sesión actual y tendrás que volver a iniciar sesión.',
        tipo: 'warning',
        btnTexto: 'Sí, cerrar sesión',
        btnIcon: 'ri-shut-down-line',
        action: '<?= BASE_URL ?>auth/logout'
      });
    });
  }
});

// FUNCIÓN GENÉRICA DEL MODAL
function mostrarModalConfirmacion({
  titulo = '¿Estás seguro?',
  mensaje = 'Esta acción no se puede deshacer.',
  action = '',
  method = 'POST',
  tipo = 'danger',
  btnTexto = 'Sí, confirmar',
  btnIcon = 'ri-check-line',
  camposExtra = {}
}) {
  const confirmModalEl = document.getElementById('confirmModal');
  if (!confirmModalEl) return;

  let modal = bootstrap.Modal.getInstance(confirmModalEl);
  if (!modal) modal = new bootstrap.Modal(confirmModalEl, { backdrop: 'static' });

  const form = document.getElementById('confirmModalForm');
  const tituloEl = document.getElementById('confirmModalTitulo');
  const textoEl = document.getElementById('confirmModalTexto');
  const header = document.getElementById('confirmModalHeader');
  const icono = document.getElementById('confirmModalIcon');
  const btnSubmit = document.getElementById('confirmModalBtnSubmit');
  const btnSubmitText = document.getElementById('confirmModalBtnText');
  const btnSubmitIcon = document.getElementById('confirmModalBtnIcon');
  const camposExtraEl = document.getElementById('confirmModalCamposExtra');

  const iconos = {
    danger: 'ri-close-circle-fill',
    warning: 'ri-alert-fill',
    info: 'ri-information-fill',
    success: 'ri-checkbox-circle-fill',
    primary: 'ri-question-fill'
  };

  // Textos dinámicos
  tituloEl.textContent = titulo;
  textoEl.textContent = mensaje;
  form.action = action;
  form.method = method;

  // Header dinámico
  header.className = `modal-header bg-${tipo} border-0`;

  // Ícono dinámico
  icono.className = `modal-icon ${iconos[tipo] || 'ri-question-fill'} text-${tipo}`;

  // Botón dinámico
  btnSubmit.className = `boton btn-${tipo}`;
  btnSubmitText.textContent = btnTexto;
  btnSubmitIcon.className = btnIcon;

  // Campos extra
  camposExtraEl.innerHTML = '';
  for (const name in camposExtra) {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    input.value = camposExtra[name];
    camposExtraEl.appendChild(input);
  }

  modal.show();
}
</script>
