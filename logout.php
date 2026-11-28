<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/controllers/AuthController.php';

$db = (new Database())->connect();
$auth = new AuthController($db);
$auth->logout();

header('Location: ' . BASE_URL . '/login');
exit;