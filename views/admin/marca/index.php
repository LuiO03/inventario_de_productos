<?php 
    headerAdmin();
    partialBreadcrumb();
    $entidad = getEntidadDinamica();
?>
<div class="contenedor-header">
    <h1>Lista de Marcas</h1>
    <p>Esta es la página de marcas.</p>
</div>
<div class="control-panel">
    <div class="buscador-container">
        <i class="ri-search-eye-line buscador-icon"></i>
        <input type="text" id="buscadorPersonalizado" placeholder="Buscar marca por nombre o descripción..." class="control-buscador" name="buscador">
    </div>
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
    <div class="selector">
        <span>Filtrar estado</span>
        <div class="selector-input">
            <i class="ri-filter-line selector-icon"></i>
            <select id="filtroEstado" class="control-selector">
                <option value="">Todos</option>
                <option value="Visible">Habilitado</option>
                <option value="Oculto">Deshabilitado</option>
            </select>
        </div>
    </div>
    <div class="selector">
        <span>Ordenar por</span>
        <div class="selector-input">
            <i class="ri-sort-desc selector-icon"></i>
            <select id="filtroOrden" class="control-selector">
                <option value="">Ninguno</option>
                <option value="nombre_asc">A–Z</option>
                <option value="nombre_desc">Z–A</option>
                <option value="fecha_desc">Más recientes</option>
                <option value="fecha_asc">Más antiguos</option>
            </select>
        </div>
    </div>
</div>
<?php if (
    PermisoHelper::tienePermiso('marca', 'exportar') || 
    PermisoHelper::tienePermiso('marca', 'eliminar')): 
?>
<div class="contenedor-botones">
    <div class="botones-export">

        <?php if (PermisoHelper::tienePermiso('marca', 'exportar')): ?>
        <form class="pdf-seleccion" id="formExportarPdf" action="<?= BASE_URL ?>marca/exportarPdf" method="POST" target="_blank">
            <input type="hidden" name="ids" id="idsSeleccionadosPdf">
            <button type="submit" class="btn-export btn-pdf">
                <i class="ri-file-pdf-2-line"></i>
                <span class="export-text">PDF</span>
                <span class="export-numb"></span>
            </button>
        </form>
        <?php endif; ?>

        <?php if (PermisoHelper::tienePermiso('marca', 'exportar')): ?>
        <form class="excel-seleccion" id="formExportarExcel" action="<?= BASE_URL ?>marca/exportarExcel" method="POST">
            <input type="hidden" name="ids" id="idsSeleccionadosExcel">
            <button type="submit" class="btn-export btn-excel">
                <i class="ri-file-excel-2-line"></i>
                <span class="export-text">Excel</span>
                <span class="export-numb"></span>
            </button>
        </form>
        <?php endif; ?>

        <?php if (PermisoHelper::tienePermiso('marca', 'eliminar')): ?>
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
<?php endif; ?>

