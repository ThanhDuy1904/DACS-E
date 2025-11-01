<?php
require_once __DIR__ . '/../config/database.php';

function resetDatabase() {
    $db = (new Database())->getConnection();
    if (!$db) {
        echo "DB connection failed\n";
        exit(1);
    }

    try {
        $db->beginTransaction();

        // Disable foreign key checks temporarily
        $db->exec('SET FOREIGN_KEY_CHECKS = 0');

        // Truncate all related tables
        $tables = [
            'order_notifications',
            'order_reviews',
            'order_details',
            'orders',
            'users'
        ];

        foreach ($tables as $table) {
            $db->exec("TRUNCATE TABLE $table");
            echo "Truncated table: $table\n";
        }

        // Re-enable foreign key checks
        $db->exec('SET FOREIGN_KEY_CHECKS = 1');

        $db->commit();
        echo "Database reset successful!\n";

        // Create default admin user
        require_once __DIR__ . '/create_admin.php';
        echo "Default admin user created.\n";

        return true;
    } catch (Exception $e) {
        $db->rollBack();
        echo "Error resetting database: " . $e->getMessage() . "\n";
        return false;
    }
}

if (php_sapi_name() === 'cli') {
    echo "Starting database reset...\n";
    resetDatabase();
}
?>