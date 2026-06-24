<?php 
class Post
{
    private int $id;
    private string $titulo;
    private string $contenido;
    private ?string $imagen = null;
    private string $estado;
    private ?string $slug = null;
    private int $visitas;
    private ?int $creadoPor;
    private ?int $modificadoPor;
    private ?int $revisadoPor;
    private ?string $revisadoEn; // nueva propiedad
    private ?string $createdAt;
    private ?string $updatedAt;
    private ?string $deletedAt;

    // Propiedades adicionales (no están en la tabla, pero son útiles)
    public ?string $nombreCreador = null;
    public ?string $nombreModificador = null;
    public ?string $nombreRevisor = null;
    private array $imagenes = []; // relación con post_imagenes

    public function getImagenes(): array {
        return $this->imagenes;
    }

    public function setImagenes(array $imagenes): void {
        $this->imagenes = $imagenes;
    }

    public function addImagen(array $imagen): void {
        $this->imagenes[] = $imagen;
    }

    public function __construct(
        int $id = 0,
        string $titulo = '',
        string $contenido = '',
        ?string $imagen = null,
        string $estado = 'pendiente',
        ?string $slug = null,
        int $visitas = 0,
        ?int $creadoPor = null,
        ?int $modificadoPor = null,
        ?int $revisadoPor = null,
        ?string $revisadoEn = null,
        ?string $createdAt = null,
        ?string $updatedAt = null,
        ?string $deletedAt = null,
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->contenido = $contenido;
        $this->imagen = $imagen;
        $this->estado = $estado;
        $this->slug = $slug;
        $this->visitas = $visitas;
        $this->creadoPor = $creadoPor;
        $this->modificadoPor = $modificadoPor;
        $this->revisadoPor = $revisadoPor;
        $this->revisadoEn = $revisadoEn;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
        $this->deletedAt = $deletedAt;
    }

    public static function fromArray(array $row): Post
    {
        return new Post(
            (int)$row['id'],
            $row['titulo'],
            $row['contenido'],
            $row['imagen'] ?? null,
            $row['estado'] ?? 'pendiente',
            $row['slug'] ?? null,
            isset($row['visitas']) ? (int)$row['visitas'] : 0,
            isset($row['creado_por']) ? (int)$row['creado_por'] : null,
            isset($row['modificado_por']) ? (int)$row['modificado_por'] : null,
            isset($row['revisado_por']) ? (int)$row['revisado_por'] : null,
            $row['revisado_en'] ?? null,
            $row['created_at'] ?? null,
            $row['updated_at'] ?? null,
            $row['deleted_at'] ?? null
        );
    }

    // Getters
    public function getId(): int { return $this->id; }
    public function getTitulo(): string { return $this->titulo; }
    public function getContenido(): string { return $this->contenido; }
    public function getImagen(): ?string { return $this->imagen; }
    public function getEstado(): string { return $this->estado; }
    public function getSlug(): ?string { return $this->slug; }
    public function getVisitas(): int { return $this->visitas; }
    public function getCreadoPor(): ?int { return $this->creadoPor; }
    public function getModificadoPor(): ?int { return $this->modificadoPor; }
    public function getRevisadoPor(): ?int { return $this->revisadoPor; }
    public function getRevisadoEn(): ?string { return $this->revisadoEn; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }
    public function getDeletedAt(): ?string { return $this->deletedAt; }
    
    // Getters extra
    public function getNombreCreador(): ?string { return $this->nombreCreador; }
    public function getNombreModificador(): ?string { return $this->nombreModificador; }
    public function getNombreRevisor(): ?string { return $this->nombreRevisor; }
    

    // Setters
    public function setTitulo(string $titulo): void { $this->titulo = $titulo; }
    public function setContenido(string $contenido): void { $this->contenido = $contenido; }
    public function setImagen(?string $imagen): void { $this->imagen = $imagen; }
    public function setEstado(string $estado): void { $this->estado = $estado; }
    public function setSlug(?string $slug): void { $this->slug = $slug; }
    public function setVisitas(int $visitas): void { $this->visitas = $visitas; }
    public function setCreadoPor(?int $creadoPor): void { $this->creadoPor = $creadoPor; }
    public function setModificadoPor(?int $modificadoPor): void { $this->modificadoPor = $modificadoPor; }
    public function setRevisadoPor(?int $revisadoPor): void { $this->revisadoPor = $revisadoPor; }
    public function setRevisadoEn(?string $revisadoEn): void { $this->revisadoEn = $revisadoEn; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }
    public function setUpdatedAt(?string $updatedAt): void { $this->updatedAt = $updatedAt; }
    public function setDeletedAt(?string $deletedAt): void { $this->deletedAt = $deletedAt; }

    // Setters extra
    public function setNombreCreador(?string $nombre): void { $this->nombreCreador = $nombre; }
    public function setNombreModificador(?string $nombre): void { $this->nombreModificador = $nombre; }
    public function setNombreRevisor(?string $nombre): void { $this->nombreRevisor = $nombre; }
}
