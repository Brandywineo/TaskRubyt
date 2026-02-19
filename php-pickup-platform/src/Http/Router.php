<?php

declare(strict_types=1);

namespace App\Http;

use JsonException;

final class Router
{
    /** @var array<string, callable> */
    private array $getRoutes = [];

    public function get(string $path, callable $handler): void
    {
        $this->getRoutes[$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        if ($method === 'GET' && isset($this->getRoutes[$path])) {
            try {
                $payload = ($this->getRoutes[$path])();
                $this->json($payload, 200);
            } catch (\Throwable $throwable) {
                $this->json([
                    'error' => 'Internal Server Error',
                    'message' => $this->debugMessage($throwable),
                ], 500);
            }

            return;
        }

        $this->json(['error' => 'Not Found'], 404);
    }

    private function debugMessage(\Throwable $throwable): ?string
    {
        $isDebug = filter_var($_ENV['APP_DEBUG'] ?? 'false', FILTER_VALIDATE_BOOL);

        return $isDebug ? $throwable->getMessage() : null;
    }

    private function json(array $payload, int $status): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        try {
            echo json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        } catch (JsonException) {
            echo '{"error":"JSON encoding failure"}';
        }
    }
}
