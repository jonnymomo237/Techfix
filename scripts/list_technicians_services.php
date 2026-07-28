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
    $sql = "SELECT u.id,u.name,u.email,u.is_verified,u.is_suspended,u.is_blocked,
            (SELECT COUNT(*) FROM services s WHERE s.technician_id = u.id) AS services_count,
            (SELECT COUNT(*) FROM services s WHERE s.technician_id = u.id AND s.is_active = 1) AS active_services
            FROM users u WHERE u.role = 'technician' ORDER BY u.id ASC";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        printf("%3d %-25s ver=%d susp=%d blk=%d services=%2d active=%2d\n", $r['id'], $r['email'], $r['is_verified'], $r['is_suspended'], $r['is_blocked'], $r['services_count'], $r['active_services']);
    }
} catch (Exception $e) { echo "Error: " . $e->getMessage() . "\n"; }
