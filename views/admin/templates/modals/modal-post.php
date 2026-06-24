<!-- Modal ver Post -->
<div class="modal fade modal-slide-animate" id="viewPostModal" tabindex="-1" aria-labelledby="viewPostModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold" id="viewPostModalLabel">Detalles del Post</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <h2 id="modal-tabla-titulo" class="modal-nombre"></h2>

                <?php if (PermisoHelper::tienePermiso('post', 'editar')): ?>
                    <div class="text-end">
                        <a id="modal-post-edit-link" class="boton btn-warning btn-sm">
                            <span class="boton-text">Editar</span>
                            <span class="boton-icon"><i class="ri-edit-circle-fill"></i></span>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="w-100 m-0 row g-3 align-items-start">
                    <!-- Columna izquierda (datos) -->
                    <div class="col-md-7">
                        <table class="table-sm w-100">
                            <tbody>
                                <tr>
                                    <td class="fw-bolder px-2">ID:</td>
                                    <td class="px-2"><span id="modal-post-id"></span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder px-2">Título:</td>
                                    <td class="px-2"><span id="modal-post-titulo"></span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder px-2">Slug:</td>
                                    <td class="px-2"><span id="modal-post-slug"></span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder px-2">Estado:</td>
                                    <td class="px-2"><span id="modal-post-estado"></span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder px-2">Visitas:</td>
                                    <td class="px-2"><span id="modal-post-visitas"></span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder px-2">Creado por:</td>
                                    <td class="text-start px-2">
                                        <div class="d-flex justify-content-between flex-wrap">
                                            <span id="modal-post-creado-por"></span>
                                            <div>
                                                <i class="ri-calendar-schedule-fill text-primario"></i>
                                                <span class="text-primario" id="modal-post-creado"></span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder px-2">Modificado por:</td>
                                    <td class="text-start px-2">
                                        <div class="d-flex justify-content-between flex-wrap">
                                            <span id="modal-post-modificado-por"></span>
                                            <div>
                                                <i class="ri-calendar-schedule-fill text-primario"></i>
                                                <span class="text-primario" id="modal-post-modificado"></span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder px-2">Revisado por:</td>
                                    <td class="text-start px-2">
                                        <div class="d-flex justify-content-between flex-wrap">
                                            <span id="modal-post-aprobado-por"></span>
                                            <div>
                                                <i class="ri-calendar-schedule-fill text-primario"></i>
                                                <span class="text-primario" id="modal-post-revisado"></span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Columna derecha (imagen/carrusel) -->
                    <div class="col-md-5 text-center">
                        <div id="modal-post-carrusel" class="carousel slide d-none" data-bs-ride="carousel">
                            <div class="carousel-inner" id="modal-post-carrusel-inner"></div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#modal-post-carrusel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#modal-post-carrusel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>

                        <!-- Miniaturas -->
                        <div id="modal-post-thumbs" class="d-flex justify-content-center flex-wrap gap-2 mt-2"></div>

                        <!-- Fallback si no hay imágenes -->
                        <div id="modal-post-sin-imagen" class="modal-sin-imagen d-none">
                            <i class="ri-landscape-fill"></i>
                            <span>Sin imagen</span>
                        </div>
                    </div>

                </div>
                <!-- Contenido del post (extenso) -->
                <div id="modal-post-contenido-container" class="w-100 p-3">
                    <h6 class="fw-bold mb-1">Contenido:</h6>
                    <div id="modal-post-contenido" class="contenido-resumido"></div>
                    <button type="button" id="btn-ver-mas" class="btn btn-link text-xs mt-2 p-0">Ver más</button>
                </div>
            </div>

            <!-- Footer con botones centrados -->
            <div class="modal-footer border-0 justify-content-center gap-0 flex-wrap">
                <?php if (PermisoHelper::tienePermiso('post', 'cambiar_estado')): ?>
                    <div id="modal-post-acciones" class="d-none d-flex gap-2">
                        <button type="button"
                            class="boton btn-success btn-accion-post"
                            data-id="" title="Aprobar post"
                            data-action="aprobar">
                            <span class="boton-icon"><i class="ri-send-plane-fill"></i></span>
                            <span class="boton-text">Aprobar post</span>
                        </button>

                        <button type="button"
                            class="boton btn-danger btn-accion-post"
                            data-id="" title="Rechazar post"
                            data-action="rechazar">
                            <span class="boton-icon"><i class="ri-close-circle-fill"></i></span>
                            <span class="boton-text">Rechazar post</span>
                        </button>
                    </div>
                <?php endif; ?>
                <button type="button" class="boton bg-modal-close" data-bs-dismiss="modal">
                    <span class="boton-icon text-base-inverted"><i class="ri-close-line"></i></span>
                    <span class="boton-text">Cerrar</span>
                </button>
            </div>
        </div>
    </div>
