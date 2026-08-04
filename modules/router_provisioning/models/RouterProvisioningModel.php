<?php
/**
 * Router Provisioning model.
 */
class RouterProvisioningModel
{
    public static function queueProvisioning(PDO $pdo, string $routerName): bool
    {
        $stmt = $pdo->prepare('INSERT INTO router_provision_jobs (router_name, status, created_at) VALUES (:router_name, :status, NOW())');
        return $stmt->execute([
            ':router_name' => $routerName,
            ':status' => 'queued',
        ]);
    }
}
