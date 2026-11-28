<?php

class Transaction {
    private PDO $conn;
    private string $table = 'transactions';

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function create(int $productID, int $userID, int $quantity, float $purchasePrice): bool {
        $totalAmount = $quantity * $purchasePrice;

        $sql = "INSERT INTO {$this->table} (productID, userID, quantity, purchasePrice, totalAmount)
                VALUES (:productID, :userID, :quantity, :purchasePrice, :totalAmount)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':productID'     => $productID,
            ':userID'        => $userID,
            ':quantity'      => $quantity,
            ':purchasePrice' => $purchasePrice,
            ':totalAmount'   => $totalAmount,
        ]);
    }

    public function getAll(): array {
        $sql = "SELECT t.*, p.name AS productName, u.name AS userName
                FROM {$this->table} t
                JOIN products p ON t.productID = p.productID
                JOIN users u ON t.userID = u.userID
                ORDER BY t.purchaseTime DESC";
        $stmt = $this->conn->query($sql);

        return $stmt->fetchAll();
    }

    public function getById(int $transactionID): array|false {
        $sql = "SELECT * FROM {$this->table} WHERE transactionID = :transactionID LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':transactionID' => $transactionID]);

        return $stmt->fetch();
    }

    public function getByUserId(int $userID): array {
        $sql = "SELECT t.*, p.name AS productName
                FROM {$this->table} t
                JOIN products p ON t.productID = p.productID
                WHERE t.userID = :userID
                ORDER BY t.purchaseTime DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':userID' => $userID]);

        return $stmt->fetchAll();
    }

    public function delete(int $transactionID): bool {
        $sql = "DELETE FROM {$this->table} WHERE transactionID = :transactionID";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':transactionID' => $transactionID]);
    }
}