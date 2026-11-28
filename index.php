<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Product.php';
require_once __DIR__ . '/models/Transaction.php';
require_once __DIR__ . '/controllers/ProductsController.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/controllers/ApiController.php';
require_once __DIR__ . '/config/config.php';

$db = (new Database())->connect();
$productsController = new ProductsController(new Product($db), new Transaction($db), $db);
$apiController = new ApiController($productsController, new User($db));

$router = new Router(BASE_URL);

$router->post('/api/login', [$apiController, 'login']);
$router->get('/api/products', [$apiController, 'index']);
$router->get('/api/products/{id}', [$apiController, 'show']);
$router->post('/api/products', [$apiController, 'store']);
$router->put('/api/products/{id}', [$apiController, 'update']);
$router->delete('/api/products/{id}', [$apiController, 'destroy']);
$router->post('/api/products/{id}/purchase', [$apiController, 'purchase']);

$router->get('/', fn() => require __DIR__ . '/views/products/index.php');
$router->get('/products', fn() => require __DIR__ . '/views/products/index.php');

$router->get('/admin/products', fn() => require __DIR__ . '/views/products/manage.php');

$router->get('/admin/products/create', fn() => require __DIR__ . '/views/products/create.php');
$router->post('/admin/products/create', fn() => require __DIR__ . '/views/products/create.php');

$router->get('/admin/products/{id}/edit', function (string $id) {
    $_GET['id'] = (int) $id;
    require __DIR__ . '/views/products/edit.php';
});
$router->post('/admin/products/{id}/edit', function (string $id) {
    $_GET['id'] = (int) $id;
    require __DIR__ . '/views/products/edit.php';
});

$router->post('/admin/products/{id}/delete', function (string $id) {
    $_POST['productID'] = (int) $id;
    require __DIR__ . '/views/products/delete.php';
});

$router->get('/login', fn() => require __DIR__ . '/login.php');
$router->post('/login', fn() => require __DIR__ . '/login.php');
$router->get('/logout', fn() => require __DIR__ . '/logout.php');

$router->registerAttributes($productsController);

$router->get('/transactions', fn() => require __DIR__ . '/views/transactions/my_history.php');
$router->get('/admin/transactions', fn() => require __DIR__ . '/views/transactions/admin_history.php');

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);

