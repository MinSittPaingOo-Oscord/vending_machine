<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Transaction.php';
require_once __DIR__ . '/../../controllers/ProductsController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';

AuthMiddleware::requireAdmin();

$db = (new Database())->connect();
$controller = new ProductsController(new Product($db), new Transaction($db), $db);
$products = $controller->index();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Manage Products</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #fff; color: #000; font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif; line-height: 1.5; }
        .wrap { max-width: 840px; margin: 0 auto; padding: 64px 24px; }
        h1 { font-size: 28px; font-weight: 600; letter-spacing: -0.02em; margin: 0 0 20px; }
        a { color: #000; text-underline-offset: 3px; }
        a:hover { text-decoration-thickness: 2px; }
        .nav { padding-bottom: 20px; margin: 0 0 8px; border-bottom: 1px solid #000; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 16px 12px 12px 0; border-bottom: 1px solid #000; font-size: 12px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
        td { padding: 18px 12px 18px 0; border-bottom: 1px solid #e5e5e5; font-size: 15px; }
        tbody tr:hover td { background: #fafafa; }
        .actions { display: flex; align-items: center; gap: 16px; }
        .actions form { margin: 0; }
        .actions button { padding: 0; border: 0; background: none; color: #000; font-size: 15px; font-family: inherit; text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }
        .actions button:hover { text-decoration-thickness: 2px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Manage Products (Admin)</h1>
        <p class="nav">
            Logged in as: <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> |
            <a href="<?= BASE_URL ?>/products">View Storefront</a> |
            <a href="<?= BASE_URL ?>/admin/products/create">+ Add New Product</a> |
            <a href="<?= BASE_URL ?>/admin/transactions">All Transactions</a> |
            <a href="<?= BASE_URL ?>/logout">Logout</a>
        </p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price (USD)</th>
                    <th>Quantity Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= (int) $product['productID'] ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td>$<?= number_format((float) $product['price'], 3) ?></td>
                        <td><?= (int) $product['quantityAvailable'] ?></td>
                        <td>
                            <div class="actions">
                                <a href="<?= BASE_URL ?>/admin/products/<?= (int) $product['productID'] ?>/edit">Edit</a>
                                <form action="<?= BASE_URL ?>/admin/products/<?= (int) $product['productID'] ?>/delete" method="POST" onsubmit="return confirm('Delete this product?');">
                                    <input type="hidden" name="productID" value="<?= (int) $product['productID'] ?>">
                                    <button type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>