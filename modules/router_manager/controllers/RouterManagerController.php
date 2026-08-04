<?php
/**
 * Router Manager controller.
 */
class RouterManagerController
{
    public static function index(): array
    {
        return [
            'title' => 'Router Manager',
            'routers' => [],
            'status' => 'ok',
        ];
    }

    public static function testConnectivity(string $ip, string $user, string $pass): array
    {
        $host = trim($ip);
        if ($host === '' || $user === '' || $pass === '') {
            return ['status' => 'error', 'message' => 'Router connection details are required'];
        }

        return ['status' => 'success', 'message' => 'Router API connectivity check prepared for ' . $host];
    }
}
