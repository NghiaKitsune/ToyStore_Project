<?php
// pages/checkout.php

// 1. Bảo mật: Chặn khách chưa đăng nhập hoặc giỏ hàng rỗng
if (!isset($_SESSION['user_id'])) {
    redirect('index.php?page=login');
}

if (empty($_SESSION['cart'])) {
    redirect('index.php?page=products');
}

// 2. Tính toán lại tổng tiền (tránh hacker sửa HTML form)
$cart = $_SESSION['cart'];
$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT id, name, price, sale_price FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll();

$total_amount = 0;
foreach ($products as $p) {
    $price = (!empty($p['sale_price']) && $p['sale_price'] < $p['price']) ? $p['sale_price'] : $p['price'];
    $qty = $cart[$p['id']];
    $total_amount += $price * $qty;
}
?>

<div class="page-title">
    <h1>Xác Nhận Đơn Hàng 📝</h1>
</div>

<div class="container">
    <div style="display: flex; flex-wrap: wrap; gap: 30px;">
        
        <div style="flex: 1; min-width: 300px;">
            <div class="cart-container">
                <h3 style="margin-bottom: 20px; color: var(--primary-color);">Thông Tin Giao Hàng</h3>
                
                <form action="pages/place_order.php" method="POST">
                    <div class="form-group">
                        <label>Người nhận:</label>
                        <input type="text" value="<?php echo escape($_SESSION['user_name']); ?>" class="form-control" disabled style="background: #eee;">
                        <small style="color: #666;">(Tên theo tài khoản đăng ký)</small>
                    </div>

                    <div class="form-group">
                        <label for="address">Địa chỉ nhận hàng (*):</label>
                        <textarea name="address" id="address" class="form-control" rows="3" required placeholder="Số nhà, đường, phường, quận..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Phương thức thanh toán:</label>
                        <div style="padding: 10px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;">
                            <input type="radio" checked> <strong>Thanh toán khi nhận hàng (COD)</strong>
                            <p style="margin-top: 5px; font-size: 0.9rem; color: #666;">Bạn sẽ thanh toán tiền mặt cho shipper khi nhận được hàng.</p>
                        </div>
                    </div>

                    <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">

                    <button type="submit" class="btn-checkout" style="width: 100%;">
                        XÁC NHẬN ĐẶT HÀNG ($<?php echo number_format($total_amount, 2); ?>)
                    </button>
                </form>
            </div>
        </div>

        <div style="flex: 1; min-width: 300px;">
            <div class="cart-container" style="background: #fdfdfd;">
                <h3>Tóm Tắt Đơn Hàng</h3>
                <ul style="list-style: none; margin-top: 15px;">
                    <?php foreach ($products as $p): 
                        $price = (!empty($p['sale_price']) && $p['sale_price'] < $p['price']) ? $p['sale_price'] : $p['price'];
                        $qty = $cart[$p['id']];
                    ?>
                        <li style="border-bottom: 1px dashed #ddd; padding: 10px 0; display: flex; justify-content: space-between;">
                            <span>
                                <strong><?php echo escape($p['name']); ?></strong> <br>
                                <small>x <?php echo $qty; ?></small>
                            </span>
                            <span>$<?php echo number_format($price * $qty, 2); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div style="margin-top: 20px; text-align: right; font-size: 1.3rem; font-weight: 800; color: var(--primary-color);">
                    Tổng: $<?php echo number_format($total_amount, 2); ?>
                </div>
            </div>
        </div>
    </div>
</div>