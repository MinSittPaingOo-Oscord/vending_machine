<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../core/Route.php';

class ProductsController {
    private Product $productModel;
    private Transaction $transactionModel;
    private ?PDO $db;

    public function __construct(Product $productModel, Transaction $transactionModel, ?PDO $db = null) {
        $this->productModel = $productModel;
        $this->transactionModel = $transactionModel;
        $this->db = $db;
    }

    public function index(): array {
        return $this->productModel->getAll();
    }

    public function show(int $productID): array {
        $product = $this->productModel->getById($productID);

        if (!$product) {
            return ['success' => false, 'message' => 'Product not found.'];
        }

        return ['success' => true, 'data' => $product];
    }

    public function store(string $name, float $price, int $quantityAvailable): array {
        $name = trim($name);

        if ($name === '' || $price <= 0 || $quantityAvailable < 0) {
            return ['success' => false, 'message' => 'Invalid product data. Name is required, price must be positive, and quantity cannot be negative.'];
        }

        $created = $this->productModel->create($name, $price, $quantityAvailable);

        return $created
            ? ['success' => true, 'message' => 'Product created successfully.']
            : ['success' => false, 'message' => 'Failed to create product.'];
    }

    public function update(int $productID, string $name, float $price, int $quantityAvailable): array {
        $name = trim($name);

        if (!$this->productModel->getById($productID)) {
            return ['success' => false, 'message' => 'Product not found.'];
        }

        if ($name === '' || $price <= 0 || $quantityAvailable < 0) {
            return ['success' => false, 'message' => 'Invalid product data.'];
        }

        $updated = $this->productModel->update($productID, $name, $price, $quantityAvailable);

        return $updated
            ? ['success' => true, 'message' => 'Product updated successfully.']
            : ['success' => false, 'message' => 'Failed to update product.'];
    }

    public function destroy(int $productID): array {
        if (!$this->productModel->getById($productID)) {
            return ['success' => false, 'message' => 'Product not found.'];
        }

        $deleted = $this->productModel->delete($productID);

        return $deleted
            ? ['success' => true, 'message' => 'Product deleted successfully.']
            : ['success' => false, 'message' => 'Failed to delete product.'];
    }

    public function purchase(int $productID, int $userID, int $quantity): array {
        if ($quantity <= 0) {
            return ['success' => false, 'message' => 'Quantity must be at least 1.'];
        }

        $product = $this->productModel->getById($productID);

        if (!$product) {
            return ['success' => false, 'message' => 'Product not found.'];
        }

        if ($product['quantityAvailable'] < $quantity) {
            return ['success' => false, 'message' => 'Insufficient stock available.'];
        }

        $newQuantity = $product['quantityAvailable'] - $quantity;
        $purchasePrice = (float) $product['price'];
        $totalAmount = $purchasePrice * $quantity;

        try {
            if ($this->db) {
                $this->db->beginTransaction();
            }

            $stockUpdated = $this->productModel->update(
                $productID,
                $product['name'],
                $purchasePrice,
                $newQuantity
            );

            $logged = $this->transactionModel->create(
                $productID,
                $userID,
                $quantity,
                $purchasePrice
            );

            if (!$stockUpdated || !$logged) {
                throw new RuntimeException('Could not complete purchase.');
            }

            if ($this->db) {
                $this->db->commit();
            }

            return [
                'success' => true,
                'message' => 'Purchase successful.',
                'data'    => [
                    'product'     => $product['name'],
                    'quantity'    => $quantity,
                    'unitPrice'   => $purchasePrice,
                    'totalAmount' => $totalAmount,
                    'remaining'   => $newQuantity,
                ],
            ];
        } catch (Throwable $e) {
            if ($this->db && $this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return ['success' => false, 'message' => 'Purchase failed: ' . $e->getMessage()];
        }
    }


    public function listPaginated(int $page = 1, int $perPage = 2, string $sortBy = 'productID', string $order = 'ASC'): array {
        $totalItems = $this->productModel->countAll();
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $items = $this->productModel->getPaginated($perPage, $offset, $sortBy, $order);

        return [
            'items'       => $items,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalItems'  => $totalItems,
            'sortBy'      => $sortBy,
            'order'       => strtoupper($order) === 'DESC' ? 'DESC' : 'ASC',
        ];
    }

    #[Route('/products/{id}/purchase', 'GET')]
    #[Route('/products/{id}/{slug}/purchase', 'GET')]
    #[Route('/products/{id}/purchase', 'POST')]
    #[Route('/products/{id}/{slug}/purchase', 'POST')]
    public function purchaseAction(string $id, string $slug = ''): void {
        $_GET['id'] = (int) $id;
        require __DIR__ . '/../views/products/purchase.php';
    }
}