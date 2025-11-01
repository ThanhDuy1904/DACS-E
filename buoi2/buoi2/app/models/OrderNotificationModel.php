<?php
class OrderNotificationModel {
    private $conn;
    private $table_name = "order_notifications";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createNotification($order_id, $user_id, $message) {
        $query = "INSERT INTO " . $this->table_name . " (order_id, user_id, message) 
                 VALUES (:order_id, :user_id, :message)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":order_id", $order_id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":message", $message);

        return $stmt->execute();
    }

    public function getUserNotifications($user_id) {
        $query = "SELECT n.*, o.customer_name, o.status 
                 FROM " . $this->table_name . " n
                 JOIN orders o ON n.order_id = o.id
                 WHERE n.user_id = :user_id 
                 ORDER BY n.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsRead($notification_id) {
        $query = "UPDATE " . $this->table_name . " 
                 SET is_read = true 
                 WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $notification_id);
        
        return $stmt->execute();
    }

    public function getUnreadCount($user_id) {
        $query = "SELECT COUNT(*) FROM " . $this->table_name . " 
                 WHERE user_id = :user_id AND is_read = false";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        
        return $stmt->fetchColumn();
    }
}