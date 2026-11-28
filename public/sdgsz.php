<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

$pdo = App\Models\Database::getConnection();

echo 'База: ' . $pdo->query('SELECT DATABASE()')->fetchColumn() . '<br>';

$hash = password_hash('secret123', PASSWORD_BCRYPT);

$stmt = $pdo->prepare('UPDATE users SET password_hash = :h WHERE username = :u');
$stmt->execute([':h' => $hash, ':u' => 'admin']);
echo 'Оновлено рядків: ' . $stmt->rowCount() . '<br>';

$stmt = $pdo->prepare('SELECT password_hash FROM users WHERE username = :u');
$stmt->execute([':u' => 'admin']);
$saved = (string) $stmt->fetchColumn();

echo 'Довжина хеша в БД: ' . strlen($saved) . '<br>';
echo 'password_verify(secret123): ';
var_dump(password_verify('secret123', $saved));