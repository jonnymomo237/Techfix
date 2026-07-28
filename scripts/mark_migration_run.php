<?php
// Mark a migration as run in MySQL migrations table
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
$migration = $argv[1] ?? null;
if (!$migration) { echo "Usage: php mark_migration_run.php <migration_name>\n"; exit(1); }
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query('SELECT MAX(batch) as b FROM migrations');
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $batch = ($row && $row['b']) ? $row['b'] + 1 : 1;
    $check = $pdo->prepare('SELECT * FROM migrations WHERE migration = :m');
    $check->execute(['m'=>$migration]);
    if ($check->fetch()) { echo "Migration already recorded: $migration\n"; exit(0); }
    $ins = $pdo->prepare('INSERT INTO migrations (migration, batch) VALUES (:m, :b)');
    $ins->execute(['m'=>$migration, 'b'=>$batch]);
    echo "Marked migration $migration as run (batch $batch)\n";
} catch (Exception $e) { echo "Error: " . $e->getMessage() . "\n"; }
