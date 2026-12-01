<?php

require_once __DIR__ . '/../models/user.php';

class AuthController
{
    private User $userModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel = new User($pdo);
    }

    public function login(string $email, string $password): ?array
    {
        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        return $user;
    }

    public function register(string $username, string $email, string $password): bool
    {
        if ($this->userModel->emailExists($email)) {
            throw new RuntimeException('This email is already registered.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        if ($hash === false) {
            throw new RuntimeException('Unable to create the password hash.');
        }

        try {
            return $this->userModel->create($username, $email, $hash, 'staff');
        } catch (PDOException $e) {
            error_log($e->getMessage());

            throw new RuntimeException('Registration failed. Please try again.');
        }
    }
}
