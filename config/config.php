<?php

if (!defined('BASE_URL')) {
    $envBase = getenv('APP_BASE_URL');

    if ($envBase !== false) {
        $baseUrl = $envBase;
    } else {
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $baseUrl = str_starts_with($uri, '/VendingMachine') ? '/VendingMachine' : '';
    }

    define('BASE_URL', rtrim($baseUrl, '/'));
}

?>