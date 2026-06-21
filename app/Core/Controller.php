<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    private string $viewPath;

    protected function view(string $name, array $data = []): void
    {
        extract($data);

        $this->viewPath = dirname(__DIR__) . '/Views/' . $name . '.php';
        require_once dirname(__DIR__) . '/Views/layout.php';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $this->url($path));
        exit;
    }

    protected function url(string $path = ''): string
    {
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $basePath = preg_replace('#/public$#', '', $basePath);

        return $basePath . '/' . ltrim($path, '/');
    }

    protected function requireAuthenticatedUser(): int
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        return (int) $_SESSION['user_id'];
    }

    protected function validateCsrfToken(): void
    {
        $sessionToken = $_SESSION['csrf'] ?? '';
        $requestToken = $_POST['csrf'] ?? '';

        if (!hash_equals($sessionToken, $requestToken)) {
            http_response_code(419);
            exit('Sessão expirada. Atualize a página e tente novamente.');
        }
    }

    protected function flash(string $message, string $type = 'success'): void
    {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type,
        ];
    }
}
