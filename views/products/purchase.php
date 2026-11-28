<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Transaction.php';
require_once __DIR__ . '/../../controllers/ProductsController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';

AuthMiddleware::requireLogin();

$db = (new Database())->connect();
$controller = new ProductsController(new Product($db), new Transaction($db), $db);

$productID = (int) ($_GET['id'] ?? 0);
$found = $controller->show($productID);

if (!$found['success']) {
    die('Product not found. <a href="' . BASE_URL . '/products">Back to Products</a>');
}

$product = $found['data'];
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = (int) ($_POST['quantity'] ?? 0);
    $userID   = (int) $_SESSION['user_id'];

    $result = $controller->purchase($productID, $userID, $quantity);

    $refreshed = $controller->show($productID);
    if ($refreshed['success']) {
        $product = $refreshed['data'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Purchase <?= htmlspecialchars($product['name']) ?></title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #fff; color: #000; font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif; line-height: 1.5; }
        .wrap { max-width: 480px; margin: 0 auto; padding: 64px 24px; }
        h1 { font-size: 28px; font-weight: 600; letter-spacing: -0.02em; margin: 0 0 20px; }
        a { color: #000; text-underline-offset: 3px; }
        a:hover { text-decoration-thickness: 2px; }
        .back { margin: 0 0 32px; padding-bottom: 20px; border-bottom: 1px solid #000; font-size: 14px; }
        .notice { margin: 0 0 28px; padding: 14px 16px; border: 1px solid #000; font-size: 14px; }
        .notice.success { border-left-width: 4px; }
        .notice.fail { border-style: dashed; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 32px; }
        th { width: 50%; text-align: left; padding: 14px 12px 14px 0; border-bottom: 1px solid #e5e5e5; font-size: 12px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
        td { padding: 14px 0; border-bottom: 1px solid #e5e5e5; font-size: 15px; text-align: right; }
        tr:first-child th, tr:first-child td { border-top: 1px solid #000; }
        label { display: block; font-size: 13px; font-weight: 500; letter-spacing: 0.02em; }
        label br { display: none; }
        input { display: block; width: 100%; margin-top: 6px; padding: 12px; border: 1px solid #000; border-radius: 0; background: #fff; color: #000; font-size: 15px; font-family: inherit; }
        input:focus { outline: 2px solid #000; outline-offset: 2px; }
        .total { margin: 20px 0 24px; padding: 14px 0; border-top: 1px solid #000; border-bottom: 1px solid #000; display: flex; justify-content: space-between; font-size: 15px; }
        button { width: 100%; padding: 13px; border: 1px solid #000; border-radius: 0; background: #000; color: #fff; font-size: 14px; font-family: inherit; letter-spacing: 0.04em; cursor: pointer; }
        button:hover { background: #fff; color: #000; }
        .soldout { padding: 14px 16px; border: 1px dashed #000; font-size: 14px; margin: 0; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Purchase Product</h1>
        <p class="back"><a href="<?= BASE_URL ?>/products">&larr; Back to Products</a></p>

        <?php if ($result !== null): ?>
            <?php if ($result['success']): ?>
                <div class="notice success">
                    <strong><?= htmlspecialchars($result['message']) ?></strong><br>
                    Bought <?= (int) $result['data']['quantity'] ?> &times; <?= htmlspecialchars($result['data']['product']) ?>
                    for <strong>$<?= number_format((float) $result['data']['totalAmount'], 3) ?></strong>.
                </div>
            <?php else: ?>
                <div class="notice fail">
                    <?= htmlspecialchars($result['message']) ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <table>
            <tr>
                <th>Product Name</th>
                <td><?= htmlspecialchars($product['name']) ?></td>
            </tr>
            <tr>
                <th>Unit Price</th>
                <td>$<?= number_format((float) $product['price'], 3) ?></td>
            </tr>
            <tr>
                <th>Quantity Available</th>
                <td><?= (int) $product['quantityAvailable'] ?></td>
            </tr>
        </table>

        <?php if ((int) $product['quantityAvailable'] > 0): ?>
            <form method="POST">
                <label>Quantity to Buy:<br>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        max="<?= (int) $product['quantityAvailable'] ?>"
                        value="1"
                        required
                    >
                </label>
                <p class="total"><span>Total</span><strong id="total-preview">$<?= number_format((float) $product['price'], 3) ?></strong></p>
                <button type="submit">Confirm Purchase</button>
            </form>

            <script>
                const unitPrice = <?= (float) $product['price'] ?>;
                const qtyInput = document.getElementById('quantity');
                const totalPreview = document.getElementById('total-preview');

                qtyInput.addEventListener('input', () => {
                    const qty = Math.max(0, parseInt(qtyInput.value, 10) || 0);
                    totalPreview.textContent = '$' + (qty * unitPrice).toFixed(3);
                });
            </script>
        <?php else: ?>
            <p class="soldout"><strong>This product is currently out of stock.</strong></p>
        <?php endif; ?>
    </div>
</body>
</html>