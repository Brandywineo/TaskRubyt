<?php

declare(strict_types=1);

use App\Core\Bootstrap;
use App\Http\Router;

require_once __DIR__ . '/../vendor/autoload.php';

Bootstrap::init(__DIR__ . '/../');

$router = new Router();

$router->get('/health', static function (): array {
    return [
        'status' => 'ok',
        'service' => 'pickup-platform',
        'timestamp' => (new DateTimeImmutable())->format(DATE_ATOM),
    ];
});

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
