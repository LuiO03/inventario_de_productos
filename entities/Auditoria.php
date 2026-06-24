<?php
class Auditoria
{
    private int $id;
    private ?int $usuarioId;
    private int $entidadId;
    private ?int $registroId;
    private string $accion;              // ENUM: crear, editar, eliminar, cambiar_estado, exportar
    private ?string $descripcion;
    private ?string $ip;
    private ?string $userAgent;
    private ?string $createdAt;

    // Extras para joins (igual que nombreCreador en Marca)
    public ?string $nombreUsuario = null;
    public ?string $nombreEntidad = null;
    public ?string $nombreRol = null;

    public function __construct(
        int $id = 0,
        ?int $usuarioId = null,
        int $entidadId = 0,
        ?int $registroId = null,
        string $accion = '',
        ?string $descripcion = null,
        ?string $ip = null,
        ?string $userAgent = null,
        ?string $createdAt = null,
    ) {
        $this->id = $id;
        $this->usuarioId = $usuarioId;
        $this->entidadId = $entidadId;
        $this->registroId = $registroId;
        $this->accion = $accion;
        $this->descripcion = $descripcion;
        $this->ip = $ip;
        $this->userAgent = $userAgent;
        $this->createdAt = $createdAt;
    }

    public static function fromArray(array $row): Auditoria
    {
        $auditoria = new Auditoria(
            (int)($row['id'] ?? 0),
            isset($row['usuario_id']) ? (int)$row['usuario_id'] : null,
            (int)($row['entidad_id'] ?? 0),
            isset($row['registro_id']) ? (int)$row['registro_id'] : null,
            $row['accion'] ?? '',
            $row['descripcion'] ?? null,
            $row['ip'] ?? null,
            $row['user_agent'] ?? null,
            $row['created_at'] ?? null
        );

        // usar alias correctos
        $auditoria->nombreUsuario = $row['nombre_usuario'] ?? null;
        $auditoria->nombreEntidad = $row['nombre_entidad'] ?? null;
        $auditoria->nombreRol = $row['nombre_rol'] ?? null;

        return $auditoria;
    }

    // Getters
    public function getId(): int { return $this->id; }
    public function getUsuarioId(): ?int { return $this->usuarioId; }
    public function getEntidadId(): int { return $this->entidadId; }
    public function getRegistroId(): ?int { return $this->registroId; }
    public function getAccion(): string { return $this->accion; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function getIp(): ?string { return $this->ip; }
    public function getUserAgent(): ?string { return $this->userAgent; }
    public function getCreatedAt(): ?string { return $this->createdAt; }

    public function getUsuarioNombre(): ?string {
        return $this->nombreUsuario;
    }

    public function getEntidadNombre(): ?string {
        return $this->nombreEntidad;
    }
    public function getNombreRol(): ?string {
        return $this->nombreRol;
    }
    // Setters
    public function setUsuarioId(?int $usuarioId): void { $this->usuarioId = $usuarioId; }
    public function setEntidadId(int $entidadId): void { $this->entidadId = $entidadId; }
    public function setRegistroId(?int $registroId): void { $this->registroId = $registroId; }
    public function setAccion(string $accion): void { $this->accion = $accion; }
    public function setDescripcion(?string $descripcion): void { $this->descripcion = $descripcion; }
    public function setIp(?string $ip): void { $this->ip = $ip; }
    public function setUserAgent(?string $userAgent): void { $this->userAgent = $userAgent; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }
}
