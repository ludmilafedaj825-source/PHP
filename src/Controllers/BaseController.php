<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Security\CsrfHelper;
use RuntimeException;

abstract class BaseController
{
    protected function validateCsrf(): void
    {
        $token = $_POST['_csrf_token'] ?? null;

        if (!CsrfHelper::validate($token)) {
            http_response_code(403);
            die('403 Forbidden: Помилка безпеки — недійсний або відсутній CSRF-токен.');
        }
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data);

        $viewFile = __DIR__ . '/../../views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("Файл представлення не знайдено: {$viewFile}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = __DIR__ . '/../../views/layouts/main.php';

        if (!file_exists($layoutFile)) {
            throw new RuntimeException("Файл макета не знайдено: {$layoutFile}");
        }

        require $layoutFile;
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }
}