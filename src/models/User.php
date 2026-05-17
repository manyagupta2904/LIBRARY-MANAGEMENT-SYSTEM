<?php
/**
 * User Model
 * Handles authentication-related DB operations.
 * Library Management System - BCS-651
 */

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByUsername(string $username): array|false {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function findByEmail(string $email): array|false {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Verify login credentials. (FR-01, FR-02)
     * Returns the user array on success, or an error string.
     */
    public function verifyLogin(string $username, string $password): array|string {
        $user = $this->findByUsername($username);

        if (!$user) {
            return 'Invalid username or password.';
        }

        // Check if account is locked (FR-04)
        if ($user['locked_until'] && new DateTime() < new DateTime($user['locked_until'])) {
            return 'Account locked. Try again after ' . $user['locked_until'];
        }

        if (!$user['is_active']) {
            return 'Your account has been deactivated. Contact admin.';
        }

        if (!password_verify($password, $user['password'])) {
            $this->recordFailedAttempt($user['id'], $user['failed_attempts']);
            return 'Invalid username or password.';
        }

        // Successful login — reset failed attempts, update last_login
        $this->db->prepare(
            'UPDATE users SET failed_attempts = 0, locked_until = NULL, last_login = NOW() WHERE id = ?'
        )->execute([$user['id']]);

        return $user;
    }

    /** Record a failed login attempt; lock after threshold. (FR-04) */
    private function recordFailedAttempt(int $userId, int $currentAttempts): void {
        $newAttempts = $currentAttempts + 1;
        $lockedUntil = null;

        if ($newAttempts >= ACCOUNT_LOCK_ATTEMPTS) {
            $lockedUntil = date('Y-m-d H:i:s', strtotime('+' . ACCOUNT_LOCK_MINUTES . ' minutes'));
        }

        $this->db->prepare(
            'UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?'
        )->execute([$newAttempts, $lockedUntil, $userId]);
    }

    /** Create a new user account. */
    public function create(array $data): int {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_ROUNDS]);
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$data['username'], $data['email'], $hash, $data['role'] ?? ROLE_MEMBER]);
        return (int)$this->db->lastInsertId();
    }

    public function updateLastLogin(int $id): void {
        $this->db->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$id]);
    }

    /** Log an action to audit_logs. (FR-06) */
    public function auditLog(
        ?int $userId,
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $description = null
    ): void {
        $this->db->prepare(
            'INSERT INTO audit_logs (user_id, action, entity_type, entity_id, description, ip_address, user_agent)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $userId,
            $action,
            $entityType,
            $entityId,
            $description,
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);
    }
}
