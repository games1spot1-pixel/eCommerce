<?php

declare(strict_types=1);

namespace App\Tests;

use App\Repository\UserRepository;
use App\Service\AuthService;
use PDO;
use PHPUnit\Framework\TestCase;

final class AuthTest extends TestCase
{
    private AuthService $auth;

    protected function setUp(): void
    {
        $pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec(file_get_contents(dirname(__DIR__) . '/schema.sql') ?: '');
        $this->auth = new AuthService(new UserRepository($pdo));
    }

    public function testRegisterRejectsInvalidEmail(): void
    {
        $this->assertNotNull($this->auth->register('not-an-email', 'password123'));
    }

    public function testRegisterRejectsShortPassword(): void
    {
        $this->assertNotNull($this->auth->register('a@b.com', 'short'));
    }

    public function testRegisterRejectsDuplicateEmail(): void
    {
        $this->assertNull($this->auth->register('a@b.com', 'password123'));
        $this->assertNotNull($this->auth->register('a@b.com', 'password123'));
    }

    public function testLoginWithCorrectAndWrongPassword(): void
    {
        $this->assertNull($this->auth->register('a@b.com', 'password123'));

        $this->assertNotNull($this->auth->login('a@b.com', 'password123'));
        $this->assertNull($this->auth->login('a@b.com', 'wrong-password'));
        $this->assertNull($this->auth->login('nobody@b.com', 'password123'));
    }
}
