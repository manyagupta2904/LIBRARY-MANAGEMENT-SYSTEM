<?php
/**
 * Authentication & Authorization Middleware
 * Library Management System - BCS-651
 */

class Auth {

    /**
     * Require the user to be logged in.
     * Redirects to login page if not authenticated.
     */
    public static function requireLogin(): void {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            self::redirect('/login');
        }
    }

    /**
     * Require the user to have one of the given roles.
     */
    public static function requireRole(string ...$roles): void {
        self::requireLogin();
        if (!in_array($_SESSION['user_role'] ?? '', $roles, true)) {
            http_response_code(403);
            require VIEWS_PATH . '/shared/403.php';
            exit;
        }
    }

    /**
     * Log in a user and initialise the session.
     */
    public static function login(array $user): void {
        session_regenerate_id(true); // prevent session fixation
        $_SESSION['user_id']       = $user['id'];
        $_SESSION['user_role']     = $user['role'];
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['user_email']    = $user['email'];
        $_SESSION['last_activity'] = time();
    }

    /**
     * Destroy the session (logout).
     */
    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    /**
     * Check session inactivity timeout (NFR-07: 30-minute timeout).
     */
    public static function checkSessionTimeout(): void {
        if (isset($_SESSION['last_activity'])) {
            if ((time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
                self::logout();
                self::redirect('/login?reason=timeout');
            }
        }
        if (isset($_SESSION['user_id'])) {
            $_SESSION['last_activity'] = time();
        }
    }

    public static function isLoggedIn(): bool {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin(): bool {
        return ($_SESSION['user_role'] ?? '') === ROLE_ADMIN;
    }

    public static function isLibrarian(): bool {
        return in_array($_SESSION['user_role'] ?? '', [ROLE_ADMIN, ROLE_LIBRARIAN], true);
    }

    public static function currentUserId(): ?int {
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    }

    public static function currentRole(): ?string {
        return $_SESSION['user_role'] ?? null;
    }

    public static function redirect(string $path): never {
        header('Location: ' . APP_URL . $path);
        exit;
    }
}
