<?php
require_once __DIR__ . '/../vendor/autoload.php'; // Autoload de Composer

use function donatj\UserAgent\parse_user_agent;

class UserAgentHelper
{
    public static function parse(?string $userAgent): array
    {
        if (!$userAgent) {
            return [
                'platform' => 'Desconocido',
                'browser'  => 'Desconocido',
                'version'  => '',
                'device'   => 'desktop',
                'icon'     => 'ri-computer-line',
            ];
        }

        $ua = parse_user_agent($userAgent);

        // Valores por defecto
        $result = [
            'platform' => $ua['platform'] ?? 'Desconocido',
            'browser'  => $ua['browser'] ?? 'Desconocido',
            'version'  => $ua['version'] ?? '',
            'device'   => 'desktop',
            'icon'     => 'ri-computer-line',
        ];

        // Detectar dispositivo según platform
        $platform = strtolower($result['platform']);
        if (str_contains($platform, 'android') || str_contains($platform, 'iphone')) {
            $result['device'] = 'mobile';
            $result['icon']   = 'ri-smartphone-line';
        } elseif (str_contains($platform, 'ipad') || str_contains($platform, 'tablet')) {
            $result['device'] = 'tablet';
            $result['icon']   = 'ri-tablet-line';
        }

        return $result;
    }

    public static function getDeviceIcon(string $device): string {
    return match ($device) {
        'mobile' => 'ri-smartphone-line',
        'tablet' => 'ri-tablet-line',
        default  => 'ri-computer-line',
    };
}
}
