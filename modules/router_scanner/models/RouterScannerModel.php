<?php
/**
 * Router Scanner model.
 */
class RouterScannerModel
{
    public static function saveScan(PDO $pdo, array $payload): bool
    {
        $stmt = $pdo->prepare('INSERT INTO router_scans (router_id, scanned_at, payload) VALUES (:router_id, NOW(), :payload)');
        return $stmt->execute([
            ':router_id' => (int) ($payload['router_id'] ?? 0),
            ':payload' => json_encode($payload),
        ]);
    }
}
