<?php
/**
 * Dynamic Packages API endpoint.
 * Expected route: GET /api/packages
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: max-age=300, public');

if (!defined('APP_URL')) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unsupported direct access']);
    exit;
}

try {
    $plans = ORM::for_table('tbl_plans')->where('enabled', '1')->find_array();
    $data = [];
    foreach ($plans as $plan) {
        $data[] = [
            'package_name' => $plan['name_plan'] ?? '',
            'price' => (float) ($plan['price'] ?? 0),
            'duration' => $plan['validity_unit'] ?? 'N/A',
            'bandwidth' => $plan['id_bw'] ?? 'N/A',
            'description' => $plan['description'] ?? '',
            'card_color' => $plan['card_color'] ?? '#1f6feb',
            'status' => !empty($plan['enabled']) ? 'active' : 'inactive',
        ];
    }

    echo json_encode([
        'status' => 'success',
        'count' => count($data),
        'data' => $data,
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Package API failed',
        'debug' => $e->getMessage(),
    ]);
}
