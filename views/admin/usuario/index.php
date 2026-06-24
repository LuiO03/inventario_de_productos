<?php 
    headerAdmin();
    partialBreadcrumb();
    $entidad = getEntidadDinamica();
?>
<div class="contenedor-header">
    <h1>Lista de <span class="text-primario">Usuarios</span></h1>
    <p>Esta es la página de usuarios.</p>
</div>
<div class="control-panel">
    <div class="buscador-container">
        <i class="ri-search-eye-line buscador-icon"></i>
        <input type="text" id="buscadorPersonalizado" placeholder="Buscar usuario por nombre o correo..." class="control-buscador" name="buscador">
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
        <span>Filtrar Rol</span>
        <div class="selector-input">
            <i class="ri-shield-user-line selector-icon"></i>
            <select id="filtroRol" class="control-selector">
                <option value="">Todos</option>
                <?php foreach ($roles as $rol): ?>
                    <option value="<?= htmlspecialchars($rol->getNombre()) ?>">
                        <?= htmlspecialchars($rol->getNombre()) ?>
                    </option>
                <?php endforeach; ?>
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
    PermisoHelper::tienePermiso('usuario', 'exportar') || 
    PermisoHelper::tienePermiso('usuario', 'eliminar')): 
?>
<div class="contenedor-botones">
    <div class="botones-export">

        <?php if (PermisoHelper::tienePermiso('usuario', 'exportar')): ?>
        <form class="pdf-seleccion" id="formExportarPdf" action="<?= BASE_URL ?>usuario/exportarPdf" method="POST" target="_blank">
            <input type="hidden" name="ids" id="idsSeleccionadosPdf">
            <button type="submit" class="btn-export btn-pdf">
                <i class="ri-file-pdf-2-line"></i>
                <span class="export-text">PDF</span>
                <span class="export-numb"></span>
            </button>
        </form>
        <?php endif; ?>

        <?php if (PermisoHelper::tienePermiso('usuario', 'exportar')): ?>
        <form class="excel-seleccion" id="formExportarExcel" action="<?= BASE_URL ?>usuario/exportarExcel" method="POST">
            <input type="hidden" name="ids" id="idsSeleccionadosExcel">
            <button type="submit" class="btn-export btn-excel">
                <i class="ri-file-excel-2-line"></i>
                <span class="export-text">Excel</span>
                <span class="export-numb"></span>
            </button>
        </form>
        <?php endif; ?>

        <?php if (PermisoHelper::tienePermiso('usuario', 'eliminar')): ?>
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
                    PermisoHelper::tienePermiso('usuario', 'exportar') || 
                    PermisoHelper::tienePermiso('usuario', 'eliminar')
                ): ?>
                    <th class="column-check-th">
                        <span>
                            <input type="checkbox" id="checkAll">
                        </span>
                    </th>
                <?php endif; ?>
                <th class="column-id-th">ID</th>
                <th class="column-img-th">Foto</th>
                <th class="column-name-th">Nombre</th>
                <th class="column-apellido-th">Apellido</th>
                <th class="column-correo-th">Correo</th>
                <th class="column-rol-th">Rol</th>
                <th class="column-telefono-th">Teléfono</th>
                <th class="column-estado-th">Estado</th>
                <th class="column-fecha-hidden-th">Fecha</th>
                <th class="column-opciones-sm-th">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($usuarios)): ?>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <?php if (
                            PermisoHelper::tienePermiso('usuario', 'exportar') || 
                            PermisoHelper::tienePermiso('usuario', 'eliminar')
                        ): ?>
                            <td class="column-check-td">
                                <span>
                                    <input type="checkbox" class="check-row" value="<?= $usuario->getId() ?>">
                                </span>
                            </td>
                        <?php endif; ?>
                        <td class="column-id-td"><?= htmlspecialchars($usuario->getId()) ?></td>
                        <td class="column-img-td"> 
                            <?php if ($usuario->getAvatar()): ?>
                                <img src="<?= htmlspecialchars($usuario->getAvatar()) ?>" 
                                    alt="Usuario" class="avatar-img imagen-visoreable" data-lg-group="usuarios"  data-nombre="<?= htmlspecialchars($usuario->getNombre()." ".$usuario->getApellido()) ?>" data-descripcion="<?= htmlspecialchars($usuario->getNombreRol()."(a)") ?>">
                            <?php else: ?>
                                <div class="avatar-iniciales" style="background: <?= $usuario->getColorAvatar()['background'] ?>;color: <?= $usuario->getColorAvatar()['color'] ?>;border: 1px solid <?= $usuario->getColorAvatar()['color'] ?>;">
                                    <?= $usuario->getIniciales() ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="column-name-td">
                            <div>
                                <?= htmlspecialchars($usuario->getNombre()) ?><strong class="column-mbdata-td"> - #<?= htmlspecialchars($usuario->getId()) ?></strong>
                            </div>
                        </td>
                        <td class="column-apellido-td"><?= htmlspecialchars($usuario->getApellido()) ?></td>
                        <td class="column-correo-td" title="<?= htmlspecialchars($usuario->getCorreo()) ?>"><?= htmlspecialchars($usuario->getCorreo()) ?></td>
                        <td class="column-rol-td"><?= htmlspecialchars($usuario->getNombreRol()) ?></td>
                        <td class="column-telefono-td"><?= htmlspecialchars($usuario->getTelefono() ?? 'Sin teléfono') ?></td>

                        <td class="column-estado-td" data-label="Estado:">
                            <span class="estado-texto d-print-inline"><?= $usuario->getEstado() ? 'Visible' : 'Oculto' ?></span>
                            
                            <?php if (PermisoHelper::tienePermiso('usuario', 'cambiar_estado') && $usuario->getId() !== Session::get('usuario_id')): ?>
                                <!-- Switch habilitado solo si NO es la cuenta logueada -->
                                <label class="switch-tabla">
                                    <input type="checkbox" id="switch-usuario-<?= $usuario->getId() ?>" 
                                        class="toggle-estado" 
                                        data-id="<?= $usuario->getId() ?>"
                                        <?= $usuario->getEstado() ? 'checked' : '' ?> 
                                        name="estado">
                                    <span class="slider"></span>
                                </label>
                            <?php else: ?>
                                <!-- Para la propia cuenta, solo mostramos el estado como medalla -->
                                <?php if ($usuario->getEstado()): ?>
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

                        <td class="column-fecha-hidden-td"><?= htmlspecialchars($usuario->getCreatedAt()) ?></td>
                        <td class="column-opciones-sm-td">
                            <div class="table-botones">
                                <button class="btn-ver-usuario boton btn-info" data-id="<?= $usuario->getId() ?>" title="Ver detalles">
                                    <span class="boton-icon"><i class="ri-eye-2-fill"></i></span>
                                    <span class="boton-text">Ver</span>
                                </button>
                                <?php if (PermisoHelper::tienePermiso('usuario', 'editar')): ?>
                                    <a href="<?= BASE_URL ?>usuario/edit/<?= $usuario->getSlug() ?>" class="boton btn-warning" title="Editar usuario">
                                        <span class="boton-icon"><i class="ri-edit-circle-fill"></i></span>
                                        <span class="boton-text">Editar</span>
                                    </a>
                                <?php endif; ?>
                                <?php if (PermisoHelper::tienePermiso('usuario', 'eliminar') && $usuario->getId() !== Session::get('usuario_id')): ?>
                                    <button type="button" class="boton btn-danger" 
                                        data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                        data-id="<?= $usuario->getId() ?>" title="Eliminar usuario">
                                        <span class="boton-icon"><i class="ri-delete-bin-2-fill"></i></span>
                                        <span class="boton-text">Borrar</span>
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
    getModal("modal-usuario");
    menuFlotante();
    modalFlash($mensaje);
    modalConfirmacion();
    footerAdmin();
?>