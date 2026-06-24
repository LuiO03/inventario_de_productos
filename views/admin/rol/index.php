<?php 
    headerAdmin();
    partialBreadcrumb();
    $entidad = getEntidadDinamica();
?>

<div class="contenedor-header">
    <h1>Lista de Roles</h1>
    <p>Gestión de roles del sistema.</p>
</div>
<div class="control-panel">
    <div class="buscador-container">
        <i class="ri-search-eye-line buscador-icon"></i>
        <input type="text" id="buscadorPersonalizado" placeholder="Buscar rol por nombre o descripción..." class="control-buscador" name="buscador">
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

<div class="contenedor">
    <table id="tabla" class="table-sm w-100 tabla-responsive">
        <thead>
            <tr>
                <th class="column-id-th">ID</th>
                <th class="column-name-th">Nombre</th>
                <th class="column-descripcion-th">Descripción</th>
                <th class="column-autor-th">Autor</th>
                <th class="column-fecha-hidden-th">Fecha</th>
                <th class="column-user-th">Usuarios</th>
                <th class="column-estado-th">Estado</th>
                <th class="column-opciones-sm-th">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($roles)): ?>
                <?php foreach ($roles as $rol): ?>
                    <tr>
                        <td class="column-id-td" data-label="ID:"><?= htmlspecialchars($rol->getId()) ?></td>
                        <td class="column-name-td" data-label="Nombre:">
                            <div>
                                <?= htmlspecialchars($rol->getNombre()) ?><strong class="column-mbdata-td"> - #<?= htmlspecialchars($rol->getId()) ?></strong>
                            </div>
                        </td>
                        <td class="column-descripcion-td" data-label="Descripción:"><?= htmlspecialchars($rol->getDescripcion() ?: '[Sin descripción]') ?></td>
                        <td class="column-autor-td" data-label="Creado por:"><?= htmlspecialchars($rol->getNombreCreador() ?: 'Desconocido') ?></td>
                        <td class="column-fecha-hidden-td" data-label="Creado el:"><?= htmlspecialchars($rol->getCreatedAt() ? FechaHelper::formatoCorto($rol->getCreatedAt()) : 'Desconocido') ?></td>
                        <td class="column-user-td" data-label="Usuarios:" class="text-center"><?= $rol->getUsuariosCount() ?? 0 ?></td>

                        <td class="column-estado-td" data-label="Estado:">
                            <span class="estado-texto d-print-inline"><?= $rol->getEstado() ? 'Visible' : 'Oculto' ?></span>
                            <?php if (PermisoHelper::tienePermiso('rol', 'cambiar_estado')): ?>
                                <label class="switch-tabla">
                                    <input type="checkbox" id="switch-rol-<?= $rol->getId() ?>" 
                                        class="toggle-estado" 
                                        data-id="<?= $rol->getId() ?>"
                                        <?= $rol->getEstado() ? 'checked' : '' ?> 
                                        name="estado">
                                    <span class="slider"></span>
                                </label>
                            <?php else: ?>
                                <?php if ($rol->getEstado()): ?>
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

                        <td class="column-opciones-sm-td">
                            <div class="table-botones">
                                <button class="btn-ver boton btn-info" data-id="<?= $rol->getId() ?>" title="Ver detalles">
                                    <span class="boton-text">Ver</span>
                                    <span class="boton-icon"><i class="ri-eye-2-fill"></i></span>
                                </button>
                                <?php if (PermisoHelper::tienePermiso('rol', 'editar')): ?>
                                    <a href="<?= BASE_URL ?>rol/edit/<?= urlencode($rol->getId()) ?>" class="boton btn-warning" title="Editar rol">
                                        <span class="boton-text">Editar</span>
                                        <span class="boton-icon"><i class="ri-edit-circle-fill"></i></span>
                                    </a>
                                <?php endif; ?>
                                <?php if (PermisoHelper::tienePermiso('rol', 'eliminar')): ?>
                                    <button type="button" class="boton btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $rol->getId() ?>" title="Eliminar rol">
                                        <span class="boton-text">Eliminar</span>
                                        <span class="boton-icon"><i class="ri-delete-bin-2-fill"></i></span>
                                    </button>
                                <?php endif; ?>
                                <a href="<?= BASE_URL ?>rol/permisos/<?= $rol->getId(); ?>" class="boton btn-purple" title="Gestionar permisos">
                                    <span class="boton-text">Permisos</span>
                                    <span class="boton-icon"><i class="ri-key-2-fill"></i></span>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>



<?php
    getModal("modal-rol");
    menuFlotante();
    modalFlash($mensaje);
    modalConfirmacion();
    footerAdmin();
?>
