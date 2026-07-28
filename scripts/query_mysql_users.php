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
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query('SELECT id,name,email,created_at FROM users ORDER BY id DESC LIMIT 20');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($rows, JSON_PRETTY_PRINT);
} catch (Exception $e) { echo "Error: " . $e->getMessage() . "\n"; }
