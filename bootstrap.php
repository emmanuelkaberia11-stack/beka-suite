<?php
/**
 * Beka Suite bootstrap package for PHPNuxBill.
 */

if (!defined('BekaSuiteLoaded')) {
    define('BekaSuiteLoaded', true);
}

return [
    'name' => 'beka_suite',
    'version' => '1.0.0',
    'modules' => [
        'router_manager',
        'router_scanner',
        'router_provisioning',
        'landing_page_builder',
        'payment_gateway',
        'radius_manager',
        'walled_garden_manager',
        'dashboard',
        'monitoring',
        'backup_manager',
    ],
];
