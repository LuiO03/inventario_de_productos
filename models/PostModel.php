<?php

require_once 'core/model.php';
require_once 'entities/Post.php';

class PostModel extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /** ========================
     *  CRUD BÁSICO
     *  ======================== */
    public function create(Post $post): int|false
    {
        try {
            $sql = "INSERT INTO posts 
                        (titulo, contenido, imagen, estado, slug, visitas, creado_por) 
                    VALUES 
                        (:titulo, :contenido, :imagen, :estado, :slug, :visitas, :creado_por)";
            $query = $this->PDO->prepare($sql);

            $query->bindValue(':titulo', $post->getTitulo(), PDO::PARAM_STR);
            $query->bindValue(':contenido', $post->getContenido(), PDO::PARAM_STR);
            $query->bindValue(':imagen', $post->getImagen(), PDO::PARAM_STR);
            $query->bindValue(':estado', $post->getEstado(), PDO::PARAM_STR);
            $query->bindValue(':slug', $post->getSlug(), PDO::PARAM_STR);
            $query->bindValue(':visitas', $post->getVisitas(), PDO::PARAM_INT);
            $query->bindValue(':creado_por', $post->getCreadoPor(), PDO::PARAM_INT);

            $query->execute();
            return $this->PDO->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error al crear el post: " . $e->getMessage());
            return false;
        }
    }

    public function update(Post $post): bool
    {
        try {
            $sql = "UPDATE posts 
                    SET titulo = :titulo, contenido = :contenido, imagen = :imagen,
                        estado = :estado, slug = :slug, modificado_por = :modificado_por,
                        updated_at = NOW()
                    WHERE id = :id";
            $query = $this->PDO->prepare($sql);

            $query->bindValue(':titulo', $post->getTitulo(), PDO::PARAM_STR);
            $query->bindValue(':contenido', $post->getContenido(), PDO::PARAM_STR);
            $query->bindValue(':imagen', $post->getImagen(), PDO::PARAM_STR);
            $query->bindValue(':estado', $post->getEstado(), PDO::PARAM_STR);
            $query->bindValue(':slug', $post->getSlug(), PDO::PARAM_STR);
            $query->bindValue(':modificado_por', $post->getModificadoPor(), PDO::PARAM_INT);
            $query->bindValue(':id', $post->getId(), PDO::PARAM_INT);

            return $query->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar el post: " . $e->getMessage());
            return false;
        }
    }

    public function delete(int $id): bool
    {
        try {
            $sql = "DELETE FROM posts WHERE id = :id";
            $query = $this->PDO->prepare($sql);
            $query->bindValue(':id', $id, PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar el post: " . $e->getMessage());
            return false;
        }
    }

    /** ========================
     *  CONSULTAS
     *  ======================== */
    public function getAll(): array
    {
        try {
            $sql = "SELECT 
                        p.*, 
                        CONCAT(u1.nombre, ' ', u1.apellido) AS nombre_creador,
                        CONCAT(u2.nombre, ' ', u2.apellido) AS nombre_modificador,
                        CONCAT(u3.nombre, ' ', u3.apellido) AS nombre_revisor
                    FROM posts p
                    LEFT JOIN usuarios u1 ON p.creado_por = u1.id
                    LEFT JOIN usuarios u2 ON p.modificado_por = u2.id
                    LEFT JOIN usuarios u3 ON p.revisado_por = u3.id
                    ORDER BY p.created_at DESC";
            $query = $this->PDO->prepare($sql);
            $query->execute();

            $result = $query->fetchAll(PDO::FETCH_ASSOC);
            $posts = [];

            foreach ($result as $row) {
                $post = Post::fromArray($row);
                $post->setNombreCreador($row['nombre_creador'] ?? null);
                $post->setNombreModificador($row['nombre_modificador'] ?? null);
                $post->setNombreRevisor($row['nombre_revisor'] ?? null);

                // cargar imágenes
                $post->setImagenes($this->getImagenesByPostId($post->getId()));

                $posts[] = $post;
            }

            return $posts;
        } catch (PDOException $e) {
            error_log("Error al obtener posts: " . $e->getMessage());
            return [];
        }
    }

    public function getImagenesByPostId(int $postId): array
    {
        try {
            $sql = "SELECT id, ruta, descripcion, orden, created_at 
                    FROM post_imagenes 
                    WHERE post_id = :post_id
                    ORDER BY orden ASC, id ASC";
            $stmt = $this->PDO->prepare($sql);
            $stmt->bindValue(':post_id', $postId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener imágenes de post: " . $e->getMessage());
            return [];
        }
    }

    public function getById(int $id): ?Post
    {
        try {
            $sql = "SELECT 
                        p.*, 
                        CONCAT(u1.nombre, ' ', u1.apellido) AS nombre_creador,
                        CONCAT(u2.nombre, ' ', u2.apellido) AS nombre_modificador,
                        CONCAT(u3.nombre, ' ', u3.apellido) AS nombre_revisor
                    FROM posts p
                    LEFT JOIN usuarios u1 ON p.creado_por = u1.id
                    LEFT JOIN usuarios u2 ON p.modificado_por = u2.id
                    LEFT JOIN usuarios u3 ON p.revisado_por = u3.id
                    WHERE p.id = :id";

            $query = $this->PDO->prepare($sql);
            $query->bindParam(':id', $id, PDO::PARAM_INT);
            $query->execute();
            $row = $query->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $post = Post::fromArray($row);
                $post->setNombreCreador($row['nombre_creador'] ?? null);
                $post->setNombreModificador($row['nombre_modificador'] ?? null);
                $post->setNombreRevisor($row['nombre_revisor'] ?? null);

                // cargar imágenes
                $post->setImagenes($this->getImagenesByPostId($post->getId()));

                return $post;
            }

            return null;
        } catch (PDOException $e) {
            error_log("Error al obtener post por ID: " . $e->getMessage());
            return null;
        }
    }

    public function getByUser(int $userId): array
    {
        try {
            $sql = "SELECT 
                        p.*, 
                        CONCAT(u1.nombre, ' ', u1.apellido) AS nombre_creador,
                        CONCAT(u2.nombre, ' ', u2.apellido) AS nombre_modificador,
                        CONCAT(u3.nombre, ' ', u3.apellido) AS nombre_revisor
                    FROM posts p
                    LEFT JOIN usuarios u1 ON p.creado_por = u1.id
                    LEFT JOIN usuarios u2 ON p.modificado_por = u2.id
                    LEFT JOIN usuarios u3 ON p.revisado_por = u3.id
                    WHERE p.creado_por = :userId
                    ORDER BY p.created_at DESC";

            $query = $this->PDO->prepare($sql);
            $query->bindValue(':userId', $userId, PDO::PARAM_INT);
            $query->execute();

            $result = $query->fetchAll(PDO::FETCH_ASSOC);
            $posts = [];

            foreach ($result as $row) {
                $post = Post::fromArray($row);
                $post->setNombreCreador($row['nombre_creador'] ?? null);
                $post->setNombreModificador($row['nombre_modificador'] ?? null);
                $post->setNombreRevisor($row['nombre_revisor'] ?? null);

                // cargar imágenes
                $post->setImagenes($this->getImagenesByPostId($post->getId()));

                $posts[] = $post;
            }

            return $posts;
        } catch (PDOException $e) {
            error_log("Error al obtener posts por usuario: " . $e->getMessage());
            return [];
        }
    }

    /** ========================
     *  FUNCIONES ESPECÍFICAS
     *  ======================== */

    // Buscar por slug
    public function findBySlug(string $slug): ?Post
    {
        try {
            $sql = "SELECT * FROM posts WHERE slug = :slug LIMIT 1";
            $query = $this->PDO->prepare($sql);
            $query->bindParam(':slug', $slug, PDO::PARAM_STR);
            $query->execute();
            $row = $query->fetch(PDO::FETCH_ASSOC);
            return $row ? Post::fromArray($row) : null;
        } catch (PDOException $e) {
            error_log("Error al buscar post por slug: " . $e->getMessage());
            return null;
        }
    }

    // Aumentar visitas
    public function incrementarVisitas(int $id): bool
    {
        try {
            $sql = "UPDATE posts SET visitas = visitas + 1 WHERE id = :id";
            $query = $this->PDO->prepare($sql);
            return $query->execute(['id' => $id]);
        } catch (PDOException $e) {
            error_log("Error al incrementar visitas: " . $e->getMessage());
            return false;
        }
    }

    // Revisar post (aprobar o rechazar)
    public function revisarPost(int $id, int $revisadoPor, string $estado): bool
    {
        try {
            $sql = "UPDATE posts 
                    SET estado = :estado, revisado_por = :revisado_por, revisado_en = NOW(), updated_at = NOW()
                    WHERE id = :id";
            $stmt = $this->PDO->prepare($sql);
            return $stmt->execute([
                'estado' => $estado,
                'revisado_por' => $revisadoPor,
                'id' => $id
            ]);
        } catch (PDOException $e) {
            error_log("Error al revisar post: " . $e->getMessage());
            return false;
        }
    }

    // Cambiar estado
    public function actualizarEstado(int $id, string $estado, int $modificadoPor): bool
    {
        $sql = "UPDATE posts 
                SET estado = :estado, modificado_por = :modificado_por, updated_at = NOW()
                WHERE id = :id";
        $stmt = $this->PDO->prepare($sql);
        return $stmt->execute([
            'estado' => $estado,
            'modificado_por' => $modificadoPor,
            'id' => $id
        ]);
    }

    // Contar total
    public function count(): int
    {
        $sql = "SELECT COUNT(*) as total FROM posts";
        $query = $this->PDO->query($sql);
        return (int)$query->fetch()['total'];
    }

    // Posts más visitados
    public function getMasVisitados(int $limit = 5): array
    {
        $sql = "SELECT * FROM posts WHERE estado = 'publicado' ORDER BY visitas DESC LIMIT :limit";
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($row) => Post::fromArray($row), $rows);
    }

    // Posts recientes
    public function getRecientes(int $limit = 5): array
    {
        $sql = "SELECT * FROM posts WHERE estado = 'publicado' ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($row) => Post::fromArray($row), $rows);
    }

    public function agregarImagen(int $postId, string $ruta, int $orden): bool
    {
        try {
            $sql = "INSERT INTO post_imagenes (post_id, ruta, orden, created_at) 
                    VALUES (:post_id, :ruta, :orden, NOW())";
            $stmt = $this->PDO->prepare($sql);
            return $stmt->execute([
                ':post_id' => $postId,
                ':ruta' => $ruta,
                ':orden' => $orden
            ]);
        } catch (PDOException $e) {
            error_log("Error al agregar imagen de post: " . $e->getMessage());
            return false;
        }
    }

    public function getImagenById(int $id): ?array
    {
        $sql = "SELECT * FROM post_imagenes WHERE id = :id LIMIT 1";
        $stmt = $this->PDO->prepare($sql);
        $stmt->execute([':id' => $id]);
        $imagen = $stmt->fetch(PDO::FETCH_ASSOC);

        return $imagen ?: null;
    }

    public function deleteImagen(int $id): bool
    {
        $sql = "DELETE FROM post_imagenes WHERE id = :id";
        $stmt = $this->PDO->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function deleteMultiple(array $ids): int
    {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "DELETE FROM posts WHERE id IN ($placeholders)";
        $query = $this->PDO->prepare($sql);
        $query->execute($ids);
        return $query->rowCount();
    }

    public function getByIds(array $ids): array
    {
        if (empty($ids)) return [];

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT * FROM posts WHERE id IN ($placeholders) ORDER BY id ASC";
        $query = $this->PDO->prepare($sql);
        $query->execute($ids);
        $result = $query->fetchAll(PDO::FETCH_ASSOC);

        $posts = [];
        foreach ($result as $row) {
            $posts[] = Post::fromArray($row);
        }
        return $posts;
    }
}
