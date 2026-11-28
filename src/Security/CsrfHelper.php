<?php
declare(strict_types=1);

namespace App\Security;

class CsrfHelper
{
    private const SESSION_KEY = '_csrf_token';

    /**
     * Отримання або генерація CSRF-токена для поточної сесії
     */
    public static function getToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION[self::SESSION_KEY])) {
            // Генерація 32 криптографічно безпечних псевдовипадкових байтів
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Валідація надісланого з форми CSRF-токена
     */
    public static function validate(?string $token): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $sessionToken = $_SESSION[self::SESSION_KEY] ?? null;

        if (!$sessionToken || !$token) {
            return false;
        }

        // Порівняння за сталий час для захисту від Timing Attacks
        return hash_equals($sessionToken, $token);
    }
}