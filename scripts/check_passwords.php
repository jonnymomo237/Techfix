<?php
$env = __DIR__ . '/../.env';
if (!file_exists($env)) { echo ".env not found\n"; exit(1); }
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

$default = '12345678';
$admin = 'Admin@TechFix2024';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query('SELECT id,email,password FROM users ORDER BY id ASC');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $email = $r['email'];
        $hash = $r['password'];
        $len = strlen($hash);
        $should = (strtolower($email) === 'admin@techfix.com') ? $admin : $default;
        $ok = password_verify($should, $hash) ? 'OK' : 'FAIL';
        echo sprintf("%3d %-32s len=%3d %s\n", $r['id'], $email, $len, $ok);
    }
} catch (Exception $e) { echo "Error: " . $e->getMessage() . "\n"; }
