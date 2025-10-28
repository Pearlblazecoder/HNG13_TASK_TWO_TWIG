<?php
namespace App\controllers;
require_once __DIR__ . '/../utils/constants.php';

use App\services\AuthService;

class AuthController {
    private $authService;

    public function __construct(AuthService $authService) {
        $this->authService = $authService;
    }

    public function showLogin() {
        if ($this->authService->isAuthenticated()) {
            header('Location: /dashboard');
            exit;
        }
        $this->render('auth/login.html.twig');
    }

    public function showSignup() {
        if ($this->authService->isAuthenticated()) {
            header('Location: /dashboard');
            exit;
        }
        $this->render('auth/signup.html.twig');
    }

    public function login($data) {
        try {
            $errors = $this->authService->validateLogin($data);
            
            if (!empty($errors)) {
                $this->render('auth/login.html.twig', [
                    'errors' => $errors,
                    'old' => $data
                ]);
                return;
            }

            $user = $this->authService->login($data['email'], $data['password']);
            header('Location: /dashboard');
            exit;
        } catch (\Exception $e) {
            $this->render('auth/login.html.twig', [
                'error' => $e->getMessage(),
                'old' => $data
            ]);
        }
    }

    public function signup($data) {
        try {
            $errors = $this->authService->validateSignup($data);
            
            if (!empty($errors)) {
                $this->render('auth/signup.html.twig', [
                    'errors' => $errors,
                    'old' => $data
                ]);
                return;
            }

            $user = $this->authService->signup($data);
            header('Location: /dashboard');
            exit;
        } catch (\Exception $e) {
            $this->render('auth/signup.html.twig', [
                'error' => $e->getMessage(),
                'old' => $data
            ]);
        }
    }

    public function logout() {
        $this->authService->logout();
        header('Location: /');
        exit;
    }

    private function render($template, $data = []) {
        $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../../templates');
        $twig = new \Twig\Environment($loader);
        
        echo $twig->render($template, array_merge($data, [
            'current_user' => $_SESSION[SESSION_KEY] ?? null
        ]));
    }
}