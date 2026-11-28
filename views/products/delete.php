<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Transaction.php';
require_once __DIR__ . '/../../controllers/ProductsController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';

AuthMiddleware::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productID = (int) ($_POST['productID'] ?? 0);

    $db = (new Database())->connect();
    $controller = new ProductsController(new Product($db), new Transaction($db), $db);
    $controller->destroy($productID);
}

header('Location: ' . BASE_URL . '/admin/products');
exit;