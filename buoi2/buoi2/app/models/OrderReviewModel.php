<?php
class OrderReviewModel {
    private $conn;
    private $table_name = "order_reviews";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function addReview($order_id, $user_id, $rating, $comment) {
        $query = "INSERT INTO " . $this->table_name . " (order_id, user_id, rating, comment) 
                 VALUES (:order_id, :user_id, :rating, :comment)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":order_id", $order_id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":rating", $rating);
        $stmt->bindParam(":comment", $comment);

        return $stmt->execute();
    }

    public function getOrderReviews($order_id) {
        $query = "SELECT r.*, u.username FROM " . $this->table_name . " r 
                 JOIN users u ON r.user_id = u.id 
                 WHERE r.order_id = :order_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":order_id", $order_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}