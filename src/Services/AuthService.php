<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use InvalidArgumentException;

class AuthService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    /**
     * Спроба автентифікації користувача
     *
     * @throws InvalidArgumentException Якщо облікові дані невірні
     */
    public function authenticate(string $identifier, string $password): User
    {
        $trimmedIdentifier = trim($identifier);

        if (empty($trimmedIdentifier) || empty($password)) {
            throw new InvalidArgumentException('Будь ласка, вкажіть логін та пароль.');
        }

        $user = $this->userRepository->findByUsernameOrEmail($trimmedIdentifier);

        // Перевіряємо хеш пароля за допомогою надійної функції password_verify
        if (!$user || !password_verify($password, $user->passwordHash)) {
            // Умисно використовуємо однакове нейтральне повідомлення для захисту від перебору логінів
            throw new InvalidArgumentException('Невірне ім\'я користувача або пароль.');
        }

        return $user;
    }
}