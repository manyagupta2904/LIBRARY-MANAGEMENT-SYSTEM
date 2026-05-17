<?php
/**
 * AuthController
 * Handles login, logout, and password reset.
 * Library Management System - BCS-651
 */

class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /** GET /login | POST /login */
    public function login(?int $id = null): void {
        // Already logged in → redirect to dashboard
        if (Auth::isLoggedIn()) {
            Auth::redirect('/dashboard');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $error = 'Please enter username and password.';
            } else {
                $result = $this->userModel->verifyLogin($username, $password);

                if (is_array($result)) {
                    Auth::login($result);
                    $this->userModel->auditLog(
                        $result['id'], 'LOGIN', 'user', $result['id'],
                        "User '{$username}' logged in successfully."
                    );
                    // Redirect to originally requested page or dashboard
                    $redirect = $_SESSION['redirect_after_login'] ?? '/dashboard';
                    unset($_SESSION['redirect_after_login']);
                    Auth::redirect($redirect);
                } else {
                    $error = $result; // error string from verifyLogin()
                    $this->userModel->auditLog(
                        null, 'LOGIN_FAILED', 'user', null,
                        "Failed login attempt for username: '$username'"
                    );
                }
            }
        }

        $reason = $_GET['reason'] ?? null;
        require VIEWS_PATH . '/shared/login.php';
    }

    /** GET /logout */
    public function logout(?int $id = null): void {
        $userId = Auth::currentUserId();
        $this->userModel->auditLog($userId, 'LOGOUT', 'user', $userId, 'User logged out.');
        Auth::logout();
        Auth::redirect('/login');
    }
}
