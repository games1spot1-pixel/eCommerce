<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\UserRepository;

final class AuthService
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    /** @return string|null error message, or null on success */
    public function register(string $email, string $password): ?string
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Invalid email address.';
        }

        if (strlen($password) < 8) {
            return 'Password must be at least 8 characters.';
        }

        if ($this->users->findByEmail($email) !== null) {
            return 'Email already registered.';
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->users->create($email, $hash);

        return null;
    }

    /** @return int|null user id on success, null on failure */
    public function login(string $email, string $password): ?int
    {
        $user = $this->users->findByEmail($email);

        if ($user === null) {
            return null;
        }

        if (!password_verify($password, $this->users->passwordHashFor($user->id))) {
            return null;
        }

        return $user->id;
    }
}
