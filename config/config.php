<?php
/**
 * Application Configuration
 * Library Management System - BCS-651
 */

// Load .env file if present
$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $_ENV[$key] = $value;
        putenv("$key=$value");
    }
}

// ── Application ──────────────────────────────────────────────
define('APP_NAME',    $_ENV['APP_NAME']    ?? 'Library Management System');
define('APP_URL',     $_ENV['APP_URL']     ?? 'http://localhost/lms/public');
define('APP_VERSION', '1.0.0');
define('APP_ENV',     $_ENV['APP_ENV']     ?? 'production');

// ── Paths ─────────────────────────────────────────────────────
define('ROOT_PATH',    dirname(__DIR__));
define('PUBLIC_PATH',  ROOT_PATH . '/public');
define('VIEWS_PATH',   ROOT_PATH . '/src/views');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// ── Session ───────────────────────────────────────────────────
define('SESSION_TIMEOUT', (int)($_ENV['SESSION_TIMEOUT'] ?? 1800)); // 30 min

// ── Library Rules ─────────────────────────────────────────────
define('LOAN_PERIOD_DAYS',      (int)($_ENV['LOAN_PERIOD_DAYS']      ?? 14));
define('FINE_PER_DAY',          (float)($_ENV['FINE_PER_DAY']        ?? 1.00));
define('MAX_BOOKS_PER_MEMBER',  (int)($_ENV['MAX_BOOKS_PER_MEMBER']  ?? 3));
define('MAX_RENEWALS',          (int)($_ENV['MAX_RENEWALS']          ?? 1));
define('ACCOUNT_LOCK_ATTEMPTS', (int)($_ENV['ACCOUNT_LOCK_ATTEMPTS'] ?? 5));
define('ACCOUNT_LOCK_MINUTES',  (int)($_ENV['ACCOUNT_LOCK_MINUTES']  ?? 30));
define('REMINDER_DAYS_BEFORE',  (int)($_ENV['REMINDER_DAYS_BEFORE']  ?? 2));

// ── Email (SMTP) ──────────────────────────────────────────────
define('MAIL_HOST',     $_ENV['MAIL_HOST']     ?? 'smtp.gmail.com');
define('MAIL_PORT',     (int)($_ENV['MAIL_PORT'] ?? 587));
define('MAIL_USERNAME', $_ENV['MAIL_USERNAME'] ?? '');
define('MAIL_PASSWORD', $_ENV['MAIL_PASSWORD'] ?? '');
define('MAIL_FROM',     $_ENV['MAIL_FROM']     ?? 'library@institution.ac.in');
define('MAIL_FROM_NAME',$_ENV['MAIL_FROM_NAME']?? APP_NAME);

// ── Security ──────────────────────────────────────────────────
define('BCRYPT_ROUNDS', 10);

// ── Roles ─────────────────────────────────────────────────────
define('ROLE_ADMIN',     'admin');
define('ROLE_LIBRARIAN', 'librarian');
define('ROLE_MEMBER',    'member');

// ── Timezone ──────────────────────────────────────────────────
date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'Asia/Kolkata');

// ── Error Reporting ───────────────────────────────────────────
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', ROOT_PATH . '/logs/error.log');
}
