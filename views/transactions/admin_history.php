<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Transaction.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';

AuthMiddleware::requireAdmin();

$db = (new Database())->connect();
$transactionModel = new Transaction($db);
$transactions = $transactionModel->getAll();

$totalRevenue = array_reduce($transactions, fn($sum, $t) => $sum + (float) $t['totalAmount'], 0.0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - All Transactions</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #fff; color: #000; font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif; line-height: 1.5; }
        .wrap { max-width: 920px; margin: 0 auto; padding: 64px 24px; }
        h1 { font-size: 28px; font-weight: 600; letter-spacing: -0.02em; margin: 0 0 20px; }
        a { color: #000; text-underline-offset: 3px; }
        a:hover { text-decoration-thickness: 2px; }
        .nav { padding-bottom: 20px; margin: 0 0 8px; border-bottom: 1px solid #000; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 16px 12px 12px 0; border-bottom: 1px solid #000; font-size: 12px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
        td { padding: 18px 12px 18px 0; border-bottom: 1px solid #e5e5e5; font-size: 15px; }
        tbody tr:hover td { background: #fafafa; }
        .summary { margin-top: 24px; padding-top: 16px; border-top: 1px solid #000; display: flex; justify-content: space-between; font-size: 14px; }
        .empty { margin-top: 28px; padding: 16px; border: 1px dashed #000; font-size: 14px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>All Transactions (Admin)</h1>

        <p class="nav">
            Logged in as: <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> |
            <a href="<?= BASE_URL ?>/admin/products">Manage Products</a> |
            <a href="<?= BASE_URL ?>/products">View Storefront</a> |
            <a href="<?= BASE_URL ?>/logout">Logout</a>
        </p>

        <?php if (empty($transactions)): ?>
            <p class="empty">No transactions recorded yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td>#<?= (int) $tx['transactionID'] ?></td>
                            <td><?= htmlspecialchars($tx['userName']) ?></td>
                            <td><?= htmlspecialchars($tx['productName']) ?></td>
                            <td><?= (int) $tx['quantity'] ?></td>
                            <td>$<?= number_format((float) $tx['purchasePrice'], 3) ?></td>
                            <td><strong>$<?= number_format((float) $tx['totalAmount'], 3) ?></strong></td>
                            <td><?= htmlspecialchars($tx['purchaseTime']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="summary">
                <span>Total Transactions: <strong><?= count($transactions) ?></strong></span>
                <span>Total Revenue: <strong>$<?= number_format($totalRevenue, 3) ?></strong></span>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>