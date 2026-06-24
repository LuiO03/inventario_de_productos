<?php
require_once 'core/database.php';

class EntidadHelper {
    private static $cacheByName = [];
    private static $cacheById   = [];

    public static function getIdPorNombre(string $nombre): ?int {
        if (!isset(self::$cacheByName[$nombre])) {
            $db = Database::getInstance()->getConnection();
            if (!$db) return null;

            $stmt = $db->prepare("SELECT id FROM entidades WHERE nombre = :nombre LIMIT 1");
            $stmt->execute([':nombre' => $nombre]);
            self::$cacheByName[$nombre] = $stmt->fetchColumn() ?: null;
        }
        return self::$cacheByName[$nombre];
    }

    public static function getNombrePorId(int $id): ?string {
        if (!isset(self::$cacheById[$id])) {
            $db = Database::getInstance()->getConnection();
            if (!$db) return null;

            $stmt = $db->prepare("SELECT nombre FROM entidades WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            self::$cacheById[$id] = $stmt->fetchColumn() ?: null;
        }
        return self::$cacheById[$id];
    }
}
