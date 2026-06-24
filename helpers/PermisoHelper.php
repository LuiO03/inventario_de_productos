<?php
require_once 'models/PermisoModel.php';

class PermisoHelper
{
    public static function cargarPermisos(): void
    {
        $rolId = Session::get('rol_id');
        if (!$rolId) return;

        // Usamos el modelo en lugar de la query manual
        $permisoModel = new PermisoModel();
        $permisosRol = $permisoModel->getByRol($rolId);

        $permisos = [];
        foreach ($permisosRol as $permiso) {
            // Aquí usamos los getters del objeto Permiso
            $permisos[$permiso->getEntidadNombre()][] = $permiso->getAccion();
        }

        Session::set('permisos', $permisos);
    }

    public static function tienePermiso(string $entidad, string $accion): bool
    {
        $permisos = Session::get('permisos', []);
        return in_array($accion, $permisos[$entidad] ?? []);
    }
}
