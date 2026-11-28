<?php
require_once __DIR__ . '/../config/config.php';


class AuthMiddleware {
    public static function startSession(): void {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
    }

    public static function isLoggedIn(): bool {
        self::startSession();
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin(): bool {
        self::startSession();
        return self::isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'Admin';
    }

    public static function requireLogin(): void {
        if (!self::isLoggedIn()) {
            http_response_code(401);
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    public static function requireRole(string $requiredRole): void {
        self::requireLogin();

        if (($_SESSION['user_role'] ?? '') !== $requiredRole) {
            http_response_code(403);
            die('403 Forbidden: You do not have permission to access this resource.');
        }
    }

    public static function requireAdmin(): void {
        self::requireRole('Admin');
    }
}