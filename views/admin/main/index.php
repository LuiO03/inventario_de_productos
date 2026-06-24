<?php headerAdmin(); ?>

<div class="contenedor-header-home">
    <?php if (AuthHelper::user('avatar')): ?>
        <img src="<?= AuthHelper::user('avatar') ?>" alt="Avatar" class="header-user-avatar">
    <?php else: ?>
        <div class="header-user-avatar" 
             style="background-color: <?= AuthHelper::user('color_bg') ?>;
                        color: <?= AuthHelper::user('color_txt') ?>;">
            <span><?= AuthHelper::user('iniciales') ?></span>
        </div>
    <?php endif; ?>

    <div class="header-user-info">
        <h2 class="text-primario">Buen día, <?= AuthHelper::user('nombre') ?? 'Invitado'; ?></h2>
        <div>
            <p>Eres <strong><?= AuthHelper::user('rol').'(a)' ?? 'sin rol'; ?></strong></p>
            <small><?= AuthHelper::user('rol_desc') ?? 'Sin descripción del rol'; ?></small>
        </div>
    </div>
</div>
<div class="contenedor-footer-home">
    <div class="wrapper_tabs">
        <input type="radio" class="radio_tab" name="tabs" id="tab1" checked>
        <input type="radio" class="radio_tab" name="tabs" id="tab2">

        <div class="tabs">
            <label for="tab1" class="label_tab">Inicio</label>
            <label for="tab2" class="label_tab">Colaboradores</label>
        </div>
        <div id="tab-inicio" class="tab-content">
            <div class="contenedor-menu">
                <div class="row gx-2 gy-2 gy-md-4 gx-md-4">
                    <!-- Productos -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>producto" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg danger">
                                        <i class="ri-shirt-line display-4 text-danger"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalProductos ?? 0 ?></h1>
                                        <p>Productos</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
    
                    <!-- Categorías -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>categoria" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg info">
                                        <i class="ri-price-tag-3-line display-4 text-info"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalCategorias ?? 0 ?></h1>
                                        <p>Categorías</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Marcas -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>marca" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg warning">
                                        <i class="ri-award-line display-4 text-warning"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalMarcas ?? 0 ?></h1>
                                        <p>Marcas</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
    
                    <!-- Clientes -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>cliente" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg success">
                                        <i class="ri-user-5-line display-4 text-success"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalClientes ?? 0 ?></h1>
                                        <p>Clientes</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
    
                    <!-- Usuarios -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>usuario" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg purple">
                                        <i class="ri-admin-line display-4 text-purple"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalUsuarios ?? 0 ?></h1>
                                        <p>Usuarios</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Roles -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>rol" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg secondary">
                                        <i class="ri-shield-user-line display-4 text-secondary"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalRols ?? 0 ?></h1>
                                        <p>Roles</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Accesos -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>acceso" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg primary">
                                        <i class="ri-login-circle-line display-4 text-primary"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalAccesos ?? 0 ?></h1>
                                        <p>Accesos</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Auditoría -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>auditoria" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg orange">
                                        <i class="ri-file-list-3-line display-4 text-orange"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalAuditorias ?? 0 ?></h1>
                                        <p>Auditoría</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Posts -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>post" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg danger">
                                        <i class="ri-article-line display-4 text-danger"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalPosts ?? 0 ?></h1>
                                        <p>Posts</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Pedidos -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>pedido" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg primary">
                                        <i class="ri-shopping-cart-2-line display-4 text-primary"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalPedidos ?? 0 ?></h1>
                                        <p>Pedidos</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
    
                    <!-- Servicios -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>servicio" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg info">
                                        <i class="ri-tools-line display-4 text-info"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalServicios ?? 0 ?></h1>
                                        <p>Servicios</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
    
                    <!-- Mensajes -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>mensaje" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg pink">
                                        <i class="ri-mail-line display-4 text-pink"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1><?= $totalMensajes ?? 0 ?></h1>
                                        <p>Mensajes</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Seguimiento de serie (herramienta temporal) -->
                    <div class="col-4 col-md-4 col-lg-3">
                        <div class="card targeta h-100 border-0">
                            <a href="<?= BASE_URL ?>serie" class="h-100">
                                <div class="targeta-conteiner">
                                    <div class="card-icon-bg info">
                                        <i class="ri-numbers-line display-4 text-info"></i>
                                    </div>
                                    <div class="card-info">
                                        <h1 class="fs-5">Tool</h1>
                                        <p>Seguimiento de serie</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="tab-colaboradores" class="tab-content">
            <div class="contenedor-menu">
                <div class="row gx-2 gy-2 gy-md-4 gx-md-4">
                    <?php if (!empty($colaboradores)): ?>
                        <?php foreach ($colaboradores as $colaborador): ?>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card targeta h-100 border-0">
                                    <div class="targeta-conteiner-user">
                                        <?php if ($colaborador->getAvatar()): ?>
                                            <img src="<?= htmlspecialchars($colaborador->getAvatar()) ?>" 
                                                alt="Usuario" class="avatar-user imagen-visoreable" data-lg-group="usuarios"  data-nombre="<?= htmlspecialchars($colaborador->getNombre()." ".$colaborador->getApellido()) ?>" data-descripcion="<?= htmlspecialchars($colaborador->getNombreRol()."(a)") ?>">
                                        <?php else: ?>
                                            <div class="avatar-user" style="background: <?= $colaborador->getColorAvatar()['background'] ?>;color: <?= $colaborador->getColorAvatar()['color'] ?>;border: 1px solid <?= $colaborador->getColorAvatar()['color'] ?>;">
                                                <?= $colaborador->getIniciales() ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="card-info-user">
                                            <p class="fw-bolder"><?= htmlspecialchars($colaborador->getNombre()) ?></p>
                                            <p>
                                                <?= htmlspecialchars($colaborador->getApellido()) ?>
                                            </p>
                                            <small><?= htmlspecialchars($colaborador->getNombreRol().'(a)' ?? "Sin rol") ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center">No hay colaboradores registrados.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    modalFlash($mensaje);
    footerAdmin();
?>