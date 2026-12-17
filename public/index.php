<?php
declare(strict_types=1);

/**
 * ONLINE SCHOOL ALUMNI MANAGEMENT SYSTEM
 * Front Controller (`public/index.php`)
 * Project Owner: NSHIMIYIMANA PATRICK (Reg No: 224005486, Project No: 85)
 */

define('BASE_PATH', dirname(__DIR__));

// If invoked via PHP built-in web server (`php -S 0.0.0.0:8000 -t public public/index.php`),
// serve static asset files directly when they exist inside `public/`.
if (PHP_SAPI === 'cli-server') {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $staticFile = __DIR__ . $reqPath;
    if ($reqPath !== '/' && is_file($staticFile)) {
        return false;
    }
}

// 1. Load helper modules
require_once BASE_PATH . '/app/helpers/response.php';
require_once BASE_PATH . '/app/helpers/csrf.php';
require_once BASE_PATH . '/app/helpers/validation.php';
require_once BASE_PATH . '/app/helpers/auth.php';

// 2. Load `.env` configuration
load_env_file(BASE_PATH . '/.env');

// 3. Configure timezone & error reporting (never expose raw stack traces to end users)
date_default_timezone_set((string) app_config('timezone', 'Africa/Kigali'));
$debugMode = (bool) app_config('debug', false);
error_reporting(E_ALL);
ini_set('display_errors', $debugMode ? '1' : '0');

// 4. Register PSR-4 style autoloader for `App\*` namespace
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $parts = explode('\\', $relative);
    $className = array_pop($parts);
    $subDir = implode('/', array_map('strtolower', $parts));

    $file = BASE_PATH . '/app/' . ($subDir !== '' ? $subDir . '/' : '') . $className . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

// 5. Centralized Exception & Error Handling
set_exception_handler(static function (\Throwable $e) use ($debugMode): void {
    log_system_error(sprintf('%s: %s in %s:%d', get_class($e), $e->getMessage(), $e->getFile(), $e->getLine()));
    http_response_code(500);

    if (is_ajax_request()) {
        json_response([
            'success' => false,
            'message' => $debugMode ? $e->getMessage() : 'An unexpected server error occurred. Please try again later.',
        ], 500);
    }

    $errorDetail = $debugMode ? $e->getMessage() : null;
    $errView = BASE_PATH . '/app/views/public/error_500.php';
    if (is_file($errView)) {
        require $errView;
    } else {
        echo '<h1>500 - Service Temporarily Unavailable</h1><p>Please try again shortly.</p>';
    }
    exit;
});


header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

// 7. Start secure session
init_secure_session();

// 8. Initialize Router, load routes, and dispatch request
$router = new \App\Core\Router();
require BASE_PATH . '/routes/web.php';

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
