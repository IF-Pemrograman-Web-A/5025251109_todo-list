<?php
$env = [];
if (file_exists(__DIR__ . '/.env')) {
    $env = parse_ini_file(__DIR__ . '/.env');
}

$appEnv = $env['APP_ENV'] ?? getenv('APP_ENV') ?: 'production';
$appDebug = ($env['APP_DEBUG'] ?? getenv('APP_DEBUG') ?: 'false') === 'true';

ini_set('display_errors', $appDebug ? '1' : '0');
error_reporting($appDebug ? E_ALL : 0);

$host = $env['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost';
$user = $env['DB_USER'] ?? getenv('DB_USER') ?: '';
$pass = $env['DB_PASS'] ?? getenv('DB_PASS') ?: '';
$db   = $env['DB_NAME'] ?? getenv('DB_NAME') ?: '';
$apiKey = $env['API_KEY'] ?? getenv('API_KEY') ?: '';

$conn = mysqli_connect($host, $user, $pass, $db);
