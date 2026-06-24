<?php

class Session
{
    public static function init(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 🔹 Verificar expiración
        if (isset($_SESSION['last_activity'])) {
            if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
                // Sesión expirada
                Session::destroy();
                FlashHelper::set('mensaje', [
                    'type' => 'warning',
                    'header' => 'Sesión expirada',
                    'message' => 'Tu sesión ha caducado por inactividad. Vuelve a iniciar sesión.'
                ]);
                header('Location: ' . BASE_URL . 'auth/login');
                exit;
            }
        }

        // 🔹 Actualizar actividad
        $_SESSION['last_activity'] = time();
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function delete(string $key): void
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function destroy(): void
    {
        session_unset();
        session_destroy();
    }
}

?>