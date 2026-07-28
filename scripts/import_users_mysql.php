<?php
// Imports users CSV into MySQL using credentials from .env
$env = __DIR__ . '/../.env';
if (!file_exists($env)) { echo "Cannot find .env\n"; exit(1); }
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
$csv = __DIR__ . '/users_export.csv';
if (!file_exists($csv)) { echo "CSV not found: $csv\n"; exit(1); }
try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (Exception $e) {
    echo "MySQL connection failed: " . $e->getMessage() . "\n";
    exit(1);
}
$fh = fopen($csv,'r');
$headers = fgetcsv($fh);
$insertCols = ['id','name','email','email_verified_at','password','remember_token','role','phone','is_verified','is_suspended','created_at','updated_at'];
// Prepare insert with columns that exist in headers
$cols = array_intersect($insertCols, $headers);
$placeholders = implode(',', array_map(fn($c)=>':'.$c, $cols));
$sql = "INSERT INTO users (" . implode(',', $cols) . ") VALUES ($placeholders)";
$inserted = 0;
$skipped = 0;
$checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
$insStmt = $pdo->prepare($sql);
while ($row = fgetcsv($fh)) {
    $data = array_combine($headers, $row);
    // skip if email exists
    $email = $data['email'] ?? null;
    if (!$email) { $skipped++; continue; }
    $checkStmt->execute(['email' => $email]);
    if ($checkStmt->fetch()) { $skipped++; continue; }
    $params = [];
    foreach ($cols as $c) { $params[':'.$c] = $data[$c] ?? null; }
    try { $insStmt->execute($params); $inserted++; } catch(Exception $e) { echo "Insert error: " . $e->getMessage() . "\n"; }
}
fclose($fh);
echo "Inserted: $inserted, Skipped: $skipped\n";
