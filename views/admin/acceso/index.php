<?php
headerAdmin();
partialBreadcrumb();
$entidad = getEntidadDinamica();
?>
<div class="contenedor-header">
    <h1>Gestión de Accesos</h1>
    <p>Control de permisos asignados a los roles y usuarios.</p>
</div>

<div class="control-panel">
    <div class="buscador-container">
        <i class="ri-search-eye-line buscador-icon"></i>
        <input type="text" id="buscadorPersonalizado" placeholder="Buscar por rol, usuario o permiso..." class="control-buscador" name="buscador">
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
        <span>Rol</span>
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
                <th>Correo</th>
                <th>Acción</th>
                <th class="column-result-th">Resultado</th>
                <th class="column-ip-th">IP</th>
                <th class="column-agente-th">Agente</th>
                <th class="column-fecha-acceso-th">Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($accesos)): ?>
                <?php foreach ($accesos as $acceso): ?>
                    <tr>
                        <td class="column-id-td"><?= htmlspecialchars($acceso->getId()) ?></td>
                        <td class="column-name-td"><?= htmlspecialchars($acceso->getUsuarioNombre() ?? 'Invitado') ?></td>
                        <td class="column-correo-td" title="<?= htmlspecialchars($acceso->getCorreo()) ?>">
                            <?= htmlspecialchars($acceso->getCorreo()?? 'Cerró Sesión') ?>
                        </td>
                        <td>
                            <article class="column-various-data">
                                <div class="column-normal-data">
                                    <?php if ($acceso->getAccion() === 'login'): ?>
                                        <span class="medalla btn-success">
                                            <i class="ri-login-box-line"></i> Login
                                        </span>
                                    <?php elseif ($acceso->getAccion() === 'logout'): ?>
                                        <span class="medalla btn-warning">
                                            <i class="ri-logout-box-line"></i> Logout
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="column-hidden-data">
                                    <?php if ($acceso->getExito()): ?>
                                        <span class="medalla btn-success">
                                            <i class="ri-checkbox-circle-line"></i> Éxito
                                        </span>
                                    <?php else: ?>
                                        <span class="medalla btn-danger">
                                            <i class="ri-close-circle-line"></i> Fallo
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </article>
                            
                        </td>
                        <td class="column-result-td">
                            <?php if ($acceso->getExito()): ?>
                                <span class="medalla btn-success">
                                    <i class="ri-checkbox-circle-line"></i> Éxito
                                </span>
                            <?php else: ?>
                                <span class="medalla btn-danger">
                                    <i class="ri-close-circle-line"></i> Fallo
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="column-ip-td"><?= htmlspecialchars($acceso->getIp()) ?></td>
                            <?php
                                $uaData = UserAgentHelper::parse($acceso->getUserAgent());
                                $icon   = UserAgentHelper::getDeviceIcon($uaData['device']);
                            ?>
                        <td class="column-agente-td">
                            <span class="td-icono-agente text-primario">
                                <i class="<?= $icon ?>"></i>
                            </span>
                            <?= $uaData['browser'] ?> <?= $uaData['version'] ?> - <?= $uaData['platform'] ?>
                        </td>
                        <td class="column-fecha-acceso-td"><?= FechaHelper::formatoCorto($acceso->getCreatedAt()) ?></td>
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