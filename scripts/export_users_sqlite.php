<?php
// Exports users table from SQLite to CSV
$sqlite = __DIR__ . '/../database/database.sqlite';
$out = __DIR__ . '/users_export.csv';
if (!file_exists($sqlite)) { echo "SQLite DB not found: $sqlite\n"; exit(1); }
try {
    $pdo = new PDO('sqlite:' . $sqlite);
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");
    $fh = fopen($out, 'w');
    $first = true;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if ($first) { fputcsv($fh, array_keys($row)); $first = false; }
        fputcsv($fh, array_values($row));
    }
    fclose($fh);
    echo "Exported users to $out\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
