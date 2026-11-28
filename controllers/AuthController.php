<?php

require_once __DIR__ . '/../models/User.php';

class AuthController {
    private User $userModel;

    public function __construct(PDO $db) {
        $this->userModel = new User($db);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function register(string $name, string $email, string $passcode, string $role = 'User'): array {

    if ($this->userModel->findByEmail($email)) {
            return ['success' => false, 'message' => 'Email is already registered.'];
        }

        $role = in_array($role, ['Admin', 'User'], true) ? $role : 'User';

        $hashedPasscode = password_hash($passcode, PASSWORD_DEFAULT);

        $created = $this->userModel->create($name, $email, $hashedPasscode, $role);

        return $created
            ? ['success' => true, 'message' => 'Registration successful.']
            : ['success' => false, 'message' => 'Registration failed.'];
    }

    public function login(string $email, string $passcode): array {
        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($passcode, $user['passcode'])) {
            return ['success' => false, 'message' => 'Invalid email or password.'];
        }

        session_regenerate_id(true);

        $_SESSION['user_id']   = $user['userID'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        return ['success' => true, 'message' => 'Login successful.', 'role' => $user['role']];
    }

    public function logout(): void {
        $_SESSION = [];

        if (ini_get('session.use_cookies') && !headers_sent()) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}