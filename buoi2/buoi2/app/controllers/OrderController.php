<?php
require_once('app/models/OrderModel.php');
require_once('app/models/OrderReviewModel.php');
require_once('app/models/OrderNotificationModel.php');

class OrderController {
    private $orderModel;
    private $reviewModel;
    private $notificationModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
        $this->reviewModel = new OrderReviewModel($this->db);
        $this->notificationModel = new OrderNotificationModel($this->db);
    }

    public function customerOrders() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /buoi2/User/login');
            exit();
        }
        $user_id = $_SESSION['user_id'];
        $orders = $this->orderModel->getCustomerOrders($user_id);
        include 'app/views/Order/customer_orders.php';
    }

    public function staffDeliveries() {
        session_start();
        // Allow admin or employee roles to access staff deliveries
        if (!isset($_SESSION['user_id']) || (!in_array($_SESSION['role'], ['admin', 'employee']))) {
            header('Location: /buoi2/User/login');
            exit();
        }
        $orders = $this->orderModel->getPendingOrders();
        include 'app/views/Order/staff_deliveries.php';
    }

    public function updateOrderStatus() {
        session_start();
        if (!isset($_SESSION['user_id']) || (!in_array($_SESSION['role'], ['admin', 'employee']))) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit();
        }

        $order_id = $_POST['order_id'] ?? null;
        $status = $_POST['status'] ?? null;

        if (!$order_id || !$status) {
            echo json_encode(['success' => false, 'message' => 'Missing parameters']);
            exit();
        }

        try {
            $this->db->beginTransaction();

            // Cập nhật trạng thái đơn hàng
            $success = $this->orderModel->updateStatus($order_id, $status);

            if ($success) {
                // Lấy thông tin đơn hàng
                $order = $this->orderModel->getOrderById($order_id);
                
                // Tạo thông báo cho khách hàng
                $message = $this->getStatusMessage($status);
                $this->notificationModel->createNotification(
                    $order_id,
                    $order['user_id'],
                    $message
                );

                $this->db->commit();
                echo json_encode(['success' => true, 'message' => 'Updated successfully']);
            } else {
                throw new Exception("Failed to update order status");
            }
        } catch (Exception $e) {
            $this->db->rollBack();
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function addReview() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Please login first']);
            exit();
        }

        $order_id = $_POST['order_id'] ?? null;
        $rating = $_POST['rating'] ?? null;
        $comment = $_POST['comment'] ?? '';

        if (!$order_id || !$rating) {
            echo json_encode(['success' => false, 'message' => 'Missing parameters']);
            exit();
        }

        $success = $this->reviewModel->addReview(
            $order_id,
            $_SESSION['user_id'],
            $rating,
            $comment
        );

        echo json_encode(['success' => $success]);
    }

    private function getStatusMessage($status) {
        switch ($status) {
            case 'preparing':
                return 'Đơn hàng của bạn đang được chuẩn bị';
            case 'delivering':
                return 'Đơn hàng đang được giao đến bạn';
            case 'completed':
                return 'Đơn hàng đã giao thành công';
            default:
                return 'Trạng thái đơn hàng đã được cập nhật: ' . $status;
        }
    }
}