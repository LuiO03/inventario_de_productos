<?php
require_once 'models/AuditoriaModel.php';
require_once 'entities/Auditoria.php';

class AuditoriaHelper
{
    public static function registrarAuditoria(
        int $usuarioId,
        int $entidadId,
        ?int $registroId,
        string $accion,
        ?string $nombre = null,
        array $extras = []
    ): void {
        // Generar la descripción automáticamente
        $descripcion = self::generarDescripcion($entidadId, $accion, $registroId, $nombre, $extras);

        $auditoria = new Auditoria(
            0, // id auto increment
            $usuarioId,
            $entidadId,
            $registroId,
            $accion,
            $descripcion,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null,
            null // created_at
        );

        $auditoriaModel = new AuditoriaModel();
        $auditoriaModel->create($auditoria);
    }

    private static function generarDescripcion(
        int $entidadId,
        string $accion,
        ?int $registroId,
        ?string $nombre,
        array $extras
    ): string {
        $entidad = EntidadHelper::getNombrePorId($entidadId) ?? 'Entidad';
        $entidad = strtolower($entidad);

        // Configuración de entidades: singular, plural y género
        $entidades = [
            'rol'       => ['singular' => 'rol',       'plural' => 'roles',       'genero' => 'm'],
            'marca'     => ['singular' => 'marca',     'plural' => 'marcas',      'genero' => 'f'],
            'usuario'   => ['singular' => 'usuario',   'plural' => 'usuarios',    'genero' => 'm'],
            'categoria' => ['singular' => 'categoría', 'plural' => 'categorías',  'genero' => 'f'],
            'producto'  => ['singular' => 'producto',  'plural' => 'productos',   'genero' => 'm'],
            'auditoria' => ['singular' => 'auditoría', 'plural' => 'auditorías',  'genero' => 'f'],
            'venta'     => ['singular' => 'venta',     'plural' => 'ventas',      'genero' => 'f'],
            'post'      => ['singular' => 'post',      'plural' => 'posts',       'genero' => 'm']
        ];

        $info     = $entidades[$entidad] ?? ['singular' => $entidad, 'plural' => $entidad . 's', 'genero' => 'm'];
        $singular = $info['singular'];
        $plural   = $info['plural'];
        $genero   = $info['genero'];

        // Artículos
        $articuloSingular = ($genero === 'f') ? 'la' : 'el';
        $articuloPlural   = ($genero === 'f') ? 'todas las' : 'todos los';
        $articuloConDe    = ($genero === 'f') ? 'de la' : 'del';

        $accion = strtolower($accion);
        $detalle = '';

        switch ($accion) {
            case 'exportar':
                $formato = strtoupper($extras['formato'] ?? 'archivo');
                $total   = $extras['total'] ?? 0;
                $modo    = $extras['modo'] ?? 'todos';

                if ($modo === 'todos') {
                    $detalle = "<strong>Exportó</strong> {$articuloPlural} {$plural} a {$formato} ({$total} registros)";
                } else {
                    $detalle = "<strong>Exportó</strong> <strong>{$total}</strong> {$plural} seleccionados";
                }
                return $detalle;

            case 'crear':
                $detalle = "<strong>Creó</strong> {$articuloSingular} {$singular}";
                break;
            case 'editar':
                $detalle = "<strong>Actualizó</strong> {$articuloSingular} {$singular}";
                break;
            case 'eliminar':
                $total = $extras['total'] ?? null;
                if ($total && $total > 1) {
                    $detalle = "Eliminó <strong>{$total} {$plural}</strong> seleccionados";
                    return $detalle;
                } else {
                    $detalle = "Eliminó {$articuloSingular} {$singular}";
                }
                break;
            case 'cambiar_estado':
                // Si viene con los extras 'estado_anterior' y 'estado_nuevo', es un flujo editorial (post, etc.)
                $estadoAnterior = strtolower($extras['estado_anterior'] ?? '');
                $estadoNuevo    = strtolower($extras['estado_nuevo'] ?? '');

                // Flujo editorial (post)
                if ($singular === 'post') {
                    if ($estadoNuevo === 'publicado') {
                        return "<strong>Aprobó</strong> el {$singular} <strong>#{$registroId} – " . htmlspecialchars($nombre) . "</strong>";
                    }
                    if ($estadoNuevo === 'rechazado') {
                        return "<strong>Rechazó</strong> el {$singular} <strong>#{$registroId} – " . htmlspecialchars($nombre) . "</strong>";
                    }
                }

                // Caso genérico (activo/inactivo u otros)
                $nuevoEstado = $extras['estado'] ?? '';
                $estadoTexto = '';
                if ($nuevoEstado === '1') $estadoTexto = 'Activo';
                elseif ($nuevoEstado === '0') $estadoTexto = 'Inactivo';
                else $estadoTexto = ucfirst($nuevoEstado);

                $detalle = "<strong>Cambió</strong> el estado {$articuloConDe} {$singular}";
                if ($registroId) {
                    $detalle .= " <strong>#{$registroId}";
                    if ($nombre) {
                        $detalle .= " – " . htmlspecialchars($nombre);
                    }
                    $detalle .= "</strong>";
                }
                if ($estadoTexto) {
                    $detalle .= " a <strong>{$estadoTexto}</strong>";
                }
                return $detalle;

            default:
                $detalle = ucfirst($accion) . " {$articuloSingular} {$singular}";
        }

        // Añadir id/nombre cuando corresponda
        if ($registroId) {
            $detalle .= " <strong>#{$registroId}";
            if ($nombre) {
                $detalle .= " – " . htmlspecialchars($nombre);
            }
            $detalle .= "</strong>";
        } elseif ($nombre) {
            $detalle .= " – <strong>" . htmlspecialchars($nombre) . "</strong>";
        }

        return $detalle;
    }
}
