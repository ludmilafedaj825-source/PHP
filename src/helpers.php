<?php
declare(strict_types=1);

if (!function_exists('e')) {
    /**
     * Безпечне контекстне екранування тексту для виведення в HTML
     */
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}