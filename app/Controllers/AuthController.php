<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('admin/login');
    }

    public function login(): void
    {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $user = (new User())->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = (int) $user['id'];
            $this->redirect('/admin/dashboard');
        }

        $this->view('admin/login', ['error' => 'Invalid credentials.']);
    }

    public function logout(): void
    {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $_SESSION = [];
        session_destroy();
        $this->redirect('/admin/login');
    }

    public function forgotPasswordForm(): void
    {
        $this->view('admin/forgot-password');
    }

    public function resetPasswordForm(): void
    {
        $this->view('admin/reset-password');
    }
}
