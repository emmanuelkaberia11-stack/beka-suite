<?php
/**
 * Dashboard controller scaffold.
 */
class DashboardController
{
    public static function metrics(): array
    {
        return [
            'total_routers' => 0,
            'online_users' => 0,
            'offline_routers' => 0,
            'daily_revenue' => 0,
            'monthly_revenue' => 0,
        ];
    }
}
