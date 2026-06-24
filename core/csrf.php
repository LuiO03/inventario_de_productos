<?php
    if (session_status() === PHP_SESSION_NONE) session_start();

    // Generación del token CSRF
    function generarTokenCSRF()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    // Validación del token CSRF
    function validarTokenCSRF($tokenRecibido)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $tokenRecibido);
    }

    function protegerContraCSRF()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !validarTokenCSRF($_POST['csrf_token'])) {
                FlashHelper::set('mensaje', [
                    'type' => 'danger',
                    'header' => 'Error de seguridad',
                    'message' => 'Token CSRF inválido o ausente.'
                ]);
                header('Location: ' . BASE_URL . 'producto/index');
                exit;
            }
        }
    }

    // === CSRF específico para AJAX / CKEditor ===

    // Genera un token aparte si quieres (puede usar el mismo de sesión)
    function generarTokenCSRF_AJAX()
    {
        // Usa exactamente el mismo que se genera para los formularios
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Valida token recibido por headers (AJAX)
    function validarTokenCSRF_AJAX($tokenRecibido)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $tokenRecibido);
    }

    // Protege solicitudes AJAX / CKEditor
    function protegerContraCSRF_AJAX()
    {
        $token = null;

        // CKEditor envía el token en header X-CSRF-TOKEN
        if (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
        }

        if (!$token || !validarTokenCSRF_AJAX($token)) {
            http_response_code(403); // Forbidden
            echo json_encode(['error' => ['message' => 'Token CSRF inválido o ausente.']]);
            exit;
        }
    }
?>
