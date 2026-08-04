<?php
/**
 * Router Manager model.
 */
class RouterManagerModel
{
    public static function getRouters(PDO $pdo): array
    {
        $stmt = $pdo->query('SELECT id, name, ip_address, enabled FROM routers LIMIT 50');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
