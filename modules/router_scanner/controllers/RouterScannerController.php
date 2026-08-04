<?php
/**
 * Router Scanner controller.
 */
class RouterScannerController
{
    public static function scan(): array
    {
        return [
            'status' => 'success',
            'message' => 'Manual scan queued successfully.',
            'objects' => [
                'interfaces',
                'bridges',
                'dhcp_leases',
                'firewall_rules',
                'nat_rules',
                'hotspot_users',
            ],
        ];
    }
}
