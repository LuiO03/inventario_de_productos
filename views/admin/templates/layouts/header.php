<!DOCTYPE html>
<html lang="es">
<?php
  $entidad = getEntidadDinamica();
  $titulo = strtolower($entidad['titulo']); 
  $controlador = strtolower($entidad['controlador']);
  $metodo = strtolower($entidad['metodo']);
?>
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= pageTitle() ?></title>

  <meta name="keywords" content="<?= APP_KEYWORDS ?>">
  <meta name="description" content="<?= APP_DESCRIPTION ?>">
  <meta name="author" content="<?= APP_AUTHOR ?>">

  <!--=============== FAVICON ===============-->
  <link rel="shortcut icon" href="<?= APP_LOGO ?>" type="image/x-icon">
  <!--=============== REMIXICONS ===============-->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
  <!--=============== BOOTSTRAP ===============-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- DataTables Bootstrap 5 CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
  <!-- DataTables Responsive Bootstrap 5 CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightgallery@2.7.2/css/lightgallery-bundle.min.css">
  <script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.2/lightgallery.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.2/plugins/thumbnail/lg-thumbnail.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.2/plugins/zoom/lg-zoom.umd.min.js"></script>
  <!-- Optimización Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- Carga combinada de Lato y Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!--=============== CSS ===============-->
  <link rel="stylesheet" href="<?=media()?>/css/base.css">
  <link rel="stylesheet" href="<?=media()?>/css/datatable.css">
  <link rel="stylesheet" href="<?=media()?>/css/estilos-fondo.css">
  <link rel="stylesheet" href="<?=media()?>/css/tabla.css">
  <link rel="stylesheet" href="<?=media()?>/css/breadcrumb.css">
  <link rel="stylesheet" href="<?=media()?>/css/menuflotante.css">
  <link rel="stylesheet" href="<?=media()?>/css/menu.css">
  <link rel="stylesheet" href="<?=media()?>/css/dashboard.css">
  <link rel="stylesheet" href="<?=media()?>/css/formularios.css">
  <link rel="stylesheet" href="<?=media()?>/css/alert-validate-front.css">
  <link rel="stylesheet" href="<?=media()?>/css/alert-validate-back.css">
  <link rel="stylesheet" href="<?=media()?>/css/fondo-main.css">
  <link rel="stylesheet" href="<?=media()?>/css/categoria-arbol.css">
  <link rel="stylesheet" href="<?=media()?>/css/titulo.css">
  <link rel="stylesheet" href="<?=media()?>/css/keyframes.css">
  <link rel="stylesheet" href="<?=media()?>/css/mensaje-conexion.css">
  <link rel="stylesheet" href="<?=media()?>/css/serie.css">
  <script>
    if (localStorage.getItem("sidebar-estado") === "close") {
      document.documentElement.classList.add("sidebar-cerrado");
    }
    (function() {
      try {
        const savedTheme = localStorage.getItem('theme');
        const prefersLight = window.matchMedia('(prefers-color-scheme: light)').matches;
        const theme = savedTheme || (prefersLight ? 'light' : 'dark');

        if (theme === 'light') {
          document.documentElement.classList.add('light-mode');
        }
      } catch (e) {
        console.error('Error al aplicar el tema desde el inicio', e);
      }
    })();
  </script>

</head>

