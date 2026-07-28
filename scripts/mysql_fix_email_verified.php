<?php
// Fix users.email_verified_at '0000-00-00 00:00:00' values to NULL in MySQL
$env = __DIR__ . '/../.env';
$lines = file($env, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$config = [];
foreach ($lines as $l) {
    if (strpos(trim($l),'#')===0) continue;
    if (!str_contains($l,'=')) continue;
    [$k,$v] = explode('=', $l, 2);
    $config[trim($k)] = trim($v);
}
$host = $config['DB_HOST'] ?? '127.0.0.1';
$port = $config['DB_PORT'] ?? '3306';
$dbname = $config['DB_DATABASE'] ?? 'techfix_db';
$user = $config['DB_USERNAME'] ?? 'root';
$pass = $config['DB_PASSWORD'] ?? '';
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $count = $pdo->exec("UPDATE users SET email_verified_at = NULL WHERE email_verified_at = '0000-00-00 00:00:00' OR email_verified_at = '0000-00-00'");
    echo "Updated rows: " . ($count === false ? 0 : $count) . "\n";
} catch (Exception $e) { echo "Error: " . $e->getMessage() . "\n"; }
