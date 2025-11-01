<?php
require_once __DIR__ . '/../config/database.php';
$db = (new Database())->getConnection();
if (!$db) {
    echo "DB connection failed\n";
    exit(1);
}
$stmt = $db->query('SELECT COUNT(*) AS c FROM users');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "users=" . ($row['c'] ?? '0') . "\n";
?>