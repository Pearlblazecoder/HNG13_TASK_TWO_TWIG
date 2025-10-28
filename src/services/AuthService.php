<?php

namespace App\services;
require_once __DIR__ . '/../utils/constants.php';
use App\models\Database;

class AuthService {
    private $db;

    public function __construct(Database $database) {
        $this->db = $database;
    }

    public function login($email, $password) {
        $users = $this->db->getCollection('users');
        $user = array_filter($users, function($u) use ($email, $password) {
            return $u['email'] === $email && $u['password'] === $password;
        });

        if (!empty($user)) {
            $user = reset($user);
            $_SESSION[SESSION_KEY] = $user;
            return $user;
        }

        throw new \Exception('Invalid email or password');
    }

    public function signup($userData) {
        $users = $this->db->getCollection('users');
        
        // Check if user already exists
        $existingUser = array_filter($users, function($u) use ($userData) {
            return $u['email'] === $userData['email'];
        });

        if (!empty($existingUser)) {
            throw new \Exception('User already exists');
        }

        $newUser = [
            'id' => $this->db->getNextId('users'),
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => $userData['password'],
            'createdAt' => date('c')
        ];

        $users[] = $newUser;
        $this->db->saveCollection('users', $users);

        $_SESSION[SESSION_KEY] = $newUser;
        return $newUser;
    }

    public function isAuthenticated() {
        return isset($_SESSION[SESSION_KEY]);
    }

    public function getCurrentUser() {
        return $_SESSION[SESSION_KEY] ?? null;
    }

    public function getCurrentUserId() {
        $user = $this->getCurrentUser();
        return $user ? $user['id'] : null;
    }

    public function logout() {
        unset($_SESSION[SESSION_KEY]);
        session_destroy();
    }

    public function validateSignup($data) {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email is invalid';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($data['password']) < 6) {
            $errors['password'] = 'Password must be at least 6 characters';
        }

        if ($data['password'] !== $data['confirmPassword']) {
            $errors['confirmPassword'] = 'Passwords do not match';
        }

        return $errors;
    }

    public function validateLogin($data) {
        $errors = [];

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        }

        return $errors;
    }
}