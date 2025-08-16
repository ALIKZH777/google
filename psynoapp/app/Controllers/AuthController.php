<?php

namespace App\Controllers;

use App\Models\User;

class AuthController {

    public function showLoginForm() {
        require_once __DIR__ . '/../../templates/login.php';
    }

    public function showRegisterForm() {
        require_once __DIR__ . '/../../templates/register.php';
    }

    public function login() {
        $userModel = new User();
        // Sanitize input
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];

        if (empty($email) || empty($password)) {
            // Handle empty fields
            header('Location: ' . BASE_URL . '/login?error=empty');
            exit;
        }

        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // Password is correct, start session
            $_SESSION['user'] = $user;

            // Redirect based on user_type
            $dashboard = $user['user_type'] === 'user' ? '/user/dashboard' : '/' . $user['user_type'] . '/dashboard';
            header('Location: ' . BASE_URL . $dashboard);
            exit;
        } else {
            // Invalid credentials
            header('Location: ' . BASE_URL . '/login?error=invalid');
            exit;
        }
    }

    public function register() {
        // Handle the registration form submission
        $userModel = new User();

        // Basic validation and sanitization
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password']; // Will be hashed by the model
        $gender = $_POST['gender'];

        // Simple validation
        if (empty($username) || empty($email) || empty($password) || empty($gender)) {
            header('Location: ' . BASE_URL . '/register?error=empty');
            exit;
        }

        // Check if user already exists
        if ($userModel->findByEmail($email)) {
            header('Location: ' . BASE_URL . '/register?error=exists');
            exit;
        }

        $data = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'gender' => $gender,
            'user_type' => 'user' // Public registration is for normal users only
        ];

        if ($userModel->create($data)) {
            // Redirect to login page with a success message
            header('Location: ' . BASE_URL . '/login?success=registered');
            exit;
        } else {
            // Handle creation failure
            header('Location: ' . BASE_URL . '/register?error=failed');
            exit;
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/home');
        exit;
    }
}
