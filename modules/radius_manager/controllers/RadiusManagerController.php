<?php
/**
 * Radius Manager controller scaffold.
 */
class RadiusManagerController
{
    public static function syncProfile(array $profile): array
    {
        return [
            'status' => 'success',
            'profile' => $profile['name'] ?? 'default',
        ];
    }
}
