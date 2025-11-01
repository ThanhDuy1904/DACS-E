<?php
class OrderModel {
    private $conn;
    private $table_name = "orders";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getCustomerOrders($user_id) {
        $query = "SELECT o.*, r.rating, r.comment as review_comment
                 FROM " . $this->table_name . " o
                 LEFT JOIN order_reviews r ON o.id = r.order_id
                 WHERE o.user_id = :user_id
                 ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($orders as &$order) {
            // Calculate total amount from order_details
            $order['total_amount'] = $this->getTotalAmount($order['id']);

            if (!empty($order['rating'])) {
                $order['review'] = [
                    'rating' => $order['rating'],
                    'comment' => $order['review_comment']
                ];
            } else {
                $order['review'] = null;
            }
            unset($order['rating']);
            unset($order['review_comment']);
        }

        return $orders;
    }

    public function getPendingOrders() {
        $query = "SELECT * FROM " . $this->table_name . "
                 WHERE status IN ('pending', 'preparing', 'delivering')
                 ORDER BY created_at ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($order_id, $status) {
        $query = "UPDATE " . $this->table_name . "
                 SET status = :status
                 WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $order_id);

        return $stmt->execute();
    }

    public function getOrderById($order_id) {
        $query = "SELECT * FROM " . $this->table_name . "
                 WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $order_id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getNewOrdersCount() {
        $query = "SELECT COUNT(*) FROM " . $this->table_name . "
                 WHERE status = 'pending'";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    public function getTotalAmount($order_id) {
        $query = "SELECT SUM(price * quantity) as total
                 FROM order_details
                 WHERE order_id = :order_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":order_id", $order_id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }
}