<div class="contenedor">
    <table id="tabla" class="table-sm w-100 tabla-responsive">
        <thead>
            <tr>
                <?php if (
                    PermisoHelper::tienePermiso('marca', 'exportar') || 
                    PermisoHelper::tienePermiso('marca', 'eliminar')
                ): ?>
                    <th class="column-check-th">
                        <span>
                            <input type="checkbox" id="checkAll">
                        </span>
                    </th>
                <?php endif; ?>
                <th class="column-id-th">ID</th>
                <th class="column-img-th">Img</th>
                <th class="column-name-th">Nombre</th>
                <th class="column-descripcion-th">Descripción</th>
                <th class="column-estado-th">Estado</th>
                <th class="column-fecha-hidden-th">Fecha</th>
                <th class="column-opciones-th">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($marcas)): ?>
                <?php foreach ($marcas as $marca): ?>
                    <tr>
                        <?php if (
                            PermisoHelper::tienePermiso('marca', 'exportar') || 
                            PermisoHelper::tienePermiso('marca', 'eliminar')
                        ): ?>
                            <td class="column-check-td">
                                <span>
                                    <input type="checkbox" class="check-row" value="<?= $marca->getId() ?>">
                                </span>
                            </td>
                        <?php endif; ?>
                        <td class="column-id-td" data-label="ID:"><?= htmlspecialchars($marca->getId()) ?></td>
                        <td class="column-img-td" data-label="Imagen:">
                            <?php if (!empty($marca->imagen_url)): ?>
                                <img src="<?= BASE_URL ?>public/images/marcas/<?= htmlspecialchars($marca->getImagen()) ?>" alt="marca" class="avatar-img imagen-visoreable" data-lg-group="marcas" data-nombre="<?= htmlspecialchars($marca->getNombre()) ?>" data-descripcion="<?= htmlspecialchars($marca->getDescripcion()) ?>">
                            <?php else: ?>
                                <div class="placeholder-not-img" title="Sin imagen">
                                    <i class="ri-file-close-fill"></i>
                                    <span>Sin imagen</span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="column-name-td" data-label="Nombre:">
                            <div>
                                <?= htmlspecialchars($marca->getNombre()) ?><strong class="column-mbdata-td"> - #<?= htmlspecialchars($marca->getId()) ?></strong>
                            </div>
                        </td>
                        <td class="column-descripcion-td" data-label="Descripción:"><?= htmlspecialchars($marca->getDescripcion() ?: '[Sin descripción]') ?></td>

                        
                        <td class="column-estado-td" data-label="Estado:">
                            <span class="estado-texto d-print-inline"><?= $marca->getEstado() ? 'Visible' : 'Oculto' ?></span>
                            <?php if (PermisoHelper::tienePermiso('marca', 'cambiar_estado')): ?>
                                <label class="switch-tabla">
                                    <input type="checkbox" id="switch-marca-<?= $marca->getId() ?>" 
                                        class="toggle-estado" 
                                        data-id="<?= $marca->getId() ?>"
                                        <?= $marca->getEstado() ? 'checked' : '' ?> 
                                        name="estado">
                                    <span class="slider"></span>
                                </label>
                            <?php else: ?>
                                <?php if ($marca->getEstado()): ?>
                                    <span class="medalla bg-success text-white">
                                        <i class="ri-eye-line"></i>
                                        <span class="medalla-text">Habilitado</span>
                                    </span>
                                <?php else: ?>
                                    <span class="medalla bg-secondary text-white">
                                        <i class="ri-eye-off-line"></i>
                                        <span class="medalla-text">Deshabilitado</span>
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td class="column-fecha-hidden-td"><?= htmlspecialchars($marca->getCreatedAt()) ?></td>
                        <td class="column-opciones-td">
                            <div class="table-botones">
                                <button class="btn-ver-marca btn btn-sm btn-info" data-id="<?= $marca->getId() ?>">
                                    <span class="boton-text">Ver</span>
                                    <span class="boton-icon"><i class="ri-eye-2-fill"></i></span>
                                </button>
                                <?php if (PermisoHelper::tienePermiso('marca', 'editar')): ?>
                                    <a href="<?= BASE_URL ?>marca/edit/<?= urlencode($marca->getSlug()) ?>" class="btn btn-sm btn-warning">
                                        <span class="boton-icon"><i class="ri-edit-circle-fill"></i></span>
                                        <span class="boton-text">Editar</span>
                                    </a>
                                <?php endif; ?>
                                <?php if (PermisoHelper::tienePermiso('marca', 'eliminar')): ?>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $marca->getId() ?>">
                                        <span class="boton-text">Borrar</span>
                                        <span class="boton-icon"><i class="ri-delete-bin-2-fill"></i></span>
                                    </button>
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
    getModal("modal-marca");
    menuFlotante();
    modalFlash($mensaje);
    modalConfirmacion();
    footerAdmin();
?>
