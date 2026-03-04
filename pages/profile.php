<?php
// pages/profile.php

// 1. Bảo mật: Chưa đăng nhập thì đuổi về Login
if (!isset($_SESSION['user_id'])) {
    redirect('index.php?page=login');
}

$user_id = $_SESSION['user_id'];
$db = Database::getInstance()->getConnection();

// 2. Lấy thông tin user
$stmt = $db->prepare("SELECT fullname, email, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 3. Lấy lịch sử đơn hàng (Mới nhất lên đầu)
$stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<div class="page-title">
    <h1>Tài Khoản Của Tôi 👤</h1>
</div>

<div class="container">
    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        
        <div style="flex: 1; min-width: 300px;">
            <div class="cart-container">
                <h3 style="color: var(--primary-color); margin-bottom: 20px;">Thông Tin Cá Nhân</h3>
                
                <div style="text-align: center; margin-bottom: 20px;">
                    <div style="width: 80px; height: 80px; background: #eee; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #888;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Họ và Tên:</label>
                    <input type="text" value="<?php echo escape($user['fullname']); ?>" class="form-control" disabled>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="text" value="<?php echo escape($user['email']); ?>" class="form-control" disabled>
                </div>

                <div class="form-group">
                    <label>Ngày tham gia:</label>
                    <input type="text" value="<?php echo date('d/m/Y', strtotime($user['created_at'])); ?>" class="form-control" disabled>
                </div>
            </div>
        </div>

        <div style="flex: 2; min-width: 300px;">
            <div class="cart-container">
                <h3 style="color: var(--secondary-color); margin-bottom: 20px;">Lịch Sử Đơn Hàng 📦</h3>

                <?php if (count($orders) > 0): ?>
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Mã Đơn</th>
                                <th>Ngày Đặt</th>
                                <th>Tổng Tiền</th>
                                <th>Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td data-label="Mã Đơn">
                                        <strong>#<?php echo $order['id']; ?></strong>
                                    </td>
                                    <td data-label="Ngày Đặt">
                                        <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                                    </td>
                                    <td data-label="Tổng Tiền" style="color: var(--primary-color); font-weight: bold;">
                                        $<?php echo number_format($order['total_amount'], 2); ?>
                                    </td>
                                    <td data-label="Trạng Thái">
                                        <?php 
                                            // Badge trạng thái màu sắc
                                            $status_color = 'gray';
                                            $status_text = 'Chờ xử lý';
                                            
                                            switch($order['order_status']) {
                                                case 'pending': $status_color = '#f39c12'; $status_text = 'Đang chờ'; break;
                                                case 'processing': $status_color = '#3498db'; $status_text = 'Đang đóng gói'; break;
                                                case 'shipped': $status_color = '#9b59b6'; $status_text = 'Đang giao'; break;
                                                case 'delivered': $status_color = '#2ecc71'; $status_text = 'Đã giao'; break;
                                                case 'cancelled': $status_color = '#e74c3c'; $status_text = 'Đã hủy'; break;
                                            }
                                        ?>
                                        <span style="background: <?php echo $status_color; ?>; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 0.85rem;">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #888;">Bạn chưa có đơn hàng nào.</p>
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="index.php?page=products" class="btn-sm btn-update" style="text-decoration: none;">Mua ngay</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>