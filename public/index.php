<?php

declare(strict_types=1);

session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $file = dirname(__DIR__) . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

use App\Controllers\AuthController;
use App\Controllers\TaskController;
use App\Core\Router;

$router = new Router();
$router->get('/', [TaskController::class, 'index']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/cadastro', [AuthController::class, 'showRegister']);
$router->post('/cadastro', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/tarefas/criar', [TaskController::class, 'create']);
$router->post('/tarefas', [TaskController::class, 'store']);
$router->get('/tarefas/editar', [TaskController::class, 'edit']);
$router->post('/tarefas/atualizar', [TaskController::class, 'update']);
$router->post('/tarefas/excluir', [TaskController::class, 'destroy']);
$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
