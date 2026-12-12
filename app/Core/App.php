<?php

declare(strict_types=1);

namespace App\Core;

use Dotenv\Dotenv;
use Throwable;

final class App
{
    public Router $router;

    public function __construct()
    {
        $basePath = dirname(__DIR__, 2);
        if (is_file($basePath . '/.env')) {
            Dotenv::createImmutable($basePath)->safeLoad();
        }

        date_default_timezone_set((string) config('app.timezone', 'Africa/Lagos'));
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        session_name('akahalu_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $this->router = new Router();
    }

    public function run(): void
    {
        try {
            $this->router->dispatch(
                parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'
            );
        } catch (Throwable $exception) {
            http_response_code(500);
            if (config('app.debug', false)) {
                echo '<h1>Application error</h1><pre>' . e($exception->getMessage()) . '</pre>';
            } else {
                require dirname(__DIR__, 2) . '/resources/views/errors/500.php';
            }
        }
    }
}
