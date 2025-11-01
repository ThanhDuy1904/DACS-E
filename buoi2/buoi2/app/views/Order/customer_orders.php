<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /buoi2/User/login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .order-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            padding: 20px;
        }
        .order-header {
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 15px;
            padding-bottom: 15px;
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
        .review-form {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #dee2e6;
        }
        .star-rating {
            direction: rtl;
            display: inline-block;
        }
        .star-rating input[type="radio"] {
            display: none;
        }
        .star-rating label {
            color: #bbb;
            cursor: pointer;
            font-size: 24px;
            padding: 0 2px;
        }
        .star-rating label:before {
            content: "\2605";
        }
        .star-rating input[type="radio"]:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #f8ce0b;
        }
    </style>
</head>
<body>
    <?php include 'app/views/shares/header.php'; ?>

    <div class="container py-5">
        <h2 class="mb-4">Đơn hàng của tôi</h2>

        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Đơn hàng #<?php echo $order['id']; ?></h5>
                        <small class="text-muted">
                            Ngày đặt: <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                        </small>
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

                <div class="order-details">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Tên người nhận:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                            <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                            <?php if (!empty($order['delivery_address'])): ?>
                                <p><strong>Địa chỉ giao hàng:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Phương thức thanh toán:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                            <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</p>
                        </div>
                    </div>

                    <?php if ($order['status'] === 'completed' && empty($order['review'])): ?>
                        <div class="review-form">
                            <h6>Đánh giá đơn hàng</h6>
                            <form onsubmit="submitReview(event, <?php echo $order['id']; ?>)">
                                <div class="star-rating mb-3">
                                    <?php for($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $order['id']; ?>-<?php echo $i; ?>"/>
                                        <label for="star<?php echo $order['id']; ?>-<?php echo $i; ?>"></label>
                                    <?php endfor; ?>
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" name="comment" placeholder="Nhận xét của bạn (không bắt buộc)" rows="3"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                            </form>
                        </div>
                    <?php elseif (!empty($order['review'])): ?>
                        <div class="mt-3">
                            <h6>Đánh giá của bạn</h6>
                            <div class="d-flex align-items-center">
                                <div class="star-rating" style="pointer-events: none;">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <span style="color: <?php echo $i <= $order['review']['rating'] ? '#f8ce0b' : '#bbb'; ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                                <?php if (!empty($order['review']['comment'])): ?>
                                    <p class="ms-3 mb-0"><?php echo htmlspecialchars($order['review']['comment']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($orders)): ?>
            <div class="alert alert-info">
                Bạn chưa có đơn hàng nào.
            </div>
        <?php endif; ?>
    </div>

    <?php include 'app/views/shares/footer.php'; ?>

    <script>
    function submitReview(event, orderId) {
        event.preventDefault();
        const form = event.target;
        const rating = form.querySelector('input[name="rating"]:checked')?.value;
        const comment = form.querySelector('textarea[name="comment"]').value;

        if (!rating) {
            alert('Vui lòng chọn số sao đánh giá');
            return;
        }

        fetch('/buoi2/Order/addReview', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `order_id=${orderId}&rating=${rating}&comment=${encodeURIComponent(comment)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cảm ơn bạn đã đánh giá!');
                location.reload();
            } else {
                alert('Có lỗi xảy ra: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi gửi đánh giá');
        });
    }
    </script>
</body>
</html>