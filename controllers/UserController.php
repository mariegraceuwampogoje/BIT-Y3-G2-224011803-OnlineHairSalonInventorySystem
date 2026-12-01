<?php

require_once __DIR__ . '/../models/user.php';

class UserController
{
    private User $userModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel = new User($pdo);
    }

    public function index(): array
    {
        return $this->userModel->getAll();
    }

    public function show(int $userId): ?array
    {
        return $this->userModel->findById($userId);
    }

    public function store(array $data): bool
    {
        $username = trim((string)($data['username'] ?? ''));
        $email = $this->email($data['email'] ?? null);
        $password = (string)($data['password'] ?? '');
        $role = $this->role($data['role'] ?? 'staff');

        if ($username === '' || strlen($username) > 100) {
            throw new InvalidArgumentException('Enter a username of 100 characters or fewer.');
        }

        if (strlen($password) < 8) {
            throw new InvalidArgumentException('Password must contain at least 8 characters.');
        }

        if ($this->userModel->emailExists($email)) {
            throw new RuntimeException('That email address is already registered.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        if ($hash === false) {
            throw new RuntimeException('Unable to create the password hash.');
        }

        try {
            return $this->userModel->create($username, $email, $hash, $role);
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'That email address is already registered.');
        }
    }

    public function update(array $data, int $currentUserId): bool
    {
        $userId = positiveInt($data['user_id'] ?? null);
        $username = trim((string)($data['username'] ?? ''));
        $email = $this->email($data['email'] ?? null);
        $role = $this->role($data['role'] ?? 'staff');
        $password = (string)($data['password'] ?? '');

        if ($userId === null) {
            throw new InvalidArgumentException('Invalid user ID.');
        }

        if ($username === '' || strlen($username) > 100) {
            throw new InvalidArgumentException('Enter a username of 100 characters or fewer.');
        }

        $target = $this->userModel->findById($userId);

        if (!$target) {
            throw new InvalidArgumentException('User not found.');
        }

        if ($userId === $currentUserId && $target['role'] === 'admin' && $role !== 'admin') {
            throw new RuntimeException('You cannot remove your own administrator role.');
        }

        if ($this->userModel->emailExists($email, $userId)) {
            throw new RuntimeException('That email address is already registered.');
        }

        $hash = null;

        if ($password !== '') {
            if (strlen($password) < 8) {
                throw new InvalidArgumentException('Password must contain at least 8 characters.');
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);

            if ($hash === false) {
                throw new RuntimeException('Unable to create the password hash.');
            }
        }

        try {
            return $this->userModel->update($userId, $username, $email, $role, $hash);
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'That email address is already registered.');
        }
    }

    public function destroy(int $userId, int $currentUserId): bool
    {
        if ($userId === $currentUserId) {
            throw new RuntimeException('You cannot delete your own account.');
        }

        $target = $this->userModel->findById($userId);

        if (!$target) {
            throw new InvalidArgumentException('User not found.');
        }

        if ($target['role'] === 'admin' && $this->userModel->countAdmins() <= 1) {
            throw new RuntimeException('The last administrator account cannot be deleted.');
        }

        try {
            return $this->userModel->delete($userId);
        } catch (PDOException $e) {
            throw $this->databaseError($e, 'Unable to delete this user.');
        }
    }

    private function email($value): string
    {
        $email = trim((string)($value ?? ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            throw new InvalidArgumentException('Please enter a valid email address.');
        }

        return $email;
    }

    private function role($value): string
    {
        $role = (string)$value;

        if (!in_array($role, ['admin', 'staff'], true)) {
            throw new InvalidArgumentException('Please select a valid role.');
        }

        return $role;
    }

    private function databaseError(PDOException $e, string $duplicateMessage): RuntimeException
    {
        error_log($e->getMessage());

        return new RuntimeException(
            $e->getCode() === '23000'
                ? $duplicateMessage
                : 'Unable to complete the request. Please try again.'
        );
    }
}
