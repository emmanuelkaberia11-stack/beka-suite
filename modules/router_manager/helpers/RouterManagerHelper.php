<?php
/**
 * Router Manager helper utilities.
 */
class RouterManagerHelper
{
    public static function normalizeRouterName(string $name): string
    {
        return preg_replace('/[^a-zA-Z0-9_-]+/', '-', trim($name)) ?: 'router';
    }
}
