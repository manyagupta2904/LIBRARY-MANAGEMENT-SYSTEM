<?php
/**
 * Application Entry Point & Front Controller
 * Library Management System - BCS-651
 */

declare(strict_types=1);

// Bootstrap
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/src/middleware/Auth.php';

// Autoload all classes from src/
spl_autoload_register(function (string $class): void {
    $dirs = [
        ROOT_PATH . '/src/controllers/',
        ROOT_PATH . '/src/models/',
        ROOT_PATH . '/src/middleware/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Start session securely
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_TIMEOUT,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Session timeout check
Auth::checkSessionTimeout();

// ── Simple Router ─────────────────────────────────────────────
$requestUri  = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$scriptName  = trim(dirname($_SERVER['SCRIPT_NAME']), '/');
$route       = trim(str_replace($scriptName, '', $requestUri), '/');
$method      = $_SERVER['REQUEST_METHOD'];

// Split route into parts
$parts      = explode('/', $route ?: 'dashboard');
$controller = strtolower($parts[0] ?? 'dashboard');
$action     = strtolower($parts[1] ?? 'index');
$id         = isset($parts[2]) ? (int)$parts[2] : null;

// Route → Controller map
$routes = [
    ''          => ['AuthController',        'login'],
    'login'     => ['AuthController',        'login'],
    'logout'    => ['AuthController',        'logout'],
    'dashboard' => ['DashboardController',   'index'],
    'books'     => ['BookController',        $action],
    'members'   => ['MemberController',      $action],
    'issues'    => ['TransactionController', $action],
    'returns'   => ['TransactionController', 'processReturn'],
    'fines'     => ['FineController',        $action],
    'reports'   => ['ReportController',      $action],
    'settings'  => ['SettingsController',    $action],
    'profile'   => ['ProfileController',     $action],
];

if (isset($routes[$controller])) {
    [$controllerClass, $actionMethod] = $routes[$controller];
    if (class_exists($controllerClass) && method_exists($controllerClass, $actionMethod)) {
        (new $controllerClass())->$actionMethod($id);
    } else {
        http_response_code(404);
        require VIEWS_PATH . '/shared/404.php';
    }
} else {
    http_response_code(404);
    require VIEWS_PATH . '/shared/404.php';
}
