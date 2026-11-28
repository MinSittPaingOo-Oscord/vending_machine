<?php

class User {
    private PDO $conn;
    private string $table = 'users';

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function create(string $name, string $email, string $hashedPasscode, string $role = 'User'): bool {
        $sql = "INSERT INTO {$this->table} (name, email, passcode, role)
                VALUES (:name, :email, :passcode, :role)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':passcode' => $hashedPasscode,
            ':role'     => $role,
        ]);
    }

    public function getAll(): array {
        $sql = "SELECT userID, name, email, role FROM {$this->table} ORDER BY userID ASC";
        $stmt = $this->conn->query($sql);

        return $stmt->fetchAll();
    }

    public function getById(int $userID): array|false {
        $sql = "SELECT userID, name, email, role FROM {$this->table} WHERE userID = :userID LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':userID' => $userID]);

        return $stmt->fetch();
    }

    public function findByEmail(string $email): array|false {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    public function update(int $userID, string $name, string $email, string $role): bool {
        $sql = "UPDATE {$this->table}
                SET name = :name, email = :email, role = :role
                WHERE userID = :userID";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':userID' => $userID,
            ':name'   => $name,
            ':email'  => $email,
            ':role'   => $role,
        ]);
    }

    public function delete(int $userID): bool {
        $sql = "DELETE FROM {$this->table} WHERE userID = :userID";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':userID' => $userID]);
    }
}