</div>
<style>
    #viewPostModal .img-thumbnail {
        border-width: 3px !important;
        padding: 0 !important;
    }

    #viewPostModal .border-primary {
        border: 3px solid var(--color-primary) !important; /* resalta en azul Bootstrap */
        box-shadow: 0 0 6px rgba(0, 123, 255, 0.5);     /* brillo sutil */
    }

    .contenido-resumido img{
        width: 200px;
        height: 150px;
        object-fit: cover;
        border-radius: var(--border-radio-card);
        pointer-events: none;
        align-content: center;
    }

    #modal-post-contenido-container {
        width: 100%; /* ocupa todo el ancho */
        font-size: var(--font-size-xs);
        background-color: var(--color-stripet-table);
        border: 1px solid var(--color-border);
        border-radius: var(--border-radius-elements);
    }

    .contenido-resumido {
        max-height: 150px; /* altura inicial */
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: pre-wrap; /* respeta saltos de línea */
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.btn-ver-post').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;

                fetch(`${'<?= BASE_URL ?>'}post/show/${id}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Error al obtener datos');
                        return response.json();
                    })
                    .then(data => {
                        // ====== Datos texto ======
                        const tablatitulo = `${data.titulo}`;
                        document.getElementById('modal-tabla-titulo').textContent = tablatitulo || 'Sin título';
                        document.getElementById('modal-post-titulo').textContent = data.titulo || 'Sin título';
                        document.getElementById('modal-post-id').innerHTML = data.id ? '#' + data.id : '<span class="text-muted">ID no disponible</span>';
                        document.getElementById('modal-post-slug').innerHTML = data.slug || '<span class="text-muted">Sin slug</span>';
                        document.getElementById('modal-post-contenido').innerHTML = data.contenido || '<span class="text-muted">Contenido no disponible</span>';

                        let estadoHTML;
                        switch (data.estado) {
                            case 'publicado':
                                estadoHTML = `<span class="medalla bg-success">
                                    <i class="ri-checkbox-circle-line"></i> Publicado
                                </span>`;
                                break;
                            case 'rechazado':
                                estadoHTML = `<span class="medalla bg-danger">
                                    <i class="ri-close-circle-line"></i> Rechazado
                                </span>`;
                                break;
                            case 'borrador':
                                estadoHTML = `<span class="medalla bg-secondary">
                                    <i class="ri-draft-line"></i>
                                    <span class="medalla-text">Borrador</span>
                                </span>`;
                                break;
                            case 'pendiente':
                                estadoHTML = `<span class="medalla bg-warning">
                                    <i class="ri-time-line text-dark"></i>
                                    <span class="medalla-text text-dark">Pendiente</span>
                                </span>`;
                                break;
                            default:
                                estadoHTML = `<span class="medalla bg-secondary">
                                    <i class="ri-question-line"></i> Estado desconocido
                                </span>`;
                        }
                        document.getElementById('modal-post-estado').innerHTML = estadoHTML;

                        document.getElementById('modal-post-visitas').textContent = data.visitas ?? 0;
                        document.getElementById('modal-post-creado-por').innerHTML = data.creado_por || '<span class="text-muted">Usuario desconocido</span>';
                        document.getElementById('modal-post-modificado-por').innerHTML = data.modificado_por || '<span class="text-muted">Usuario desconocido</span>';
                        document.getElementById('modal-post-aprobado-por').innerHTML = data.revisado_por || '<span class="text-muted">Pendiente de aprobación</span>';
                        document.getElementById('modal-post-creado').textContent = data.creado || '-';
                        document.getElementById('modal-post-modificado').textContent = data.modificado || '-';
                        document.getElementById('modal-post-revisado').textContent = data.revisado || '—';

                        const editLink = document.getElementById('modal-post-edit-link');
                        if (editLink) editLink.href = `${'<?= BASE_URL ?>'}post/edit/${data.slug}`;

                        // ====== Imágenes / Carrusel ======
                        const carrusel = document.getElementById('modal-post-carrusel');
                        const carruselInner = document.getElementById('modal-post-carrusel-inner');
                        const sinImagen = document.getElementById('modal-post-sin-imagen');
                        const thumbs = document.getElementById('modal-post-thumbs');
                        carruselInner.innerHTML = '';
                        thumbs.innerHTML = '';

                        let imagenes = [];

                        if (data.imagen_url) {
                            imagenes.push({
                                url: data.imagen_url
                            });
                        }

                        if (Array.isArray(data.imagenes)) {
                            data.imagenes.forEach(img => {
                                if (img.url) imagenes.push(img);
                            });
                        }

                        if (imagenes.length > 0) {
                            carrusel.classList.remove('d-none');
                            sinImagen.classList.add('d-none');

                            imagenes.forEach((img, index) => {
                                // Item carrusel
                                const item = document.createElement('div');
                                item.classList.add('carousel-item');
                                if (index === 0) item.classList.add('active');
                                item.innerHTML = `<img src="${img.url}" 
                                class="d-block w-100 rounded imagen-visoreable" 
                                data-lg-group="post-${data.id}" 
                                alt="Imagen del post">`;
                                carruselInner.appendChild(item);

                                // Miniatura
                                const thumb = document.createElement('img');
                                thumb.src = img.url;
                                thumb.classList.add('img-thumbnail');
                                thumb.style.width = '70px';
                                thumb.style.cursor = 'pointer';
                                if (index === 0) thumb.classList.add('border', 'border-danger');

                                thumb.addEventListener('click', () => {
                                    // cambiar slide en carrusel
                                    const active = carruselInner.querySelector('.carousel-item.active');
                                    if (active) active.classList.remove('active');
                                    carruselInner.children[index].classList.add('active');

                                    // marcar miniatura activa
                                    thumbs.querySelectorAll('img').forEach(t => t.classList.remove('border', 'border-primary'));
                                    thumb.classList.add('border', 'border-primary');
                                });

                                thumbs.appendChild(thumb);
                            });
                        } else {
                            carrusel.classList.add('d-none');
                            sinImagen.classList.remove('d-none');
                        }

                        // ====== Acciones ======
                        const accionesContainer = document.getElementById('modal-post-acciones');
                        if (accionesContainer) {
                            const approveBtn = accionesContainer.querySelector('[data-action="aprobar"]');
                            const rejectBtn = accionesContainer.querySelector('[data-action="rechazar"]');
                            approveBtn.dataset.id = data.id;
                            rejectBtn.dataset.id = data.id;

                            if (data.estado === 'pendiente') {
                                accionesContainer.classList.remove('d-none');
                            } else {
                                accionesContainer.classList.add('d-none');
                            }
                        }

                        // ====== Mostrar modal ======
                        new bootstrap.Modal(document.getElementById('viewPostModal')).show();
                    })
                    .catch(error => {
                        console.error(error);
                        document.getElementById('modal-post-titulo').textContent = 'Error';
                        document.getElementById('modal-post-contenido').textContent = 'No se pudo cargar el post';
                    });
            });
        });
    });
    document.getElementById('btn-ver-mas').addEventListener('click', function() {
        const contenido = document.getElementById('modal-post-contenido');
        contenido.style.maxHeight = contenido.style.maxHeight === 'none' ? '100px' : 'none';
        this.textContent = contenido.style.maxHeight === 'none' ? 'Ver menos' : 'Ver más';
    });
</script>