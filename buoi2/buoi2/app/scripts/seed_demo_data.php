<?php
require_once __DIR__ . '/../config/database.php';

function createUser($db, $username, $password, $role, $fullname, $email, $phone) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare('INSERT INTO users (username, password, role, fullname, email, phone) VALUES (:username, :password, :role, :fullname, :email, :phone)');
    $stmt->execute([
        ':username' => $username,
        ':password' => $hashedPassword,
        ':role' => $role,
        ':fullname' => $fullname,
        ':email' => $email,
        ':phone' => $phone
    ]);
    return $db->lastInsertId();
}

function createOrder($db, $userId, $data) {
    $db->beginTransaction();
    try {
        // Insert order
        $stmt = $db->prepare('INSERT INTO orders (user_id, payment_method, customer_name, phone, status, final_total, created_at) VALUES (:user_id, :payment_method, :customer_name, :phone, :status, :final_total, :created_at)');
        $stmt->execute([
            ':user_id' => $userId,
            ':payment_method' => $data['payment_method'],
            ':customer_name' => $data['customer_name'],
            ':phone' => $data['phone'],
            ':status' => $data['status'],
            ':final_total' => $data['final_total'],
            ':created_at' => $data['created_at']
        ]);
        $orderId = $db->lastInsertId();

        // Insert order details
        $stmt = $db->prepare('INSERT INTO order_details (order_id, product_id, quantity, price, original_price) VALUES (:order_id, :product_id, :quantity, :price, :original_price)');
        foreach ($data['items'] as $item) {
            $stmt->execute([
                ':order_id' => $orderId,
                ':product_id' => $item['product_id'],
                ':quantity' => $item['quantity'],
                ':price' => $item['price'],
                ':original_price' => $item['original_price']
            ]);
        }

        // Add review if provided
        if (isset($data['review'])) {
            $stmt = $db->prepare('INSERT INTO order_reviews (order_id, rating, comment, created_at) VALUES (:order_id, :rating, :comment, :created_at)');
            $stmt->execute([
                ':order_id' => $orderId,
                ':rating' => $data['review']['rating'],
                ':comment' => $data['review']['comment'],
                ':created_at' => $data['review']['created_at']
            ]);
        }

        $db->commit();
        return $orderId;
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}

function seedDemoData() {
    $db = (new Database())->getConnection();
    if (!$db) {
        echo "DB connection failed\n";
        exit(1);
    }

    try {
        // Create test users
        $users = [
            [
                'username' => 'customer1',
                'password' => 'Customer@123',
                'role' => 'customer',
                'fullname' => 'Nguyen Van A',
                'email' => 'customer1@example.com',
                'phone' => '0987654321'
            ],
            [
                'username' => 'customer2',
                'password' => 'Customer@123',
                'role' => 'customer',
                'fullname' => 'Tran Thi B',
                'email' => 'customer2@example.com',
                'phone' => '0912345678'
            ],
            [
                'username' => 'staff1',
                'password' => 'Staff@123',
                'role' => 'staff',
                'fullname' => 'Le Van C',
                'email' => 'staff1@example.com',
                'phone' => '0909090909'
            ]
        ];

        $userIds = [];
        foreach ($users as $user) {
            $userIds[$user['username']] = createUser(
                $db,
                $user['username'],
                $user['password'],
                $user['role'],
                $user['fullname'],
                $user['email'],
                $user['phone']
            );
            echo "Created user: {$user['username']}\n";
        }

        // Create orders with different statuses and dates
        $orderData = [
            [
                'user_id' => $userIds['customer1'],
                'payment_method' => 'cod',
                'customer_name' => 'Nguyen Van A',
                'phone' => '0987654321',
                'status' => 'completed',
                'final_total' => 65000.00,
                'created_at' => '2025-10-30 10:00:00',
                'items' => [
                    ['product_id' => 1, 'quantity' => 1, 'price' => 35000.00, 'original_price' => 35000.00],
                    ['product_id' => 2, 'quantity' => 1, 'price' => 30000.00, 'original_price' => 30000.00]
                ],
                'review' => [
                    'rating' => 5,
                    'comment' => 'Excellent service and fast delivery!',
                    'created_at' => '2025-10-30 15:00:00'
                ]
            ],
            [
                'user_id' => $userIds['customer1'],
                'payment_method' => 'bank',
                'customer_name' => 'Nguyen Van A',
                'phone' => '0987654321',
                'status' => 'delivering',
                'final_total' => 75000.00,
                'created_at' => '2025-10-31 14:30:00',
                'items' => [
                    ['product_id' => 3, 'quantity' => 3, 'price' => 25000.00, 'original_price' => 25000.00]
                ]
            ],
            [
                'user_id' => $userIds['customer2'],
                'payment_method' => 'cod',
                'customer_name' => 'Tran Thi B',
                'phone' => '0912345678',
                'status' => 'pending',
                'final_total' => 95000.00,
                'created_at' => '2025-11-01 09:15:00',
                'items' => [
                    ['product_id' => 1, 'quantity' => 2, 'price' => 35000.00, 'original_price' => 35000.00],
                    ['product_id' => 3, 'quantity' => 1, 'price' => 25000.00, 'original_price' => 25000.00]
                ]
            ],
            [
                'user_id' => $userIds['customer2'],
                'payment_method' => 'bank',
                'customer_name' => 'Tran Thi B',
                'phone' => '0912345678',
                'status' => 'cancelled',
                'final_total' => 30000.00,
                'created_at' => '2025-10-29 16:45:00',
                'items' => [
                    ['product_id' => 2, 'quantity' => 1, 'price' => 30000.00, 'original_price' => 30000.00]
                ]
            ]
        ];

        foreach ($orderData as $order) {
            $orderId = createOrder($db, $order['user_id'], $order);
            echo "Created order #$orderId with status {$order['status']}\n";
        }

        echo "\nDemo data seeding completed successfully!\n";
        echo "\nTest accounts created:\n";
        foreach ($users as $user) {
            echo "{$user['username']} / {$user['password']} ({$user['role']})\n";
        }

    } catch (Exception $e) {
        echo "Error seeding demo data: " . $e->getMessage() . "\n";
    }
}

if (php_sapi_name() === 'cli') {
    echo "Starting demo data seeding...\n";
    seedDemoData();
}
?>