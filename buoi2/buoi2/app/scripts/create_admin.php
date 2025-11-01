<?php
// Usage: php create_admin.php username password
require_once __DIR__ . '/../config/database.php';

if ($argc < 3) {
    echo "Usage: php create_admin.php <username> <password>\n";
    exit(1);
}

$username = $argv[1];
$password = $argv[2];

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
    echo "Username already exists. Update its password or choose another username.\n";
    exit(1);
}

$stmt = $db->prepare('INSERT INTO users (username, password, role, created_at) VALUES (:username, :password, :role, NOW())');
$role = 'admin';
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $hash);
$stmt->bindParam(':role', $role);

if ($stmt->execute()) {
    echo "Admin user created: $username\n";
} else {
    echo "Failed to create user.\n";
}
?>