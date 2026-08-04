<?php
/**
 * Router Scanner helper.
 */
class RouterScannerHelper
{
    public static function collectResources(array $items): array
    {
        return array_values(array_filter($items, 'is_string'));
    }
}
