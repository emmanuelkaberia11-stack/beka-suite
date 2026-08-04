<?php
/**
 * Router Provisioning controller.
 */
class RouterProvisioningController
{
    public static function buildTemplate(array $input): array
    {
        return [
            'status' => 'success',
            'generated' => [
                'bridge' => $input['bridge'] ?? 'bridge1',
                'wan' => $input['wan'] ?? 'ether1',
                'lan' => $input['lan'] ?? 'bridge1',
            ],
            'rsc' => '/rsc/provisioning.rsc',
        ];
    }
}
