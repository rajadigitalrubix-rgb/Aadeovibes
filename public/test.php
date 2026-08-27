<?php
// Quick test file - DELETE AFTER DEBUGGING
echo "<h1>PHP is working!</h1>";
echo "<p>PHP version: " . phpversion() . "</p>";
echo "<p>Server: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'unknown') . "</p>";

// Check if .env exists and DB can connect
$envFile = dirname(__DIR__) . '/.env';
echo "<p>.env file exists at parent: " . (file_exists($envFile) ? 'YES' : 'NO') . "</p>";

$envFile2 = __DIR__ . '/../.env';
echo "<p>.env file exists (alt path): " . (file_exists($envFile2) ? 'YES' : 'NO') . "</p>";

// List parent directory
$parentDir = dirname(__DIR__);
echo "<p>ROOT_PATH would be: $parentDir</p>";
$files = scandir($parentDir);
echo "<p>Files in ROOT_PATH: " . implode(', ', $files) . "</p>";
