<?php

require_once 'core/model.php';
require_once 'entities/Auditoria.php';

class AuditoriaModel extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Registrar una acción en la auditoría
     */
    public function create(Auditoria $auditoria): int|false
    {
        try {
            $sql = "INSERT INTO auditoria (usuario_id, entidad_id, registro_id, accion, descripcion, ip, user_agent)
                    VALUES (:usuario_id, :entidad_id, :registro_id, :accion, :descripcion, :ip, :user_agent)";
            $query = $this->PDO->prepare($sql);

            $query->bindValue(':usuario_id', $auditoria->getUsuarioId(), PDO::PARAM_INT);
            $query->bindValue(':entidad_id', $auditoria->getEntidadId(), PDO::PARAM_INT);
            $query->bindValue(':registro_id', $auditoria->getRegistroId(), PDO::PARAM_INT);
            $query->bindValue(':accion', $auditoria->getAccion(), PDO::PARAM_STR);
            $query->bindValue(':descripcion', $auditoria->getDescripcion(), PDO::PARAM_STR);
            $query->bindValue(':ip', $auditoria->getIp(), PDO::PARAM_STR);
            $query->bindValue(':user_agent', $auditoria->getUserAgent(), PDO::PARAM_STR);

            $query->execute();
            return (int)$this->PDO->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error al registrar auditoría: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener todas las entradas de auditoría
     */
    public function getAll(): array
    {
        try {
            $sql = "SELECT 
                    a.*, 
                    CONCAT(u.nombre, ' ', u.apellido) AS nombre_usuario,
                    r.nombre AS nombre_rol,
                    e.nombre AS nombre_entidad
                FROM auditoria a
                LEFT JOIN usuarios u ON a.usuario_id = u.id
                LEFT JOIN roles r ON u.rol_id = r.id
                INNER JOIN entidades e ON a.entidad_id = e.id
                ORDER BY a.created_at ASC";

            $query = $this->PDO->query($sql);
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            $auditorias = [];
            foreach ($result as $row) {
                $auditoria = Auditoria::fromArray($row);
                $auditoria->nombreUsuario = $row['nombre_usuario'] ?? null;
                $auditoria->nombreEntidad = $row['nombre_entidad'] ?? null;
                $auditoria->nombreRol = $row['nombre_rol'] ?? null; // <-- aquí agregas el rol
                $auditorias[] = $auditoria;
            }
            return $auditorias;
        } catch (PDOException $e) {
            error_log("Error al obtener auditorías: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener auditoría por ID
     */
    public function getById(int $id): ?Auditoria
    {
        try {
            $sql = "SELECT 
                        a.*, 
                        CONCAT(u.nombre, ' ', u.apellido) AS nombre_usuario,
                        e.nombre AS nombre_entidad
                    FROM auditoria a
                    LEFT JOIN usuarios u ON a.usuario_id = u.id
                    INNER JOIN entidades e ON a.entidad_id = e.id
                    WHERE a.id = :id";

            $query = $this->PDO->prepare($sql);
            $query->bindValue(':id', $id, PDO::PARAM_INT);
            $query->execute();
            $row = $query->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $auditoria = Auditoria::fromArray($row);
                $auditoria->nombreUsuario = $row['nombre_usuario'] ?? null;
                $auditoria->nombreEntidad = $row['nombre_entidad'] ?? null;
                return $auditoria;
            }

            return null;
        } catch (PDOException $e) {
            error_log("Error al obtener auditoría por ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Buscar por entidad
     */
    public function findByEntidad(int $entidadId): array
    {
        try {
            $sql = "SELECT * FROM auditoria WHERE entidad_id = :entidad_id ORDER BY created_at DESC";
            $query = $this->PDO->prepare($sql);
            $query->bindParam(':entidad_id', $entidadId, PDO::PARAM_INT);
            $query->execute();
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            $auditorias = [];
            foreach ($result as $row) {
                $auditorias[] = Auditoria::fromArray($row);
            }
            return $auditorias;
        } catch (PDOException $e) {
            error_log("Error al buscar auditorías por entidad: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Contar registros de auditoría
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) as total FROM auditoria";
        $query = $this->PDO->query($sql);
        return (int)$query->fetch()['total'];
    }

    public function getIdPorNombre($nombre) {
        $sql = "SELECT id FROM entidades WHERE nombre = :nombre LIMIT 1";
        $query = $this->PDO->prepare($sql);
        
        $query->execute([':nombre' => $nombre]);
        return $query->fetchColumn() ?: null;
    }
}
