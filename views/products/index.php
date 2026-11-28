<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Transaction.php';
require_once __DIR__ . '/../../controllers/ProductsController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';

AuthMiddleware::startSession();

$db = (new Database())->connect();
$controller = new ProductsController(new Product($db), new Transaction($db), $db);

$page   = (int) ($_GET['page'] ?? 1);
$sortBy = $_GET['sort'] ?? 'productID';
$order  = $_GET['order'] ?? 'ASC';

$result      = $controller->listPaginated($page, 2, $sortBy, $order);
$products    = $result['items'];
$currentPage = $result['currentPage'];
$totalPages  = $result['totalPages'];
$sortBy      = $result['sortBy'];
$order       = $result['order'];

function sortLink(string $column, string $currentSort, string $currentOrder): string {
    $nextOrder = ($currentSort === $column && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
    return '?' . http_build_query(['page' => 1, 'sort' => $column, 'order' => $nextOrder]);
}

function pageLink(int $targetPage, string $currentSort, string $currentOrder): string {
    return '?' . http_build_query(['page' => $targetPage, 'sort' => $currentSort, 'order' => $currentOrder]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vending Machine - Products</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #fff; color: #000; font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif; line-height: 1.5; }
        .wrap { max-width: 760px; margin: 0 auto; padding: 64px 24px; }
        h1 { font-size: 28px; font-weight: 600; letter-spacing: -0.02em; margin: 0 0 20px; }
        a { color: #000; text-underline-offset: 3px; }
        a:hover { text-decoration-thickness: 2px; }
        .nav { padding-bottom: 20px; margin: 0 0 8px; border-bottom: 1px solid #000; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 16px 12px 12px 0; border-bottom: 1px solid #000; font-size: 12px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
        th a { text-decoration: none; }
        th a:hover { text-decoration: underline; }
        td { padding: 18px 12px 18px 0; border-bottom: 1px solid #e5e5e5; font-size: 15px; }
        tbody tr:hover td { background: #fafafa; }
        .muted { color: #777; }
        .pagination { margin-top: 28px; font-size: 14px; display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Vending Machine Products</h1>

        <p class="nav">
            <?php if (AuthMiddleware::isLoggedIn()): ?>
                Logged in as: <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> |
                <a href="<?= BASE_URL ?>/transactions">My History</a> |
                <?php if (AuthMiddleware::isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/admin/products">Admin Panel</a> |
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/logout">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login">Login</a>
            <?php endif; ?>
        </p>

        <table>
            <thead>
                <tr>
                    <th><a href="<?= sortLink('productID', $sortBy, $order) ?>">ID</a></th>
                    <th><a href="<?= sortLink('name', $sortBy, $order) ?>">Name</a></th>
                    <th><a href="<?= sortLink('price', $sortBy, $order) ?>">Price (USD)</a></th>
                    <th><a href="<?= sortLink('quantityAvailable', $sortBy, $order) ?>">Available</a></th>
                    <th>Action</th>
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
                            <?php if ((int) $product['quantityAvailable'] > 0): ?>
                                <?php $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', trim($product['name']))); ?>
                                <a href="<?= BASE_URL ?>/products/<?= (int) $product['productID'] ?>/<?= $slug ?>/purchase">Buy</a>
                            <?php else: ?>
                                <span class="muted">Out of Stock</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="pagination">
            <?php if ($currentPage > 1): ?>
                <a href="<?= pageLink($currentPage - 1, $sortBy, $order) ?>">&laquo; Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $currentPage): ?>
                    <strong>[<?= $i ?>]</strong>
                <?php else: ?>
                    <a href="<?= pageLink($i, $sortBy, $order) ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="<?= pageLink($currentPage + 1, $sortBy, $order) ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>