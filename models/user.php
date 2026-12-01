<?php

class User
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query(
            "SELECT user_id, username, email, role, created_at
             FROM users
             ORDER BY user_id DESC"
        )->fetchAll();
    }

    public function findById(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT user_id, username, email, role, created_at
             FROM users
             WHERE user_id = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => $userId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT user_id, username, email, password_hash, role
             FROM users
             WHERE email = :email
             LIMIT 1"
        );
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = "SELECT user_id FROM users WHERE email = :email";
        $params = [':email' => $email];

        if ($excludeId !== null) {
            $sql .= " AND user_id <> :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->pdo->prepare($sql . " LIMIT 1");
        $stmt->execute($params);

        return (bool)$stmt->fetch();
    }

    public function create(
        string $username,
        string $email,
        string $passwordHash,
        string $role = 'staff'
    ): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users (username, email, password_hash, role)
             VALUES (:username, :email, :password_hash, :role)"
        );

        return $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $passwordHash,
            ':role' => $role
        ]);
    }

    public function update(
        int $userId,
        string $username,
        string $email,
        string $role,
        ?string $passwordHash = null
    ): bool {
        $sql = "UPDATE users
                SET username = :username,
                    email = :email,
                    role = :role";
        $params = [
            ':username' => $username,
            ':email' => $email,
            ':role' => $role,
            ':id' => $userId
        ];

        if ($passwordHash !== null) {
            $sql .= ", password_hash = :password_hash";
            $params[':password_hash'] = $passwordHash;
        }

        $sql .= " WHERE user_id = :id";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute($params);
    }

    public function delete(int $userId): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM users WHERE user_id = :id"
        );

        return $stmt->execute([':id' => $userId]);
    }

    public function countAdmins(): int
    {
        return (int)$this->pdo
            ->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")
            ->fetchColumn();
    }
}
