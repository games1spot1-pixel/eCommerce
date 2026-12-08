<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\AuthService;

final class AuthController
{
    public function __construct(private readonly AuthService $auth)
    {
    }

    public function showRegister(): void
    {
        render('auth', ['title' => 'Register', 'mode' => 'register']);
    }

    public function register(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $error = $this->auth->register($email, (string) ($_POST['password'] ?? ''));

        if ($error !== null) {
            render('auth', ['title' => 'Register', 'mode' => 'register', 'error' => $error, 'email' => $email]);

            return;
        }

        flash('Registered. Please log in.');
        header('Location: /login');
    }

    public function showLogin(): void
    {
        render('auth', ['title' => 'Log in', 'mode' => 'login']);
    }

    public function login(): void
    {
        $userId = $this->auth->login(
            trim((string) ($_POST['email'] ?? '')),
            (string) ($_POST['password'] ?? ''),
        );

        if ($userId === null) {
            render('auth', ['title' => 'Log in', 'mode' => 'login', 'error' => 'Invalid credentials.']);

            return;
        }

        session_regenerate_id(true); // prevent session fixation
        $_SESSION['user_id'] = $userId;
        flash('Welcome back!');
        header('Location: /products');
    }

    public function logout(): void
    {
        unset($_SESSION['user_id']);
        header('Location: /login');
    }
}
