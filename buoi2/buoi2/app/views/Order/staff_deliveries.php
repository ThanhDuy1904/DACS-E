<?php
if (!isset($_SESSION['user_id']) || (!in_array($_SESSION['role'], ['admin', 'employee']))) {
    header("Location: /buoi2/User/login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn giao hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .delivery-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            padding: 20px;
            transition: transform 0.2s;
        }
        .delivery-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: 600;
        }
        .status-pending { background-color: #ffeeba; color: #856404; }
        .status-preparing { background-color: #b8daff; color: #004085; }
        .status-delivering { background-color: #c3e6cb; color: #155724; }
        .status-completed { background-color: #d4edda; color: #155724; }
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px;
            border-radius: 5px;
            background: #28a745;
            color: white;
            display: none;
            z-index: 1000;
            animation: slideIn 0.5s ease-out;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }
        .new-order-alert {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <?php include 'app/views/shares/header.php'; ?>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Quản lý đơn giao hàng</h2>
            <span id="newOrdersCount" class="badge bg-danger"></span>
        </div>

        <div id="deliveryList">
            <?php foreach ($orders as $order): ?>
                <div class="delivery-card" data-order-id="<?php echo $order['id']; ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5>Đơn hàng #<?php echo $order['id']; ?></h5>
                            <p class="mb-2">
                                <strong>Thời gian đặt:</strong> 
                                <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                            </p>
                        </div>
                        <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                            <?php 
                            $status_text = [
                                'pending' => 'Chờ xác nhận',
                                'preparing' => 'Đang chuẩn bị',
                                'delivering' => 'Đang giao',
                                'completed' => 'Đã giao'
                            ];
                            echo $status_text[$order['status']] ?? $order['status'];
                            ?>
                        </span>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p><strong>Khách hàng:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                            <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                            <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</p>
                            <p><strong>Phương thức thanh toán:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                            <?php if (!empty($order['delivery_note'])): ?>
                                <p><strong>Ghi chú:</strong> <?php echo htmlspecialchars($order['delivery_note']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <?php if ($order['status'] === 'pending'): ?>
                            <button class="btn btn-primary" onclick="updateStatus(<?php echo $order['id']; ?>, 'preparing')">
                                Nhận đơn
                            </button>
                        <?php elseif ($order['status'] === 'preparing'): ?>
                            <button class="btn btn-info text-white" onclick="updateStatus(<?php echo $order['id']; ?>, 'delivering')">
                                Bắt đầu giao
                            </button>
                        <?php elseif ($order['status'] === 'delivering'): ?>
                            <button class="btn btn-success" onclick="updateStatus(<?php echo $order['id']; ?>, 'completed')">
                                Xác nhận đã giao
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (empty($orders)): ?>
                <div class="alert alert-info">
                    Không có đơn hàng nào cần xử lý.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="notification" class="notification"></div>

    <?php include 'app/views/shares/footer.php'; ?>

    <script>
    let lastOrderCount = <?php echo count($orders); ?>;

    function updateStatus(orderId, newStatus) {
        if (!confirm('Bạn chắc chắn muốn cập nhật trạng thái đơn hàng?')) {
            return;
        }

        fetch('/buoi2/Order/updateOrderStatus', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `order_id=${orderId}&status=${newStatus}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Cập nhật trạng thái thành công!');
                setTimeout(() => location.reload(), 1000);
            } else {
                alert('Có lỗi xảy ra: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi cập nhật trạng thái');
        });
    }

    function showNotification(message) {
        const notification = document.getElementById('notification');
        notification.textContent = message;
        notification.style.display = 'block';
        setTimeout(() => {
            notification.style.display = 'none';
        }, 3000);
    }

    function checkNewOrders() {
        fetch('/buoi2/Order/getNewOrdersCount')
        .then(response => response.json())
        .then(data => {
            if (data.count > lastOrderCount) {
                const newOrders = data.count - lastOrderCount;
                document.getElementById('newOrdersCount').textContent = `${newOrders} đơn hàng mới!`;
                document.getElementById('newOrdersCount').classList.add('new-order-alert');
                showNotification('Có đơn hàng mới!');
            }
            lastOrderCount = data.count;
        });
    }

    // Kiểm tra đơn hàng mới mỗi 30 giây
    setInterval(checkNewOrders, 30000);
    </script>
</body>
</html>