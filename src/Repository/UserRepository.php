<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use PDO;

final class UserRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function create(string $email, string $passwordHash): int
    {
        $sql = 'INSERT INTO users (email, password) VALUES (:email, :password)';
        $this->pdo->prepare($sql)->execute(['email' => $email, 'password' => $passwordHash]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('SELECT id, email, password FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return new User((int) $row['id'], (string) $row['email']);
    }

    /** Password hash for login verification (kept here so the model stays dumb). */
    public function passwordHashFor(int $userId): string
    {
        $stmt = $this->pdo->prepare('SELECT password FROM users WHERE id = :id');
        $stmt->execute(['id' => $userId]);

        return (string) $stmt->fetchColumn();
    }
}
