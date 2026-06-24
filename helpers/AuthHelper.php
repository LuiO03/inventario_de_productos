<?php

class AuthHelper
{
    public static function user($key = null)
    {
        $usuario = [
            'id'        => Session::get('usuario_id'),
            'nombre'    => Session::get('nombre_usuario'),
            'apellido'  => Session::get('apellido_usuario'),
            'rol'       => Session::get('rol_nombre'),
            'rol_desc' => Session::get('rol_descripcion'),
            'avatar'    => Session::get('usuario_avatar'),
            'iniciales' => Session::get('iniciales_avatar'),
            'color_bg'  => Session::get('color_avatar_bg'),
            'color_txt' => Session::get('color_avatar_text'),
        ];

        return $key ? ($usuario[$key] ?? null) : $usuario;
    }

    public static function check(): bool
    {
        return Session::get('usuario_id') !== null;
    }

    public static function logout(): void
    {
        Session::destroy();
    }
}
