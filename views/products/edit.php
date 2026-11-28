<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Transaction.php';
require_once __DIR__ . '/../../controllers/ProductsController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../core/ProductValidator.php';

AuthMiddleware::requireAdmin();

$db = (new Database())->connect();
$controller = new ProductsController(new Product($db), new Transaction($db), $db);

$productID = (int) ($_GET['id'] ?? 0);
$found = $controller->show($productID);

if (!$found['success']) {
    die('Product not found. <a href="' . BASE_URL . '/admin/products">Back to Manage Products</a>');
}

$product = $found['data'];
$errors = [];
$generalError = '';

$old = [
    'name'              => (string) $product['name'],
    'price'             => (string) $product['price'],
    'quantityAvailable' => (string) $product['quantityAvailable'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']              = trim((string) ($_POST['name'] ?? ''));
    $old['price']             = (string) ($_POST['price'] ?? '');
    $old['quantityAvailable'] = (string) ($_POST['quantityAvailable'] ?? '');

    // Server-side validation
    $errors = ProductValidator::validate($_POST);

    if (empty($errors)) {
        $result = $controller->update(
            $productID,
            $old['name'],
            (float) $old['price'],
            (int) $old['quantityAvailable']
        );

        if ($result['success']) {
            header('Location: ' . BASE_URL . '/admin/products');
            exit;
        }

        $generalError = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Product</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #fff; color: #000; font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif; line-height: 1.5; }
        .wrap { max-width: 440px; margin: 0 auto; padding: 64px 24px; }
        h1 { font-size: 28px; font-weight: 600; letter-spacing: -0.02em; margin: 0 0 20px; }
        a { color: #000; text-underline-offset: 3px; }
        a:hover { text-decoration-thickness: 2px; }
        .back { margin: 0 0 32px; padding-bottom: 20px; border-bottom: 1px solid #000; font-size: 14px; }
        form br { display: none; }
        label { display: block; margin-bottom: 22px; font-size: 13px; font-weight: 500; letter-spacing: 0.02em; }
        input { display: block; width: 100%; margin-top: 6px; padding: 12px; border: 1px solid #000; border-radius: 0; background: #fff; color: #000; font-size: 15px; font-family: inherit; }
        input:focus { outline: 2px solid #000; outline-offset: 2px; }
        button { width: 100%; margin-top: 4px; padding: 13px; border: 1px solid #000; border-radius: 0; background: #000; color: #fff; font-size: 14px; font-family: inherit; letter-spacing: 0.04em; cursor: pointer; }
        button:hover { background: #fff; color: #000; }
        .error { display: block; margin-top: 6px; font-size: 12px; font-weight: 400; font-style: italic; }
        p.error { margin: 0 0 24px; padding: 12px 14px; border: 1px solid #000; border-left-width: 4px; font-size: 14px; font-style: normal; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Edit Product #<?= (int) $product['productID'] ?></h1>
        <p class="back"><a href="<?= BASE_URL ?>/admin/products">&larr; Back to Manage Products</a></p>

        <?php if ($generalError): ?>
            <p class="error"><?= htmlspecialchars($generalError) ?></p>
        <?php endif; ?>

        <form id="productForm" method="POST" novalidate>
            <label>Name:<br>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name']) ?>" required>
                <span class="error" id="nameError"><?= htmlspecialchars($errors['name'] ?? '') ?></span>
            </label><br>

            <label>Price (USD):<br>
                <input type="number" id="price" name="price" step="0.001" min="0.001" value="<?= htmlspecialchars($old['price']) ?>" required>
                <span class="error" id="priceError"><?= htmlspecialchars($errors['price'] ?? '') ?></span>
            </label><br>

            <label>Quantity Available:<br>
                <input type="number" id="quantityAvailable" name="quantityAvailable" min="0" step="1" value="<?= htmlspecialchars($old['quantityAvailable']) ?>" required>
                <span class="error" id="quantityError"><?= htmlspecialchars($errors['quantityAvailable'] ?? '') ?></span>
            </label><br>

            <button type="submit">Update Product</button>
        </form>
    </div>

    <script>
        document.getElementById('productForm').addEventListener('submit', function (e) {
            let valid = true;

            const name = document.getElementById('name').value.trim();
            const priceRaw = document.getElementById('price').value.trim();
            const qtyRaw = document.getElementById('quantityAvailable').value.trim();

            const nameError = document.getElementById('nameError');
            const priceError = document.getElementById('priceError');
            const quantityError = document.getElementById('quantityError');

            nameError.textContent = '';
            priceError.textContent = '';
            quantityError.textContent = '';

            if (name === '') {
                nameError.textContent = 'Product name is required.';
                valid = false;
            }

            const price = Number(priceRaw);
            if (priceRaw === '' || Number.isNaN(price) || price <= 0) {
                priceError.textContent = 'Price must be a positive number greater than 0.';
                valid = false;
            }

            const qty = Number(qtyRaw);
            if (qtyRaw === '' || !Number.isInteger(qty) || qty < 0) {
                quantityError.textContent = 'Available quantity must be a non-negative whole number (0 or greater).';
                valid = false;
            }

            if (!valid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>