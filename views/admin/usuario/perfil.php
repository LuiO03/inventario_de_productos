<?php
headerAdmin();
partialBreadcrumb();
?>

<?php include 'views/admin/templates/partials/perfil-avatar.php'; ?>

<div class="contenedor-header">
  <h1><?php echo htmlspecialchars($usuario->getNombre()) ?></h1>
  <p>Gestiona tu <strong>información personal</strong>, seguridad y descargas.</p>
</div>

<!-- Menú de pestañas -->
<div class="tabs-menu">
  <a class="tab-link active" data-tab="info">
    <i class="ri-user-3-line"></i><span class="tab-link-text">Información</span>
  </a>
  <button class="tab-link" data-tab="password">
    <i class="ri-lock-password-line"></i><span class="tab-link-text">Cambiar contraseña </span>
  </button>
  <button class="tab-link" data-tab="datos">
    <i class="ri-download-cloud-2-line"></i><span class="tab-link-text">Descargar datos </span>
  </button>
</div>
<!-- Contenido -->
<div class="tabs-contenido">
  <!-- Información -->
  <div class="tab-contenido active" id="info">
    <?php include 'views/admin/templates/partials/perfil-info.php'; ?>
  </div>

  <!-- Cambiar contraseña -->
  <div class="tab-contenido" id="password">
    <?php include 'views/admin/templates/partials/perfil-password.php'; ?>
  </div>

  <!-- Descargar datos -->
  <div class="tab-contenido" id="datos">
    <div class="formulario-columna">
      <div class="input-group-nowrap">
        <h3>Descargar tus datos</h3>
        <p>Puedes descargar un archivo con toda la información de tu cuenta.</p>
        <a href="<?= BASE_URL ?>usuario/descargarDatos/<?= $usuario->getId() ?>" 
           class="boton btn-primary">
          <i class="ri-download-2-fill"></i> Descargar archivo
        </a>
      </div>
      <div class="input-group-nowrap">
        <div class="text-center w-100">
          <img src="<?=media()?>/images/resources/download_user.png" alt="download-user" width="200px">
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.tabs-menu {
  display: flex;
  gap: 10px;
  margin-bottom: 10px;
}

.tab-link {
  padding: 10px 20px;
  border-radius: var(--border-radio-card);
  border: none;
  background: var(--color-sidebar);
  cursor: pointer;
  font-weight: 500;
  font-size: var(--font-size-p);
  transition: var(--transition-fondo);
  color: var(--color-text);
  display: flex;
  gap: 5px;
}

@media (max-width: 576px) {
  .tab-link-text{
    display:none;
  }
  .tab-link {
    padding: 10px 20px;
    font-size: var(--font-size-h1);
  }
}
.tab-link:hover {
  background: var(--color-hover);
}

.tab-link.active {
  background: var(--color-primario);
  color: #fff;
}

.tabs-contenido {
  width: 100%;
}

.tabs-contenido .tab-contenido {
  display: none;
}
.tabs-contenido .tab-contenido.active {
  display: block;
  animation: fadeIn 0.3s ease-in-out;
}
@keyframes fadeIn {
  from {opacity:0; transform: translateY(10px);}
  to {opacity:1; transform: translateY(0);}
}
</style>

<script>
document.querySelectorAll('.tab-link').forEach(btn => {
  btn.addEventListener('click', () => {
    // desactivar pestañas
    document.querySelectorAll('.tab-link').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-contenido').forEach(tab => tab.classList.remove('active'));
    
    // activar actual
    btn.classList.add('active');
    document.getElementById(btn.dataset.tab).classList.add('active');
  });
});
</script>

<?php
modalFlash($mensaje);
modalConfirmacion();
footerAdmin();
?>
