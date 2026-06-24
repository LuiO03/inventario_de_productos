<?php
    // Retorna la URL base del proyecto
    function base_url() {
        return BASE_URL;
    }

    // Ruta hacia la carpeta pública
    function media() {
        return BASE_URL . "public";
    }

    // Carga el header del panel administrador
    function headerAdmin() {
        require_once "views/admin/templates/layouts/header.php";
    }

    // Carga el footer del panel administrador
    function footerAdmin() {
        require_once "views/admin/templates/layouts/footer.php";
    }

    function modalFlash($mensaje) {
        if (!empty($mensaje)) {
            include "views/admin/templates/components/modal-mensaje.php";
        }
    }

    function modalConfirmacion() {
        require_once "views/admin/templates/components/modal-confirmacion.php";
    }
    
    function menuFlotante() {
        require_once "views/admin/templates/components/menuflotante.php";
    }

    function alertValidate() {
        require_once "views/admin/templates/components/alert-validate.php";
    }

    function getEntidadDinamica(): array {
        $controlador = strtolower(Router::$controller ?? 'main');
        $metodo = Router::$method ?? 'index';

        $titulo = ucfirst($controlador);
        $icono = match($controlador) {
            'producto' => 'ri-t-shirt-fill',
            'cliente'  => 'ri-user-5-fill',
            'categoria'  => 'ri-price-tag-3-fill',
            'post' => 'ri-article-fill',
            'marca' => 'ri-award-fill',
            'usuario'  => 'ri-admin-fill',
            'rol' => 'ri-shield-user-fill',
            'servicio' => 'ri-store-fill',
            'auditoria' => 'ri-file-list-3-fill',
            'acceso' => 'ri-login-circle-fill',
            'serie' => 'ri-number-1',
            default    => 'ri-folder-fill'
        };

        return [
            'controlador' => $controlador,
            'metodo'      => $metodo,
            'titulo'      => $titulo,
            'icono'       => $icono
        ];
    }
    
    function partialBreadcrumb() {
        require_once "views/admin/templates/components/breadcrumb.php";
    }

    $GLOBALS['pageTitle'] = APP_NAME;
    function pageTitle($default = null) {
        return $GLOBALS['pageTitle'] ?? ($default ?? APP_NAME);
    }
    
    function getModal(string $nameModal): void{
        $view_modal = "views/admin/templates/modals/{$nameModal}.php";

        if (file_exists($view_modal)) {
            require_once $view_modal;
        } else {
            error_log("Modal no encontrado: {$view_modal}");
            echo "<!-- Modal '{$nameModal}' no encontrado -->";
        }
    }

    if (!function_exists('can')) {
        /**
         * Verifica si el usuario tiene permiso para realizar una acción
         * sobre una entidad (acceso rápido en las vistas).
         *
         * @param string $entidad Ej: "categorias"
         * @param string $accion  Ej: "editar", "eliminar"
         * @return bool
         */
        function can(string $entidad, string $accion): bool
        {
            return PermisoHelper::tienePermiso($entidad, $accion);
        }
    }

    function htmlEscape($valor): string {
        return TextoHelper::escape($valor);
    }

    function generarSlug(string $cadena): string {
        $cadena = strtolower(trim($cadena));
        $cadena = preg_replace('/[^a-z0-9\s-]/', '', $cadena); // quita símbolos
        $cadena = preg_replace('/[\s-]+/', '-', $cadena);       // reemplaza espacios por guión
        return rtrim($cadena, '-');
    }

    function verificarImagen(string $carpeta, ?string $nombreArchivo): ?string {
        if (!empty($nombreArchivo)) {
            $rutaRelativa = "public/{$carpeta}/{$nombreArchivo}";
            if (file_exists($rutaRelativa)) {
                return BASE_URL . "/{$rutaRelativa}";
            }
        }
        return null;
    }
?>