<?php
// admin/order_detail.php
require_once 'check_admin.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = intval($_GET['id']);
$db = Database::getInstance()->getConnection();
$msg = '';

// --- XỬ LÝ CẬP NHẬT TRẠNG THÁI (POST) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_status = $_POST['order_status'];
    $payment_status = $_POST['payment_status'];
    
    // Nếu hủy đơn -> Cần cộng lại tồn kho (Advanced logic - Làm sau hoặc làm luôn nếu muốn xịn)
    // Ở Sprint này ta tập trung update status trước
    
    $stmt = $db->prepare("UPDATE orders SET order_status = ?, payment_status = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $payment_status, $order_id])) {
        $msg = "Cập nhật trạng thái thành công!";
    }
}

// 1. Lấy thông tin đơn hàng + Người dùng
$sql_order = "SELECT o.*, u.fullname, u.email 
              FROM orders o 
              JOIN users u ON o.user_id = u.id 
              WHERE o.id = ?";
$stmt = $db->prepare($sql_order);
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) die("Không tìm thấy đơn hàng!");

// 2. Lấy chi tiết sản phẩm trong đơn
$sql_items = "SELECT od.*, p.name, p.image_url 
              FROM order_details od 
              JOIN products p ON od.product_id = p.id 
              WHERE od.order_id = ?";
$stmt = $db->prepare($sql_items);
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi Tiết Đơn Hàng #<?php echo $order_id; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .container { max-width: 1000px; padding: 30px 20px; }
        .order-box { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .info-row { display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding: 10px 0; }
        .info-row:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #555; }
    </style>
</head>
<body style="background: #f4f6f7;">

    <div class="container">
        <a href="orders.php" style="text-decoration: none; color: #666; margin-bottom: 20px; display: inline-block;">
            ← Quay lại danh sách
        </a>

        <?php if($msg): ?>
            <div class="alert alert-success"><?php echo $msg; ?></div>
        <?php endif; ?>

        <h2 style="margin-bottom: 20px; color: #2c3e50;">Đơn Hàng #<?php echo $order_id; ?></h2>

        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            
            <div style="flex: 2; min-width: 300px;">
                <div class="order-box">
                    <h3 style="border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">Sản Phẩm Đã Mua</h3>
                    <table style="width: 100%; border-collapse: collapse;">
                        <?php foreach($items as $item): ?>
                            <tr style="border-bottom: 1px dashed #eee;">
                                <td style="padding: 10px 0;">
                                    <?php $img = !empty($item['image_url']) ? "../assets/images/".$item['image_url'] : "https://placehold.co/50"; ?>
                                    <img src="<?php echo $img; ?>" style="width: 50px; height: 50px; object-fit: cover; vertical-align: middle; margin-right: 10px;">
                                    <?php echo escape($item['name']); ?>
                                </td>
                                <td style="text-align: right;">x<?php echo $item['quantity']; ?></td>
                                <td style="text-align: right; font-weight: bold;">$<?php echo number_format($item['unit_price'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="2" style="text-align: right; padding-top: 15px; font-weight: bold;">Tổng cộng:</td>
                            <td style="text-align: right; padding-top: 15px; font-size: 1.2rem; color: #c0392b;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                        </tr>
                    </table>
                </div>

                <div class="order-box">
                    <h3 style="border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">Thông Tin Giao Hàng</h3>
                    <div class="info-row">
                        <span class="label">Người nhận:</span>
                        <span><?php echo escape($order['fullname']); ?> (<?php echo escape($order['email']); ?>)</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Địa chỉ:</span>
                        <span><?php echo nl2br(escape($order['shipping_address'])); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Ngày đặt:</span>
                        <span><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <div style="flex: 1; min-width: 250px;">
                <div class="order-box" style="background: #e8f6f3; border: 1px solid #d1f2eb;">
                    <h3 style="color: #16a085; margin-bottom: 15px;">Xử Lý Đơn Hàng</h3>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label style="font-weight: bold; display: block; margin-bottom: 5px;">Trạng Thái Đơn:</label>
                            <select name="order_status" class="form-control" style="width: 100%; padding: 8px;">
                                <option value="pending" <?php echo ($order['order_status'] == 'pending') ? 'selected' : ''; ?>>Chờ xử lý</option>
                                <option value="processing" <?php echo ($order['order_status'] == 'processing') ? 'selected' : ''; ?>>Đang đóng gói</option>
                                <option value="shipped" <?php echo ($order['order_status'] == 'shipped') ? 'selected' : ''; ?>>Đang giao hàng</option>
                                <option value="delivered" <?php echo ($order['order_status'] == 'delivered') ? 'selected' : ''; ?>>Đã giao thành công</option>
                                <option value="cancelled" <?php echo ($order['order_status'] == 'cancelled') ? 'selected' : ''; ?>>Hủy đơn</option>
                            </select>
                        </div>

                        <div class="form-group" style="margin-top: 15px;">
                            <label style="font-weight: bold; display: block; margin-bottom: 5px;">Thanh Toán:</label>
                            <select name="payment_status" class="form-control" style="width: 100%; padding: 8px;">
                                <option value="pending" <?php echo ($order['payment_status'] == 'pending') ? 'selected' : ''; ?>>Chưa thanh toán</option>
                                <option value="paid" <?php echo ($order['payment_status'] == 'paid') ? 'selected' : ''; ?>>Đã thanh toán</option>
                                <option value="failed" <?php echo ($order['payment_status'] == 'failed') ? 'selected' : ''; ?>>Thất bại</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-auth" style="margin-top: 20px; background: #16a085;">
                            <i class="fas fa-save"></i> Cập Nhật
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

</body>
</html>