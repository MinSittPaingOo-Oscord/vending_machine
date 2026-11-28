<?php

class Product {
    private PDO $conn;
    private string $table = 'products';

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function create(string $name, float $price, int $quantityAvailable): bool {
        $sql = "INSERT INTO {$this->table} (name, price, quantityAvailable)
                VALUES (:name, :price, :quantityAvailable)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':name'              => $name,
            ':price'             => $price,
            ':quantityAvailable' => $quantityAvailable,
        ]);
    }

    public function getAll(): array {
        $sql = "SELECT * FROM {$this->table} ORDER BY productID ASC";
        $stmt = $this->conn->query($sql);

        return $stmt->fetchAll();
    }

    public function getById(int $productID): array|false {
        $sql = "SELECT * FROM {$this->table} WHERE productID = :productID LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':productID' => $productID]);

        return $stmt->fetch();
    }

    public function update(int $productID, string $name, float $price, int $quantityAvailable): bool {
        $sql = "UPDATE {$this->table}
                SET name = :name, price = :price, quantityAvailable = :quantityAvailable
                WHERE productID = :productID";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':productID'         => $productID,
            ':name'              => $name,
            ':price'             => $price,
            ':quantityAvailable' => $quantityAvailable,
        ]);
    }

    public function delete(int $productID): bool {
        $sql = "DELETE FROM {$this->table} WHERE productID = :productID";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':productID' => $productID]);
    }

    public function getPaginated(int $limit, int $offset, string $sortBy = 'productID', string $order = 'ASC'): array {
        $allowedColumns = ['productID', 'name', 'price', 'quantityAvailable'];
        if (!in_array($sortBy, $allowedColumns, true)) {
            $sortBy = 'productID';
        }

        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        $sql = "SELECT * FROM {$this->table} ORDER BY {$sortBy} {$order} LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countAll(): int {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        return (int) $this->conn->query($sql)->fetchColumn();
    }


}