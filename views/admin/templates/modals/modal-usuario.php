
<!-- Modal Detalles Usuario -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg"><!-- modal-lg para más espacio -->
    <div class="modal-content">
      <div class="modal-header border-0">
        <h6 class="modal-title">Detalles del Usuario</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <h2 id="modal-tabla-titulo" class="modal-nombre"></h2>

        <div class="row align-items-center w-100">
          <!-- Columna izquierda: Foto + Botón -->
          <div class="col-12 col-md-4 d-flex justify-content-center align-items-center flex-column text-md-start mb-3 mb-md-0">
            <img id="modal-foto" class="img-thumbnail d-none modal-foto mb-3 imagen-visoreable" data-lg-group="usuario-modal" alt="Foto Usuario">
            <div id="modal-sin-foto" class="d-none mb-3 text-center">
              <i class="ri-account-circle-fill" style="font-size: 130px;"></i><br>
              <span>Sin foto</span>
            </div>

            <?php if (PermisoHelper::tienePermiso('usuario', 'editar')): ?>
                <div class="modal-buttons-container">
                    <a id="modal-edit-link" class="boton btn-warning btn-sm">
                        <span class="boton-text">Editar</span>
                        <span class="boton-icon"><i class="ri-edit-circle-fill"></i></span>
                    </a>
                </div>
            <?php endif; ?>
          </div>

          <!-- Columna derecha: Tabla -->
          <div class="col-12 col-md-8">
            <table class="table-sm w-100">
              <tr><td class="fw-bolder px-2">ID:</td><td class="text-start px-2" id="modal-id"></td></tr>
              <tr><td class="fw-bolder px-2">Nombre:</td><td class="text-start px-2" id="modal-nombre"></td></tr>
              <tr><td class="fw-bolder px-2">Apellido:</td><td class="text-start px-2" id="modal-apellido"></td></tr>
              <tr><td class="fw-bolder px-2">Correo:</td><td class="text-start px-2" id="modal-correo"></td></tr>
              <tr><td class="fw-bolder px-2">Dirección:</td><td class="text-start px-2" id="modal-direccion"></td></tr>
              <tr><td class="fw-bolder px-2">DNI:</td><td class="text-start px-2" id="modal-dni"></td></tr>
              <tr><td class="fw-bolder px-2">Rol:</td><td class="text-start px-2" id="modal-rol"></td></tr>
              <tr><td class="fw-bolder px-2">Teléfono:</td><td class="text-start px-2" id="modal-telefono"></td></tr>
              <tr><td class="fw-bolder px-2">Estado:</td><td class="text-start px-2" id="modal-estado"></td></tr>
              <tr><td class="fw-bolder px-2">Último login:</td><td class="text-start px-2" id="modal-ultimo-login"></td></tr>
              <tr>
                    <td class="text-start fw-bolder px-2">Creado por:</td>
                    <td class="text-start px-2">
                        <span class="d-flex justify-content-between flex-wrap">
                            <span id="modal-creado-por"></span>
                            <div>
                                <i class="ri-calendar-schedule-fill text-primario"></i>
                                <span class="text-primario" id="modal-created-at"></span>
                            </div>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="text-start fw-bolder px-2">Modificado por:</td>
                    <td class="text-start px-2">
                        <div class="d-flex justify-content-between flex-wrap">
                            <span id="modal-modificado-por"></span>
                            <div>
                                <i class="ri-calendar-schedule-fill text-primario"></i>
                                <span class="text-primario" id="modal-updated-at"></span>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 justify-content-center">
        <button type="button" class="boton bg-modal-close" data-bs-dismiss="modal">
            <span class="boton-icon text-base-inverted"><i class="ri-close-line"></i></span>
            <span class="boton-text">Cerrar</span>
        </button>
      </div>
    </div>
  </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-ver-usuario').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            fetch(`${'<?= BASE_URL ?>'}usuario/show/${id}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                const titulo = `${data.nombre ?? ''} ${data.apellido ?? ''}`.trim();
                document.getElementById('modal-tabla-titulo').textContent = titulo || '-';
                document.getElementById('modal-id').textContent = data.id ?? '-';
                document.getElementById('modal-nombre').textContent = data.nombre ?? '-';
                document.getElementById('modal-apellido').textContent = data.apellido ?? '-';
                document.getElementById('modal-correo').textContent = data.correo ?? '-';
                document.getElementById('modal-direccion').innerHTML = data.direccion ?? '<span class="text-muted">Sin dirección</span>';
                document.getElementById('modal-dni').innerHTML = data.dni ?? '<span class="text-muted">Sin DNI</span>';
                document.getElementById('modal-rol').textContent = data.rol ?? '-';
                document.getElementById('modal-telefono').innerHTML = data.telefono ?? '<span class="text-muted">Sin teléfono</span>';
                document.getElementById('modal-estado').innerHTML = data.estado 
                    ? '<span class="medalla bg-success"><i class="ri-eye-line"></i> Habilitado</span>'
                    : '<span class="medalla bg-secondary"><i class="ri-eye-off-line"></i> Deshabilitado</span>';
                document.getElementById('modal-ultimo-login').innerHTML = data.ultimo_login ?? '<span class="text-muted">Sin registros</span>';
                document.getElementById('modal-creado-por').textContent = data.creado_por ?? '-';
                document.getElementById('modal-modificado-por').textContent = data.modificado_por ?? '-';
                document.getElementById('modal-created-at').textContent = data.created_at || '-';
                document.getElementById('modal-updated-at').textContent = data.updated_at || '-';

                const foto = document.getElementById('modal-foto');
                const sinFoto = document.getElementById('modal-sin-foto');
                if (data.imagen_url) {
                    foto.src = data.imagen_url;
                    foto.classList.remove('d-none');
                    sinFoto.classList.add('d-none');
                } else {
                    foto.classList.add('d-none');
                    sinFoto.classList.remove('d-none');
                }
                const editLink = document.getElementById('modal-edit-link');
                if (editLink) {
                    editLink.href = `${'<?= BASE_URL ?>'}usuario/edit/${data.slug}`;
                }
                new bootstrap.Modal(document.getElementById('viewModal')).show();
            });
        });
    });
});
</script>


