<?php

class AuthController extends Controller
{
    protected $model;

    public function __construct()
    {
        parent::__construct();
        $this->loadModel('Usuario'); // importante
    }

    private function redirigirConMensaje($ruta, $tipo, $header, $mensaje)
    {
        FlashHelper::set('mensaje', [
            'type' => $tipo,
            'header' => $header,
            'message' => $mensaje
        ]);
        header('Location: ' . BASE_URL . $ruta);
        exit;
    }

    private function validarLogin(string $correo, string $contrasena, array &$errores): bool
    {
        $errores = [];

        if ($e = Validador::campoObligatorio($correo, 'Correo')) $errores[] = $e;
        if ($e = Validador::email($correo, 'Correo')) $errores[] = $e;
        if ($e = Validador::campoObligatorio($contrasena, 'Contraseña')) $errores[] = $e;
        if ($e = Validador::limitarTexto($contrasena, 'Contraseña', 6, 255)) $errores[] = $e;

        return empty($errores);
    }

    public function login()
    {
        // Muestra la vista, sin lógica de POST
        $this->view->render('auth/login', [
            'mensaje' => $this->view->mensaje,
        ]);
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }

        $errores = [];
        $correo = trim($_POST['correo'] ?? '');
        $contrasena = trim($_POST['contrasena'] ?? '');

        // Validación de campos
        if (!$this->validarLogin($correo, $contrasena, $errores)) {
            FlashHelper::setValidate($errores);
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }

        $usuario   = $this->model->findByCorreo($correo);
        $ip        = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'];

        // Si el usuario existe, verificar bloqueo o estado
        if ($usuario) {
            // 1️⃣ Verificar si el usuario está bloqueado temporalmente
            $bloqueadoHasta = $usuario->getBloqueadoHasta();
            if ($bloqueadoHasta && strtotime($bloqueadoHasta) > time()) {
                $restante = ceil((strtotime($bloqueadoHasta) - time()) / 60);
                FlashHelper::set('mensaje', [
                    'type' => 'danger',
                    'header' => 'Cuenta bloqueada',
                    'message' => "Tu cuenta está bloqueada. Intenta nuevamente en {$restante} minutos."
                ]);
                header('Location: ' . BASE_URL . 'auth/login');
                exit;
            }

            // 2️⃣ Verificar si el usuario está habilitado
            if (!$usuario->getEstado()) {
                // Registrar intento fallido por cuenta deshabilitada
                $this->model->registrarAcceso(
                    $usuario->getId(),
                    $correo,
                    0, // 0 = Fallido
                    $ip,
                    $userAgent,
                    $usuario->getIntentosFallidos(), // No cuenta como error de credenciales, solo registro
                    'login'
                );

                FlashHelper::set('mensaje', [
                    'type' => 'danger',
                    'header' => 'Cuenta deshabilitada',
                    'message' => 'Tu cuenta está deshabilitada. Comunícate con el administrador para más información.'
                ]);
                header('Location: ' . BASE_URL . 'auth/login');
                exit;
            }
        }

        // Validar credenciales
        if ($e = Validador::credenciales($usuario, $contrasena)) {
            $errores[] = $e;

            $userId = $usuario ? $usuario->getId() : null;
            $intentos = $usuario ? $usuario->getIntentosFallidos() + 1 : 0;

            // Registrar acceso fallido
            $this->model->registrarAcceso($userId, $correo, 0, $ip, $userAgent, $intentos, 'login');

            if ($usuario) {
                $intentos = $usuario->getIntentosFallidos() + 1;

                if ($intentos >= MAX_LOGIN_ATTEMPTS) {
                    $this->model->updateBloqueo(
                        $usuario->getId(),
                        date('Y-m-d H:i:s', time() + LOCKOUT_TIME)
                    );

                    FlashHelper::set('mensaje', [
                        'type' => 'danger',
                        'header' => 'Cuenta bloqueada',
                        'message' => "Has superado el <strong>máximo de intentos fallidos</strong>. 
                        Tu cuenta estará bloqueada por <strong>" . (LOCKOUT_TIME/60) . " minutos</strong>."
                    ]);
                } else {
                    // 🔹 Aquí actualizas intentos en la DB
                    $this->model->updateIntentosFallidos($usuario->getId(), $intentos);

                    // 🔹 Y aquí informas al usuario cuántos lleva
                    FlashHelper::set('mensaje', [
                        'type' => 'danger',
                        'header' => 'Error de acceso',
                        'message' => "Credenciales incorrectas. Intento <strong>{$intentos}</strong> de <strong>" . MAX_LOGIN_ATTEMPTS . "</strong>"
                    ]);
                }
            }

            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }
        // -----------------------
        // ✅ Credenciales correctas
        // -----------------------
        Session::set('usuario_id', $usuario->getId());
        Session::set('nombre_usuario', $usuario->getNombre());
        Session::set('apellido_usuario', $usuario->getApellido());
        Session::set('rol_id', $usuario->getRolId());
        Session::set('rol_nombre', $usuario->getNombreRol());
        Session::set('rol_descripcion', $usuario->getDescripcionRol());

        Session::set('usuario_avatar', $usuario->getAvatar());
        Session::set('iniciales_avatar', $usuario->getIniciales());
        $colorAvatar = $usuario->getColorAvatar();
        Session::set('color_avatar_bg', $colorAvatar['background']);
        Session::set('color_avatar_text', $colorAvatar['color']);
        Session::set('ultima_password', $usuario->getUltimaActualizacionPassword());
        Session::set('last_activity', time());

        PermisoHelper::cargarPermisos();
        session_regenerate_id(true);

        // Registrar acceso exitoso
        $this->model->registrarAcceso($usuario->getId(), $correo, 1, $ip, $userAgent, 0, 'login');
        // Actualizar último login
        $this->model->updateUltimoLogin($usuario->getId());
        // Resetear intentos al iniciar sesión correctamente
        $this->model->resetIntentosFallidos($usuario->getId());

        header('Location: ' . BASE_URL . 'main');
        exit;
    }

    public function logout()
    {
        $userId = Session::get('usuario_id');
        $ip = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'];

        $this->model->registrarAcceso($userId, null, 1, $ip, $userAgent, null, 'logout');

        Session::destroy();
        $this->view->render('auth/login', [
            'mensaje' => $this->view->mensaje,
        ]);
        exit;
    }
}

