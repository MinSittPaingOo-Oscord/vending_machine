<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/controllers/AuthController.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = (new Database())->connect();
    $auth = new AuthController($db);
    $result = $auth->login($_POST['email'] ?? '', $_POST['passcode'] ?? '');

    if ($result['success']) {
        header('Location: ' . BASE_URL . '/products');
        exit;
    }

    $error = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #fff; color: #000; font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif; line-height: 1.5; }
        .wrap { max-width: 400px; margin: 0 auto; padding: 96px 24px; }
        h1 { font-size: 28px; font-weight: 600; letter-spacing: -0.02em; margin: 0 0 32px; padding-bottom: 20px; border-bottom: 1px solid #000; }
        form br { display: none; }
        label { display: block; margin-bottom: 20px; font-size: 13px; font-weight: 500; letter-spacing: 0.02em; }
        input { display: block; width: 100%; margin-top: 6px; padding: 12px; border: 1px solid #000; border-radius: 0; background: #fff; color: #000; font-size: 15px; font-family: inherit; }
        input:focus { outline: 2px solid #000; outline-offset: 2px; }
        button { width: 100%; margin-top: 8px; padding: 13px; border: 1px solid #000; border-radius: 0; background: #000; color: #fff; font-size: 14px; font-family: inherit; letter-spacing: 0.04em; cursor: pointer; }
        button:hover { background: #fff; color: #000; }
        .error { margin: 0 0 24px; padding: 12px 14px; border: 1px solid #000; border-left-width: 4px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Login</h1>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Email:<br><input type="email" name="email" required></label><br><br>
            <label>Password:<br><input type="password" name="passcode" required></label><br><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>