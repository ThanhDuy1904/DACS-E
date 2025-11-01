<?php
// Usage: php seed_orders.php <username> (will create 2 sample orders for the user)
require_once __DIR__ . '/../config/database.php';

if ($argc < 2) {
    echo "Usage: php seed_orders.php <username>\n";
    exit(1);
}

$username = $argv[1];
$db = (new Database())->getConnection();
if (!$db) {
    echo "DB connection failed\n";
    exit(1);
}

// Find user id
$stmt = $db->prepare('SELECT id FROM users WHERE username = :username');
$stmt->bindParam(':username', $username);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo "User not found: $username\n";
    exit(1);
}
$user_id = $user['id'];

try {
    // Order 1
    $db->beginTransaction();
    $stmt = $db->prepare('INSERT INTO orders (user_id, payment_method, customer_name, phone, status, final_total) VALUES (:user_id, :payment_method, :customer_name, :phone, :status, :final_total)');
    $status = 'pending';
    $final_total = 65000.00;
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindValue(':payment_method', 'cod');
    $stmt->bindValue(':customer_name', 'Nguyen Van A');
    $stmt->bindValue(':phone', '0987654321');
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':final_total', $final_total);
    $stmt->execute();
    $order_id = $db->lastInsertId();

    // Insert order_details
    $stmt = $db->prepare('INSERT INTO order_details (order_id, product_id, quantity, price, original_price) VALUES (:order_id, :product_id, :quantity, :price, :original_price)');
    $stmt->execute([':order_id' => $order_id, ':product_id' => 1, ':quantity' => 1, ':price' => 35000.00, ':original_price' => 35000.00]);
    $stmt->execute([':order_id' => $order_id, ':product_id' => 2, ':quantity' => 1, ':price' => 30000.00, ':original_price' => 30000.00]);

    $db->commit();
    echo "Inserted order $order_id for user $username\n";

    // Order 2
    $db->beginTransaction();
    $stmt = $db->prepare('INSERT INTO orders (user_id, payment_method, customer_name, phone, status, final_total) VALUES (:user_id, :payment_method, :customer_name, :phone, :status, :final_total)');
    $status = 'pending';
    $final_total = 25000.00;
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindValue(':payment_method', 'bank');
    $stmt->bindValue(':customer_name', 'Nguyen Van B');
    $stmt->bindValue(':phone', '0912345678');
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':final_total', $final_total);
    $stmt->execute();
    $order_id = $db->lastInsertId();

    $stmt = $db->prepare('INSERT INTO order_details (order_id, product_id, quantity, price, original_price) VALUES (:order_id, :product_id, :quantity, :price, :original_price)');
    $stmt->execute([':order_id' => $order_id, ':product_id' => 3, ':quantity' => 1, ':price' => 25000.00, ':original_price' => 25000.00]);

    $db->commit();
    echo "Inserted order $order_id for user $username\n";

} catch (Exception $e) {
    $db->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}
?>