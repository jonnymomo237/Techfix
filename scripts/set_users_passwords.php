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

// Passwords to set
$defaultPassword = '12345678';
$adminPassword = 'Admin@TechFix2024';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query('SELECT id,email FROM users');
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $count = 0;
    foreach ($users as $u) {
        $email = strtolower($u['email'] ?? '');
        $plain = ($email === 'admin@techfix.com') ? $adminPassword : $defaultPassword;
        $hash = password_hash($plain, PASSWORD_BCRYPT);
        $upd = $pdo->prepare('UPDATE users SET password = :pwd WHERE id = :id');
        $upd->execute([':pwd'=>$hash, ':id'=>$u['id']]);
        $count++;
    }
    echo "Updated passwords for $count users.\n";
    echo "Default password: $defaultPassword (all non-admin users)\n";
    echo "Admin (admin@techfix.com) password: $adminPassword\n";
} catch (Exception $e) { echo "Error: " . $e->getMessage() . "\n"; }
