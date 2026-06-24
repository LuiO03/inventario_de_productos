<?php
class Acceso
{
    private int $id;
    private ?int $usuarioId;
    private ?string $correo;
    private string $accion;              // ENUM: login, logout
    private bool $exito;                 // true = éxito, false = fallo
    private ?string $ip;
    private ?string $userAgent;
    private ?string $createdAt;
    private ?int $intentosFallidos = null;

    // Extras para joins
    public ?string $nombreUsuario = null;

    public function __construct(
        int $id = 0,
        ?int $usuarioId = null,
        ?string $correo = null,
        string $accion = '',
        bool $exito = true,
        ?string $ip = null,
        ?string $userAgent = null,
        ?string $createdAt = null,
        ?int $intentosFallidos = null,
    ) {
        $this->id = $id;
        $this->usuarioId = $usuarioId;
        $this->correo = $correo;
        $this->accion = $accion;
        $this->exito = $exito;
        $this->ip = $ip;
        $this->userAgent = $userAgent;
        $this->createdAt = $createdAt;
        $this->intentosFallidos = $intentosFallidos;
    }

    public static function fromArray(array $row): Acceso
    {
        $acceso = new Acceso(
            (int)($row['id'] ?? 0),
            isset($row['usuario_id']) ? (int)$row['usuario_id'] : null,
            $row['correo'] ?? null,
            $row['accion'] ?? '',
            isset($row['exito']) ? (bool)$row['exito'] : true,
            $row['ip'] ?? null,
            $row['user_agent'] ?? null,
            $row['created_at'] ?? null,
            isset($row['intentos_fallidos']) ? (int)$row['intentos_fallidos'] : null
        );

        $acceso->nombreUsuario = $row['nombre_usuario'] ?? null;

        return $acceso;
    }

    // Getters
    public function getId(): int { return $this->id; }
    public function getUsuarioId(): ?int { return $this->usuarioId; }
    public function getCorreo(): ?string { return $this->correo; }
    public function getAccion(): string { return $this->accion; }
    public function getExito(): bool { return $this->exito; }
    public function getIp(): ?string { return $this->ip; }
    public function getUserAgent(): ?string { return $this->userAgent; }
    public function getCreatedAt(): ?string { return $this->createdAt; }

    public function getUsuarioNombre(): ?string {return $this->nombreUsuario;}
    public function getIntentosFallidos(): ?int { return $this->intentosFallidos; }
    

    // Setters
    public function setUsuarioId(?int $usuarioId): void { $this->usuarioId = $usuarioId; }
    public function setCorreo(?string $correo): void { $this->correo = $correo; }
    public function setAccion(string $accion): void { $this->accion = $accion; }
    public function setExito(bool $exito): void { $this->exito = $exito; }
    public function setIp(?string $ip): void { $this->ip = $ip; }
    public function setUserAgent(?string $userAgent): void { $this->userAgent = $userAgent; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }
    public function setIntentosFallidos(?int $intentos): void { $this->intentosFallidos = $intentos; }

}
