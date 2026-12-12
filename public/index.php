<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Core\App;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = new App();
$app->router->get('/', [HomeController::class, 'index']);
$app->router->get('/health', static function (): void {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => 'ok', 'application' => config('app.name')], JSON_THROW_ON_ERROR);
});
$app->run();
