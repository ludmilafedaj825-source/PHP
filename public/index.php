<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\TaskController;
use App\Core\Logger;
use App\Models\Database;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use App\Router;
use App\Services\AuthService;
use App\Services\TaskService;
use Dotenv\Dotenv;

// 1. Автозавантажувач класів Composer
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Завантаження змінних середовища
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$isProduction = ($_ENV['APP_ENV'] ?? 'development') === 'production';

// 3. Ініціалізація централізованого логера
$logger = new Logger(__DIR__ . '/../storage/logs/app.log');

// 4. Глобальний обробник неперехоплених винятків
set_exception_handler(function (\Throwable $e) use ($logger, $isProduction) {
    $logger->error($e->getMessage(), [
        'file'  => $e->getFile(),
        'line'  => $e->getLine(),
        'trace' => $e->getTraceAsString(),
    ]);

    http_response_code(500);

    if (!$isProduction) {
        echo '<h1>500 Internal Server Error (Режим розробки)</h1>';
        echo '<p><strong>Помилка:</strong> ' . e($e->getMessage()) . '</p>';
        echo '<pre>' . e($e->getTraceAsString()) . '</pre>';
    } else {
        echo '<h1>500 — Внутрішня помилка сервера</h1>';
        echo '<p>Вибачте, сталася непередбачена технічна помилка. Спробуйте пізніше.</p>';
    }
});

// 5. Захисні HTTP-заголовки
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

// 6. Безпечна конфігурація cookie сесії (ДО session_start)
session_set_cookie_params([
    'lifetime' => 86400,
    'path'     => '/',
    'domain'   => '',
    'secure'   => $isProduction, // Лише через HTTPS у бойовому режимі
    'httponly' => true,          // Захист від викрадення через XSS
    'samesite' => 'Lax',         // Додатковий захист від CSRF
]);

session_start();

// 7. Створення залежностей (Dependency Injection)
$pdo            = Database::getConnection();
$taskRepository = new TaskRepository($pdo);
$userRepository = new UserRepository($pdo);

$taskService    = new TaskService($taskRepository);
$authService    = new AuthService($userRepository);

$taskController = new TaskController($taskService);
$authController = new AuthController($authService);

// 8. Реєстрація маршрутів
$router = new Router();

$router->get('/',                 [$taskController, 'index']);
$router->get('/tasks/create',     [$taskController, 'create']);
$router->post('/tasks/create',    [$taskController, 'store']);
$router->post('/tasks/complete',  [$taskController, 'complete']);
$router->post('/tasks/delete',    [$taskController, 'delete']);

$router->get('/login',            [$authController, 'showLogin']);
$router->post('/login',           [$authController, 'login']);
$router->get('/logout',           [$authController, 'logout']);

// 9. Запуск обробки HTTP-запиту
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
