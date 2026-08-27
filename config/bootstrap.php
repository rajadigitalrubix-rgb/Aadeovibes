<?php
/**
 * Application Bootstrap
 *
 * Initializes environment, error handling, autoloading, and session.
 */

declare(strict_types=1);

// ──────────────────────────────────────────
// Load environment variables
// ──────────────────────────────────────────
(function () {
    $envFile = ROOT_PATH . '/.env';
    if (!file_exists($envFile)) {
        // On production, .env must exist
        // In CI/CD, it's created from server config
        return;
    }

    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        if (!str_contains($line, '=')) continue;

        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");

        if (!array_key_exists($key, $_SERVER) && !array_key_exists($key, $_ENV)) {
            putenv("$key=$value");
            $_ENV[$key]    = $value;
            $_SERVER[$key] = $value;
        }
    }
})();

// ──────────────────────────────────────────
// Error handling
// ──────────────────────────────────────────
$isProduction = (getenv('APP_ENV') ?: 'production') === 'production';

if ($isProduction) {
    ini_set('display_errors', '0');
    ini_set('log_errors',     '1');
    ini_set('error_log',      STORAGE_PATH . '/logs/php_error.log');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

// ──────────────────────────────────────────
// Autoloader (simple PSR-4 style)
// ──────────────────────────────────────────
spl_autoload_register(function (string $class): void {
    // Namespace: AadeoVibes\App\Controllers\... → app/Controllers/...
    $prefix = 'AadeoVibes\\App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// ──────────────────────────────────────────
// Session configuration
// ──────────────────────────────────────────
$sessionName   = getenv('SESSION_NAME')     ?: 'aadeo_sess';
$sessionDomain = getenv('SESSION_DOMAIN')   ?: '';
$isSecure      = $isProduction; // HTTPS in production

ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Strict');

session_name($sessionName);
session_set_cookie_params([
    'lifetime' => (int)(getenv('SESSION_LIFETIME') ?: 7200),
    'path'     => '/',
    'domain'   => $sessionDomain,
    'secure'   => $isSecure,
    'httponly' => true,
    'samesite' => 'Strict',
]);

session_start();

// ──────────────────────────────────────────
// Load application constants
// ──────────────────────────────────────────
require_once CONFIG_PATH . '/constants.php';

// ──────────────────────────────────────────
// Timezone
// ──────────────────────────────────────────
date_default_timezone_set('Asia/Kolkata');
