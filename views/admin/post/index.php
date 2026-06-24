<?php
headerAdmin();
partialBreadcrumb();
$entidad = getEntidadDinamica();
?>
<div class="contenedor-header">
    <h1>Lista de Posts</h1>
    <p>Esta es la página de posts.</p>
</div>

<div class="control-panel">
    <!-- Buscador -->
    <div class="buscador-container">
        <i class="ri-search-eye-line buscador-icon"></i>
        <input type="text" id="buscadorPersonalizado" placeholder="Buscar post por título o contenido..." class="control-buscador" name="buscador">
    </div>

    <!-- Selector cantidad -->
    <div class="selector">
        <span>Filas por página</span>
        <div class="selector-input">
            <i class="ri-arrow-down-s-line selector-icon"></i>
            <select id="selectorCantidad" class="control-selector">
                <option value="5">5</option>
                <option value="10" selected data-default="true">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
    </div>

    <!-- Filtro estado -->
    <div class="selector">
        <span>Filtrar estado</span>
        <div class="selector-input">
            <i class="ri-filter-line selector-icon"></i>
            <select id="filtroEstadoPost" class="control-selector">
                <option value="">Todos</option>
                <option value="aprobado">Aprobado</option>
                <option value="borrador">Borrador</option>
                <option value="pendiente">Pendiente</option>
                <option value="rechazado">Rechazado</option>
            </select>
        </div>
    </div>

    <!-- Ordenar -->
    <div class="selector">
        <span>Ordenar por</span>
        <div class="selector-input">
            <i class="ri-sort-desc selector-icon"></i>
            <select id="filtroOrden" class="control-selector">
                <option value="">Ninguno</option>
                <option value="titulo_asc">Título A–Z</option>
                <option value="titulo_desc">Título Z–A</option>
                <option value="fecha_desc_v">Más recientes</option>
                <option value="fecha_asc_v">Más antiguos</option>
                <option value="visitas_desc">Más visitados</option>
                <option value="visitas_asc">Menos visitados</option>
            </select>
        </div>
    </div>
</div>
<div class="contenedor-botones">
    <div class="botones-export">

        <?php if (PermisoHelper::tienePermiso('post', 'exportar')): ?>
            <form class="pdf-seleccion" id="formExportarPdf" action="<?= BASE_URL ?>post/exportarPdf" method="POST" target="_blank">
                <input type="hidden" name="ids" id="idsSeleccionadosPdf">
                <button type="submit" class="btn-export btn-pdf">
                    <i class="ri-file-pdf-2-line"></i>
                    <span class="export-text">PDF</span>
                    <span class="export-numb"></span>
                </button>
            </form>
        <?php endif; ?>

        <?php if (PermisoHelper::tienePermiso('post', 'exportar')): ?>
            <form class="excel-seleccion" id="formExportarExcel" action="<?= BASE_URL ?>post/exportarExcel" method="POST">
                <input type="hidden" name="ids" id="idsSeleccionadosExcel">
                <button type="submit" class="btn-export btn-excel">
                    <i class="ri-file-excel-2-line"></i>
                    <span class="export-text">Excel</span>
                    <span class="export-numb"></span>
                </button>
            </form>
        <?php endif; ?>

        <?php if (PermisoHelper::tienePermiso('post', 'eliminar')): ?>
            <button class="btn-export bg-danger eliminar-seleccion" id="btnEliminarSeleccionados">
                <i class="ri-delete-bin-7-line"></i>
                <span class="export-text">Eliminar</span>
                <span class="export-numb"></span>
            </button>
        <?php endif; ?>

        <!-- Este sí puede ser visible para todos, ya que es solo acción de UI -->
        <button class="btn-export bg-secondary cancelar-seleccion" id="btnCancelarSeleccion">
            <i class="ri-close-large-fill"></i>
            <span class="export-text">Cancelar</span>
        </button>
    </div>
