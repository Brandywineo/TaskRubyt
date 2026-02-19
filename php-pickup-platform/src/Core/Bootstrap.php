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

        date_default_timezone_set('Africa/Nairobi');
    }
}
