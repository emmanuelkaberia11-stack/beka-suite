<?php
/**
 * Landing Page Builder controller.
 */
class LandingPageBuilderController
{
    public static function saveLayout(array $layout): array
    {
        return [
            'status' => 'success',
            'version' => 1,
            'page_id' => $layout['page_id'] ?? null,
        ];
    }
}