</div>
<!-- Tabla -->
<div class="contenedor">
    <table id="tabla" class="table-sm w-100 tabla-responsive">
        <thead>
            <tr>
                <?php if (
                    PermisoHelper::tienePermiso('post', 'exportar') ||
                    PermisoHelper::tienePermiso('post', 'eliminar')
                ): ?>
                    <th class="column-check-th">
                        <span>
                            <input type="checkbox" id="checkAll">
                        </span>
                    </th>
                <?php endif; ?>
                <th class="column-id-th">ID</th>
                <th class="column-img-th">Img</th>
                <th class="column-name-th">Título</th>
                <th class="column-estado-post-th">Estado</th>
                <th class="column-visitas-th">Visitas</th>
                <th class="column-descripcion-th">Autor</th>
                <th class="column-fecha-th">Creado</th>
                <th class="column-opciones-sm-th">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <?php if (
                            PermisoHelper::tienePermiso('post', 'exportar') ||
                            PermisoHelper::tienePermiso('post', 'eliminar')
                        ): ?>
                            <td class="column-check-td">
                                <span>
                                    <input type="checkbox" class="check-row" value="<?= $post->getId() ?>">
                                </span>
                            </td>
                        <?php endif; ?>
                        <td class="column-id-td" data-label="ID:"><?= htmlspecialchars($post->getId()) ?></td>
                        <td class="column-img-td" data-label="Imagen:">
                            <?php if (!empty($post->imagen_url)): ?>
                                <img src="<?= BASE_URL ?>public/images/posts/<?= htmlspecialchars($post->getImagen()) ?>" alt="post" class="avatar-img imagen-visoreable" data-lg-group="post" data-nombre="<?= htmlspecialchars($post->getTitulo()) ?>" data-descripcion="<?= htmlspecialchars($post->getCreatedAt()) ?>">
                            <?php else: ?>
                                <div class="placeholder-not-img" title="Sin imagen">
                                    <i class="ri-file-close-fill"></i>
                                    <span>Sin imagen</span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="column-name-td">
                            <div>
                                <?= htmlspecialchars($post->getTitulo()) ?><strong class="column-mbdata-td"> - #<?= htmlspecialchars($post->getId()) ?></strong>
                            </div>
                        </td>
                        <td class="column-estado-post-td" data-label="Acción:" data-accion="<?= htmlspecialchars($post->getEstado()) ?>">
                            <span class="d-none"><?= htmlspecialchars($post->getEstado()) ?></span> <!-- valor real oculto -->
                            <?php if ($post->getEstado() === 'pendiente') : ?>
                                <span class="medalla btn-warning">
                                    <i class="ri-time-line"></i> <!-- reloj = en espera -->
                                    <span class="medalla-text">Pendiente</span>
                                </span>

                            <?php elseif ($post->getEstado() === 'publicado') : ?>
                                <span class="medalla btn-success">
                                    <i class="ri-checkbox-circle-line"></i> <!-- check dentro de círculo -->
                                    <span class="medalla-text">Publicado</span>
                                </span>

                            <?php elseif ($post->getEstado() === 'rechazado') : ?>
                                <span class="medalla btn-danger">
                                    <i class="ri-close-circle-line"></i> <!-- ❌ dentro de círculo -->
                                    <span class="medalla-text">Rechazado</span>
                                </span>

                            <?php elseif ($post->getEstado() === 'borrador') : ?>
                                <span class="medalla btn-secondary">
                                    <i class="ri-draft-line"></i> <!-- ícono de borrador -->
                                    <span class="medalla-text">Borrador</span>
                                </span>

                            <?php else : ?>
                                <span class="medalla bg-dark">
                                    <i class="ri-question-line"></i> <!-- desconocido -->
                                    <span class="medalla-text"><?= htmlspecialchars($post->getEstado()) ?></span>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="column-visitas-td"><?= $post->getVisitas() ?></td>
                        <td class="column-descripcion-td"><?= $post->getNombreCreador() ?? '—' ?></td>
                        <td class="column-fecha-td"><?= FechaHelper::formatoCorto($post->getCreatedAt()) ?></td>
                        <td class="column-opciones-xs-td">
                            <div class="table-botones">
                                <button class="btn-ver-post boton btn-info" data-id="<?= $post->getId() ?>">
                                    <span class="boton-icon"><i class="ri-eye-2-fill"></i></span>
                                </button>
                                <?php if (PermisoHelper::tienePermiso('post', 'editar')): ?>
                                    <a href="<?= BASE_URL ?>post/edit/<?= urlencode($post->getSlug()) ?>" class="boton btn-warning">
                                        <span class="boton-icon"><i class="ri-edit-circle-fill"></i></span>
                                    </a>
                                <?php endif; ?>
                                <?php if (PermisoHelper::tienePermiso('post', 'eliminar')): ?>
                                    <button type="button" class="boton btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $post->getId() ?>">
                                        <span class="boton-icon"><i class="ri-delete-bin-2-fill"></i></span>
                                    </button>
                                <?php endif; ?>
                                
                                <?php if (PermisoHelper::tienePermiso('post', 'cambiar_estado')): ?>
                                    <?php if ($post->getEstado() === 'pendiente'): ?>
                                        <i class="ri-more-fill text-muted d-flex align-items-center fs-6"></i>
                                        <button type="button" title="Aprobar post"
                                            class="boton btn-success btn-accion-post"
                                            data-id="<?= $post->getId() ?>"
                                            data-action="aprobar">
                                            <span class="boton-icon">
                                                <i class="ri-send-plane-fill"></i>
                                            </span>
                                        </button>

                                        <button type="button" title="Rechazar post"
                                            class="boton btn-danger btn-accion-post"
                                            data-id="<?= $post->getId() ?>"
                                            data-action="rechazar">
                                            <span class="boton-icon"><i class="ri-close-circle-fill"></i></span>
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
getModal("modal-post");
menuFlotante();
modalFlash($mensaje);
modalConfirmacion();
footerAdmin();
?>