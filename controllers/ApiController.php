<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/JwtHelper.php';
require_once __DIR__ . '/../core/ProductValidator.php';
require_once __DIR__ . '/ProductsController.php';

class ApiController {
    private ProductsController $productsController;
    private User $userModel;

    public function __construct(ProductsController $productsController, User $userModel) {
        $this->productsController = $productsController;
        $this->userModel = $userModel;
    }

    private function jsonResponse(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    private function getJsonInput(): array {
        $raw = file_get_contents('php://input');
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function getBearerToken(): ?string {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if ($authHeader === '' && function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        }

        if (preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function authenticate(?string $requiredRole = null): array {
        $token = $this->getBearerToken();

        if (!$token) {
            $this->jsonResponse(['success' => false, 'message' => 'Missing Bearer token.'], 401);
        }

        $payload = JwtHelper::decode($token);

        if (!$payload) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid or expired token.'], 401);
        }

        if ($requiredRole !== null && ($payload['role'] ?? '') !== $requiredRole) {
            $this->jsonResponse(['success' => false, 'message' => 'Forbidden: Admin access required.'], 403);
        }

        return $payload;
    }

    public function login(): void {
        $data = $this->getJsonInput();
        $email = trim((string) ($data['email'] ?? ''));
        $passcode = (string) ($data['passcode'] ?? '');

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($passcode, $user['passcode'])) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid email or password.'], 401);
        }

        $token = JwtHelper::encode([
            'user_id' => (int) $user['userID'],
            'name'    => $user['name'],
            'role'    => $user['role'],
        ]);

        $this->jsonResponse([
            'success' => true,
            'token'   => $token,
            'user'    => [
                'userID' => (int) $user['userID'],
                'name'   => $user['name'],
                'email'  => $user['email'],
                'role'   => $user['role'],
            ],
        ]);
    }

    public function index(): void {
        $page   = (int) ($_GET['page'] ?? 1);
        $perPage = (int) ($_GET['perPage'] ?? 10);
        $sortBy = $_GET['sort'] ?? 'productID';
        $order  = $_GET['order'] ?? 'ASC';

        $result = $this->productsController->listPaginated($page, $perPage, $sortBy, $order);
        $this->jsonResponse(['success' => true, 'data' => $result]);
    }

    public function show(string $id): void {
        $result = $this->productsController->show((int) $id);
        $status = $result['success'] ? 200 : 404;
        $this->jsonResponse($result, $status);
    }

    public function store(): void {
        $this->authenticate('Admin');
        $data = $this->getJsonInput();

        $errors = ProductValidator::validate($data);
        if (!empty($errors)) {
            $this->jsonResponse(['success' => false, 'errors' => $errors], 422);
        }

        $result = $this->productsController->store(
            trim((string) $data['name']),
            (float) $data['price'],
            (int) $data['quantityAvailable']
        );

        $this->jsonResponse($result, $result['success'] ? 201 : 400);
    }

    public function update(string $id): void {
        $this->authenticate('Admin');
        $data = $this->getJsonInput();

        $errors = ProductValidator::validate($data);
        if (!empty($errors)) {
            $this->jsonResponse(['success' => false, 'errors' => $errors], 422);
        }

        $result = $this->productsController->update(
            (int) $id,
            trim((string) $data['name']),
            (float) $data['price'],
            (int) $data['quantityAvailable']
        );

        $this->jsonResponse($result, $result['success'] ? 200 : 404);
    }

    public function destroy(string $id): void {
        $this->authenticate('Admin');
        $result = $this->productsController->destroy((int) $id);
        $this->jsonResponse($result, $result['success'] ? 200 : 404);
    }

    public function purchase(string $id): void {
        $user = $this->authenticate();
        $data = $this->getJsonInput();
        $quantity = (int) ($data['quantity'] ?? 0);

        $result = $this->productsController->purchase(
            (int) $id,
            (int) $user['user_id'],
            $quantity
        );

        $this->jsonResponse($result, $result['success'] ? 200 : 400);
    }
}