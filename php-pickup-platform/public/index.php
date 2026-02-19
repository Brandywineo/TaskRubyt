<?php

declare(strict_types=1);

use App\Core\Bootstrap;
use App\Core\Database;
use App\Http\Router;

require_once __DIR__ . '/../vendor/autoload.php';

Bootstrap::init(__DIR__ . '/../');

$router = new Router();

$router->get('/health', static function (): array {
    return [
        'status' => 'ok',
        'service' => 'pickup-platform',
        'timestamp' => (new DateTimeImmutable())->format(DATE_ATOM),
        'environment' => $_ENV['APP_ENV'] ?? 'production',
    ];
});

$router->get('/health/db', static function (): array {
    $connection = Database::connection();
    $result = $connection->query('SELECT current_database() AS db, now() AS server_time')->fetch();

    return [
        'status' => 'ok',
        'database' => $result['db'] ?? null,
        'server_time' => $result['server_time'] ?? null,
    ];
});

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
