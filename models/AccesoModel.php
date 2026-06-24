<?php

require_once 'core/model.php';
require_once 'entities/Acceso.php';

class AccesoModel extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Registrar un acceso (login/logout)
     */
    public function create(Acceso $acceso): int|false
    {
        try {
            $sql = "INSERT INTO accesos (usuario_id, correo, accion, exito, ip, user_agent, intentos_fallidos)
                    VALUES (:usuario_id, :correo, :accion, :exito, :ip, :user_agent, :intentos_fallidos)";
            $query = $this->PDO->prepare($sql);

            $query->bindValue(':usuario_id', $acceso->getUsuarioId(), PDO::PARAM_INT);
            $query->bindValue(':correo', $acceso->getCorreo(), PDO::PARAM_STR);
            $query->bindValue(':accion', $acceso->getAccion(), PDO::PARAM_STR);
            $query->bindValue(':exito', $acceso->getExito(), PDO::PARAM_BOOL);
            $query->bindValue(':ip', $acceso->getIp(), PDO::PARAM_STR);
            $query->bindValue(':user_agent', $acceso->getUserAgent(), PDO::PARAM_STR);
            $query->bindValue(':intentos_fallidos', $acceso->getIntentosFallidos(), PDO::PARAM_INT);

            $query->execute();
            return (int)$this->PDO->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error al registrar acceso: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener todos los accesos
     */
    public function getAll(): array
    {
        try {
            $sql = "SELECT 
                        a.*, 
                        CONCAT(u.nombre, ' ', u.apellido) AS nombre_usuario
                    FROM accesos a
                    LEFT JOIN usuarios u ON a.usuario_id = u.id
                    ORDER BY a.created_at DESC";
            $query = $this->PDO->query($sql);
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            $accesos = [];
            foreach ($result as $row) {
                $acceso = Acceso::fromArray($row);
                $acceso->nombreUsuario = $row['nombre_usuario'] ?? null;
                $accesos[] = $acceso;
            }
            return $accesos;
        } catch (PDOException $e) {
            error_log("Error al obtener accesos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener acceso por ID
     */
    public function getById(int $id): ?Acceso
    {
        try {
            $sql = "SELECT 
                        a.*, 
                        CONCAT(u.nombre, ' ', u.apellido) AS nombre_usuario
                    FROM accesos a
                    LEFT JOIN usuarios u ON a.usuario_id = u.id
                    WHERE a.id = :id";

            $query = $this->PDO->prepare($sql);
            $query->bindValue(':id', $id, PDO::PARAM_INT);
            $query->execute();
            $row = $query->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $acceso = Acceso::fromArray($row);
                $acceso->nombreUsuario = $row['nombre_usuario'] ?? null;
                return $acceso;
            }

            return null;
        } catch (PDOException $e) {
            error_log("Error al obtener acceso por ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Buscar accesos por usuario
     */
    public function findByUsuario(int $usuarioId): array
    {
        try {
            $sql = "SELECT * FROM accesos WHERE usuario_id = :usuario_id ORDER BY created_at DESC";
            $query = $this->PDO->prepare($sql);
            $query->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
            $query->execute();
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            $accesos = [];
            foreach ($result as $row) {
                $accesos[] = Acceso::fromArray($row);
            }
            return $accesos;
        } catch (PDOException $e) {
            error_log("Error al buscar accesos por usuario: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Buscar accesos por estado (éxito o fallo)
     */
    public function findByExito(bool $exito): array
    {
        try {
            $sql = "SELECT * FROM accesos WHERE exito = :exito ORDER BY created_at DESC";
            $query = $this->PDO->prepare($sql);
            $query->bindValue(':exito', $exito, PDO::PARAM_BOOL);
            $query->execute();
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            $accesos = [];
            foreach ($result as $row) {
                $accesos[] = Acceso::fromArray($row);
            }
            return $accesos;
        } catch (PDOException $e) {
            error_log("Error al buscar accesos por estado: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Contar registros de accesos
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) as total FROM accesos";
        $query = $this->PDO->query($sql);
        return (int)$query->fetch()['total'];
    }
}
