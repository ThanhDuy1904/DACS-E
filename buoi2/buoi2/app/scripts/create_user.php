<?php
// Usage: php create_user.php username password role
require_once __DIR__ . '/../config/database.php';

if ($argc < 4) {
    echo "Usage: php create_user.php <username> <password> <role>\n";
    exit(1);
}

$username = $argv[1];
$password = $argv[2];
$role = $argv[3];

$db = (new Database())->getConnection();
if (!$db) {
    echo "Could not connect to database. Check app/config/database.php\n";
    exit(1);
}

$hash = password_hash($password, PASSWORD_BCRYPT);

// Check if username exists
$stmt = $db->prepare('SELECT id FROM users WHERE username = :username');
$stmt->bindParam(':username', $username);
$stmt->execute();
if ($stmt->fetch()) {
    echo "Username already exists.\n";
    exit(1);
}

$stmt = $db->prepare('INSERT INTO users (username, password, role, created_at) VALUES (:username, :password, :role, NOW())');
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $hash);
$stmt->bindParam(':role', $role);

if ($stmt->execute()) {
    echo "User created: $username\n";
    echo "id=" . $db->lastInsertId() . "\n";
} else {
    echo "Failed to create user.\n";
}
?>