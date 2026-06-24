<!DOCTYPE html>
<html lang="es">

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
      <link rel="stylesheet" href="<?=base_url()?>public/css/base.css">
    <link rel="stylesheet" href="<?=base_url()?>public/css/alert-validate-front.css">
  <link rel="stylesheet" href="<?=base_url()?>public/css/alert-validate-back.css">
  <link rel="stylesheet" href="<?=base_url()?>public/css/formularios.css">
  <link rel="stylesheet" href="<?=base_url()?>public/css/login.css">

</head>
<body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
            <?php alertValidate(); ?>
            <?php if (!empty($mensaje)): ?>
                <div class="alert-validate alert-danger" role="alert">
                    <div class="alert-content d-block text-xs">
                        <strong><?= htmlspecialchars($mensaje['header']) ?>:</strong> <br>
                        <?= $mensaje['message'] ?>
                    </div>
                </div>
            <?php endif; ?>
            <div class="card-body">
                <h2 class="card-title text-center">¡BIENVENIDO USUARIO!</h2>
                
                <form action="<?= BASE_URL ?>auth/authenticate" method="POST" autocomplete="off">
                    <div class="formulario-contenido gap-2">
                        <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF(); ?>">

                        <div class="input-group-nowrap w-100 p-0">
                            <label for="correo" class="form-label">
                                Correo electrónico:
                            </label>
                            <div class="input-contenedor">
                                <i class="ri-mail-line input-icono" id="input-icono-correo"></i>
                                <input type="email" id="correo" name="correo"  placeholder="Ingrese el correo" value="luis@correo.com">
                                <i id="input-estado-correo" class="input-estado"></i>
                            </div>
                            <small id="error-nombre" class="error-text"></small>
                        </div>

                        <div class="input-group-nowrap w-100 p-0">
                            <label for="contrasena" class="form-label">
                                Contraseña:
                            </label>
                            <div class="input-contenedor">
                                <i class="ri-lock-2-line input-icono" id="input-icono-contrasena"></i>
                                <input type="password" id="contrasena" name="contrasena"  placeholder="Ingrese contraseña" value="123456">
                                <i id="input-estado-contrasena" class="input-estado"></i>
                            </div>
                            <small id="error-nombre" class="error-text"></small>
                        </div>
                    </div>
                    <div class="formulario-acciones mt-3">
                        <button type="submit" class="boton-form bg-primario">
                            <i class="ri-login-circle-fill"></i> Iniciar sesión
                        </button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <a href="<?= BASE_URL ?>auth/recuperar" class="link-primary">¿Olvidaste tu contraseña?</a>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Bootstrap Bundle (incluye Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>public/js/formularios.js" defer></script>
  </body>
</html>