<body>
  <!-- Sidebar principal -->
  <nav id="sidebar">
    <div class="sidebar-header">
      <img class="sidebar-logo" src="<?=base_url()?>public/images/logos/logo.png" alt="logo del proyecto" />
      <p class="sidebar-logo-texto"><strong>Gecko</strong><span>merce</span></p>
    </div>
    <ul class="sidebar-menu">
      <li class="<?= $controlador === 'main' ? 'active' : '' ?>">
        <a href="<?=base_url()?>" data-label="Inicio">
          <i class="ri-home-4-line icon"></i><span>Home</span>
        </a>
      </li>
      <?php if (
          PermisoHelper::tienePermiso('producto', 'ver') ||
          PermisoHelper::tienePermiso('categoria', 'ver') ||
          PermisoHelper::tienePermiso('marca', 'ver')
      ): ?>
      <li>
        <button
          class="dropdown-btn"
          onclick="toggleSubMenu(this)"
          data-label="Tienda" data-id="tienda">
          <i class="ri-store-2-line icon"></i><span>Tienda</span>
          <i class="ri-arrow-down-s-line arrow-icon"></i>
        </button>
        <ul class="sub-menu">
          <div>
            <?php if (PermisoHelper::tienePermiso('producto', 'ver')): ?>
            <li class="<?= $controlador === 'producto' ? 'active' : '' ?>">
              <a href="<?=base_url()?>producto" data-label="Productos">
                <i class="ri-box-3-line icon"></i><span>Productos</span>
              </a>
            </li>
            <?php endif; ?>
            <?php if (PermisoHelper::tienePermiso('categoria', 'ver')): ?>
            <li class="<?= $controlador === 'categoria' ? 'active' : '' ?>">
              <a href="<?=base_url()?>categoria" data-label="Categorías">
                <i class="ri-price-tag-3-line icon"></i><span>Categorías</span>
              </a>
            </li>
            <?php endif; ?>
            <li class="<?= $controlador === 'categoria' && $metodo === 'arbol' ? 'active' : '' ?>">
              <a href="<?=base_url()?>categoria/arbol" data-label="Categorías/arbol"  data-label="Categorías/arbol">
                <i class="ri-tree-line icon"></i><span>Arbol</span>
              </a>
            </li>
            <?php if (PermisoHelper::tienePermiso('marca', 'ver')): ?>
            <li class="<?= $controlador === 'marca' ? 'active' : '' ?>">
              <a href="<?=base_url()?>marca" data-label="Marcas">
                <i class="ri-award-line icon"></i><span>Marcas</span>
              </a>
            </li>
            <?php endif; ?>
            <li>
              <a href="#" data-label="Carga Masiva">
                <i class="ri-upload-cloud-line icon"></i><span>Carga Masiva</span>
              </a>
            </li>
          </div>
        </ul>
      </li>
      <?php endif; ?>
      <?php if (
        PermisoHelper::tienePermiso('usuario', 'ver') || 
        PermisoHelper::tienePermiso('auditoria', 'ver') || 
        PermisoHelper::tienePermiso('acceso', 'ver') || 
        PermisoHelper::tienePermiso('rol', 'ver')): 
      ?>
      <li>
        <button
          class="dropdown-btn"
          onclick="toggleSubMenu(this)"
          data-label="Gestión de Acceso" data-id="acceso">
          <i class="ri-settings-3-line icon"></i><span>Gestión de Acceso</span>
          <i class="ri-arrow-down-s-line arrow-icon"></i>
        </button>
        <ul class="sub-menu">
          <div>
            <?php if (PermisoHelper::tienePermiso('rol', 'ver')): ?>
            <li class="<?= $controlador === 'rol' ? 'active' : '' ?>">
              <a href="<?=base_url()?>rol" data-label="Roles">
                <i class="ri-shield-user-line icon"></i><span>Roles</span>
              </a>
            </li>
            <?php endif; ?>
            <?php if (PermisoHelper::tienePermiso('usuario', 'ver')): ?>
            <li class="<?= $controlador === 'usuario' ? 'active' : '' ?>">
              <a href="<?=base_url()?>usuario" data-label="Usuarios">
                <i class="ri-id-card-line icon"></i><span>Usuarios</span>
              </a>
            </li>
            <?php endif; ?>
            <?php if (PermisoHelper::tienePermiso('auditoria', 'ver')): ?>
            <li class="<?= $controlador === 'auditoria' ? 'active' : '' ?>">
              <a href="<?=base_url()?>auditoria" data-label="Auditoría">
                <i class="ri-file-list-3-line icon"></i><span>Auditoría</span>
              </a>
            </li>
            <?php endif; ?>
            <?php if (PermisoHelper::tienePermiso('acceso', 'ver')): ?>
            <li class="<?= $controlador === 'acceso' ? 'active' : '' ?>">
              <a href="<?=base_url()?>acceso" data-label="Accesos">
                <i class="ri-login-circle-line icon"></i><span>Accesos</span>
              </a>
            </li>
            <?php endif; ?>
          </div>
        </ul>
      </li>
      <?php endif; ?>
      <?php if (PermisoHelper::tienePermiso('acceso', 'ver')): ?>
      <li class="<?= $controlador === 'post' ? 'active' : '' ?>">
        <a href="<?=base_url()?>post" data-label="Posts">
          <i class="ri-article-line icon"></i><span>Posts</span>
        </a>
      </li>
      <?php endif; ?>
      <li class="">
        <a href="<?=base_url()?>usuario" data-label="Usuarios">
          <i class="ri-user-5-line icon"></i><span>Clientes</span>
        </a>
      </li>
      <li class="<?= $controlador === 'venta' ? 'active' : '' ?>">
        <a href="#" data-label="Ventas">
          <i class="ri-shopping-cart-line icon"></i><span>Ventas</span>
        </a>
      </li>
    </ul>
    <div class="sidebar-footer">
      <div data-tooltip="Prender Luces" class="sidebar-footer-content">
        <i id="modoIcono" class="ri-lightbulb-line icon icon-animado"></i>
        <span id="modoTexto" class="sidebar-footer-texto texto-animado">Prender Luces</span>
        <label class="dark-toggle-switch">
          <input type="checkbox" id="darkToggle" />
          <span class="dark-toggle-slider"></span>
        </label>
      </div>
    </div>
  </nav>
  <div id="tooltip" class="tooltip"></div>
  <!-- Contenedor principal -->
  <div class="layout-wrapper">
    <!-- Topbar -->
    <header class="topbar">
      <div class="topbar-left">
        <button id="toggle-btn">
          <i id="toggle-icon" class="ri-arrow-left-double-fill"></i>
        </button>
      </div>
      <div class="topbar-center">
        <span class="current-date"><?= FechaHelper::fechaActual(); ?></span>
        <div class="logo-central">
          <p class="central-logo-texto"><strong>Gecko</strong><span>merce</span></p>
        </div>
      </div>
      <div class="topbar-right">
        <?php if (AuthHelper::user('avatar')): ?>
          <a href="<?=base_url()?>usuario/perfil" title="Ver perfil">
            <img src="<?= AuthHelper::user('avatar') ?>" alt="Avatar" class="user-avatar">
          </a>
        <?php else: ?>
            <a class="user-avatar" href="<?=base_url()?>usuario/perfil" 
                style="background-color: <?= AuthHelper::user('color_bg') ?>;
                        color: <?= AuthHelper::user('color_txt') ?>;">
                <span><?= AuthHelper::user('iniciales') ?></span>
            </a>
        <?php endif; ?>
        <!-- Botón hamburguesa -->
        <div class="hamburger-menu">
          <button class="user-hamburger-btn" id="user-hamburger-btn" aria-label="Menu toggle">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>
      </div>
    </header>

    <!-- Sidebar del usuario -->
    <aside class="user-sidebar" id="userSidebar">
      <div class="user-sidebar-header">
        <div class="user-avatar-conteiner fondo-estilo-2">
          <?php if (AuthHelper::user('avatar')): ?>
            <img src="<?= AuthHelper::user('avatar') ?>" alt="Avatar" class="user-avatar-large imagen-visoreable" data-lg-group="avatar-sidebar" data-nombre="<?= AuthHelper::user('nombre') ." ". AuthHelper::user('apellido') ?? 'Invitado'; ?>" data-descripcion="<?= AuthHelper::user('rol').'(a)' ?? 'sin rol'; ?>">
          <?php else: ?>
              <div class="user-avatar-large" 
                  style="background-color: <?= AuthHelper::user('color_bg') ?>;
                          color: <?= AuthHelper::user('color_txt') ?>;border: 4px solid <?= AuthHelper::user('color_txt') ?>;">
                  <span><?= AuthHelper::user('iniciales') ?></span>
              </div>
          <?php endif; ?>
        </div>
        <div class="user-info-wrapper">
          <div class="user-text">
            <h6 class="user-name"><?= AuthHelper::user('nombre') ." ". AuthHelper::user('apellido') ?? 'Invitado'; ?></h6>
            <p class="user-role"><?= AuthHelper::user('rol').'(a)' ?? 'sin rol'; ?></p>
          </div>
          <button class="edit-user-btn" title="Editar perfil">
            <i class="ri-pencil-fill"></i>
          </button>
        </div>
      </div>
      <ul class="user-sidebar-menu">
        <li>
          <a href="<?=base_url()?>usuario/perfil">
            <i class="ri-user-line icon"></i>
            <span>Ver perfil</span>
          </a>
        <li>
          <a href="#">
            <i class="ri-settings-3-line icon"></i><span>Configuración</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>auth/logout" class="bg-danger text-white">
            <i class="ri-shut-down-line icon"></i>
            <span>Cerrar sesión</span>
          </a>
        </li>
      </ul>
      <h3 class="user-sidebar-titulo">Notificaciones</h3>
      <ul class="notifications-list">
        <li>
          <a href="#">
            <i class="ri-notification-3-line icon"></i> Tienes 3 tareas pendientes
          </a>
        </li>
        <li>
          <a href="#">
            <i class="ri-mail-line icon"></i> Nuevo mensaje de soporte</li>
          </a>
        <li>
          <a href="#">
            <i class="ri-calendar-event-line icon"></i> Reunión hoy a las 3 PM
          </a>
        </li>
      </ul>
    </aside>

    <main>
      <!--
      <div class="background">
        <span class="ball"></span>
        <span class="ball"></span>
        <span class="ball"></span>
        <span class="ball"></span>
        <span class="ball"></span>
        <span class="ball"></span>
      </div> -->
    <!-- Contenido principal -->

     
    

