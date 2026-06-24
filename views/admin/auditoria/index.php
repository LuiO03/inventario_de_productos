<?php 
    headerAdmin();
    partialBreadcrumb();
    $entidad = getEntidadDinamica();
?>
<div class="contenedor-header">
    <h1>Auditoría del sistema</h1>
    <p>Registro de acciones realizadas por los usuarios.</p>
</div>

<div class="control-panel">
    <div class="buscador-container">
        <i class="ri-search-eye-line buscador-icon"></i>
        <input type="text" id="buscadorPersonalizado" placeholder="Buscar por usuario, entidad o acción..." class="control-buscador" name="buscador">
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
        <span>Ordenar por</span>
        <div class="selector-input">
            <i class="ri-sort-desc selector-icon"></i>
            <select id="filtroOrden" class="control-selector">
                <option value="">Ninguno</option>
                <option value="fecha_desc_v">Más recientes</option>
                <option value="fecha_asc_v">Más antiguos</option>
                <option value="nombre_asc">Usuario A–Z</option>
                <option value="nombre_desc">Usuario Z–A</option>
            </select>
        </div>
    </div>
    <!-- Filtro por Acción -->
    <div class="selector">
        <span>Acción</span>
        <div class="selector-input">
            <i class="ri-filter-2-line selector-icon"></i>
            <select id="filtroAccion" class="control-selector">
                <option value="">Todas</option>
                <option value="crear">Crear</option>
                <option value="editar">Editar</option>
                <option value="eliminar">Eliminar</option>
                <option value="exportar">Exportar</option>
                <option value="cambiar_estado">Cambio de estado</option>
            </select>
        </div>
    </div>

    <div class="selector">
        <span>Usuario</span>
        <div class="selector-input">
            <i class="ri-user-line selector-icon"></i>
            <select id="filtroUsuario" class="control-selector">
                <option value="">Todos</option>
                <?php foreach ($usuarios as $usuario): ?>
                    <option value="<?= htmlspecialchars($usuario->getNombre() . ' ' . $usuario->getApellido()) ?>">
                        <?= htmlspecialchars($usuario->getNombre()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

<div class="contenedor">
    <table id="tabla" class="table-sm tabla-responsive w-100">
        <thead>
            <tr>
                <th class="column-id-th">ID</th>
                <th class="column-name-th">Usuario</th>
                <th class="column-rol-th">Rol</th>
                <th class="column-entidad-th">Módulo</th>
                <th class="column-accion-th">Acción</th>
                <th class="column-detalle-th">Detalle</th>
                <th class="column-fecha-th">Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($auditorias)): ?>
                <?php foreach ($auditorias as $a): ?>
                    <tr>
                        <td class="column-id-td" data-label="ID:"><?= htmlspecialchars($a->getId()) ?></td>
                        <td class="column-name-td" data-label="Usuario:"><?= htmlspecialchars($a->getUsuarioNombre()) ?></td>
                        <td class="column-rol-td" data-label="Rol:"><?= htmlspecialchars($a->getNombreRol()) ?></td>
                        <td class="column-entidad-td text-center" data-label="Entidad:"><?= htmlspecialchars($a->getEntidadNombre()) ?></td>
                        <td class="column-accion-td" data-label="Acción:" data-accion="<?= htmlspecialchars($a->getAccion()) ?>">
                            <span class="d-none"><?= htmlspecialchars($a->getAccion()) ?></span> <!-- valor real oculto -->
                            <?php if ($a->getAccion() === 'crear') : ?>
                                <span class="medalla btn-success w-100">
                                    <i class="ri-add-large-line"></i>
                                    <span class="medalla-text">Crear</span>
                                </span>
                            <?php elseif ($a->getAccion() === 'editar') : ?>
                                <span class="medalla btn-warning w-100">
                                    <i class="ri-pencil-line"></i>
                                    <span class="medalla-text">Actualizar</span>
                                </span>
                            <?php elseif ($a->getAccion() === 'eliminar') : ?>
                                <span class="medalla btn-danger w-100">
                                    <i class="ri-delete-bin-line"></i>
                                    <span class="medalla-text">Eliminar</span>
                                </span>
                            <?php elseif ($a->getAccion() === 'exportar') : ?>
                                <span class="medalla btn-info w-100">
                                    <i class="ri-file-download-line"></i>
                                    <span class="medalla-text">Exportar</span>
                                </span>
                            <?php elseif ($a->getAccion() === 'cambiar_estado') : ?>
                            <span class="medalla btn-primary w-100">
                                <i class="ri-focus-2-line"></i>
                                <span class="medalla-text">Estado</span>
                            </span>
                            <?php else : ?>
                                <span class="medalla bg-secondary w-100">
                                    <i class="ri-question-line"></i>
                                    <span class="medalla-text"><?= htmlspecialchars($a->getAccion()) ?></span>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="column-detalle-td" data-label="Detalle:">
                            <span><?= TextoHelper::sanitizePostHtml($a->getDescripcion()) ?></span>
                        </td>
                        <td class="column-fecha-td text-center" data-label="Fecha:">
                            <?= FechaHelper::formatoCorto(htmlspecialchars($a->getCreatedAt())) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
    menuFlotante();
    modalFlash($mensaje);
    footerAdmin();
?>
