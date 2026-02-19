<?php

declare(strict_types=1);

namespace App\Core;

use Dotenv\Dotenv;

final class Bootstrap
{
    public static function init(string $basePath): void
    {
        if (file_exists($basePath . '.env')) {
            Dotenv::createImmutable($basePath)->safeLoad();
        }

        date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'Africa/Nairobi');

        $appEnv = $_ENV['APP_ENV'] ?? 'production';
        $debugEnabled = filter_var($_ENV['APP_DEBUG'] ?? 'false', FILTER_VALIDATE_BOOL);

        if ($appEnv !== 'production' || $debugEnabled) {
            ini_set('display_errors', '1');
            ini_set('display_startup_errors', '1');
            error_reporting(E_ALL);
        } else {
            ini_set('display_errors', '0');
            ini_set('log_errors', '1');
            error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
        }
    }
}
