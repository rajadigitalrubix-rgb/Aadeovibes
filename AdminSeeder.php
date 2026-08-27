<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

// Define ROOT_PATH - assume this is public_html
define('ROOT_PATH', __DIR__);
define('CONFIG_PATH', ROOT_PATH . '/config');
define('STORAGE_PATH', ROOT_PATH . '/storage');

// Try to read .env first if it exists, otherwise rely on server env
$envFile = ROOT_PATH . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        putenv(trim($key) . "=" . trim($value, " \t\n\r\0\x0B\"'"));
    }
} else {
    putenv('DB_HOST=localhost');
    putenv('DB_PORT=3306');
    putenv('DB_NAME=u406313474_aadeo');
    putenv('DB_USER=u406313474_aadeo');
    putenv('DB_PASS=Aadeovibes1122334455');
    putenv('DB_CHARSET=utf8mb4');
}

require_once ROOT_PATH . '/config/bootstrap.php';
use AadeoVibes\App\Core\Database;

try {
    $db = Database::getInstance();
    echo "Connected to DB!<br>";

    $adminEmail = 'admin@aadeo.digitalrubix.site';
    $password = 'Admin@123';
    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    $existing = $db->query("SELECT id FROM users WHERE email = ?", [$adminEmail])->fetch();

    if ($existing) {
        $db->execute("UPDATE users SET password_hash = ?, role = 'admin', status = 'active' WHERE email = ?", [$hash, $adminEmail]);
        echo "Admin account updated: $adminEmail<br>";
    } else {
        $db->execute(
            "INSERT INTO users (email, password_hash, first_name, last_name, role, status) VALUES (?, ?, ?, ?, ?, ?)",
            [$adminEmail, $hash, 'System', 'Admin', 'admin', 'active']
        );
        echo "Admin account created: $adminEmail<br>";
    }
    
    echo "✅ Admin seeder completed successfully.<br>";
    
    // Auto-delete after running for security
    unlink(__FILE__);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}
