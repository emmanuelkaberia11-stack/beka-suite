<?php
/**
 * Backup Manager controller scaffold.
 */
class BackupManagerController
{
    public static function createBackup(string $router): array
    {
        return [
            'status' => 'queued',
            'router' => $router,
            'target' => 'router_backup',
        ];
    }
}
