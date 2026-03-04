<?php
// pages/cart.php

// 1. Xử lý hành động (Thêm/Xóa/Update)
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    // Logic cũ: Thêm (Giữ lại để tương thích link cũ, dù ta đã dùng AJAX)
    if ($action == 'add' && $id > 0) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]++;
        else $_SESSION['cart'][$id] = 1;
        redirect('index.php?page=cart');
    }

    // Logic Xóa
    if ($action == 'delete' && $id > 0) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        redirect('index.php?page=cart');
    }

    // Logic Cập nhật số lượng (Từ Form Update)
    if ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        foreach ($_POST['qty'] as $pid => $q) {
            $q = intval($q);
            if ($q <= 0) unset($_SESSION['cart'][$pid]);
            else $_SESSION['cart'][$pid] = $q;
        }
        redirect('index.php?page=cart');
    }
}

// 2. Lấy dữ liệu hiển thị
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$products = [];
$total_money = 0;

if (count($cart) > 0) {
    // Lấy danh sách ID: [1, 5, 8]
    $ids = array_keys($cart);
    // Chuyển mảng thành chuỗi: "1,5,8"
    $ids_str = implode(',', $ids);
    
    $db = Database::getInstance()->getConnection();
    // Query lấy thông tin các sản phẩm trong giỏ
    $sql = "SELECT * FROM products WHERE id IN ($ids_str)";
    $stmt = $db->query($sql);
    $products = $stmt->fetchAll();
}
?>

<div class="page-title">
    <h1>Giỏ Hàng Của Bạn 🛒</h1>
</div>

<div class="container">
    <?php if (count($products) > 0): ?>
        
        <form action="index.php?page=cart&action=update" method="POST">
            <table class="table-cart" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="border-bottom: 2px solid #eee; text-align: left;">
                        <th style="padding: 15px;">Sản phẩm</th>
                        <th style="padding: 15px;">Giá</th>
                        <th style="padding: 15px;">Số lượng</th>
                        <th style="padding: 15px;">Thành tiền</th>
                        <th style="padding: 15px;">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <?php 
                            $qty = $cart[$p['id']];
                            // Logic giá (Ưu tiên giá Sale)
                            $price = (!empty($p['sale_price']) && $p['sale_price'] < $p['price']) ? $p['sale_price'] : $p['price'];
                            $subtotal = $price * $qty;
                            $total_money += $subtotal;

                            // --- FIX QUAN TRỌNG: Dùng hàm helper để lấy ảnh đúng ---
                            $img_src = getProductImage($p['image_url']);
                        ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                                <img src="<?php echo escape($img_src); ?>" alt="<?php echo escape($p['name']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid #eee;">
                                
                                <div>
                                    <a href="index.php?page=product_detail&id=<?php echo $p['id']; ?>" style="text-decoration: none; color: #333; font-weight: bold;">
                                        <?php echo escape($p['name']); ?>
                                    </a>
                                </div>
                            </td>
                            
                            <td style="padding: 15px;">$<?php echo number_format($price, 2); ?></td>
                            
                            <td style="padding: 15px;">
                                <input type="number" name="qty[<?php echo $p['id']; ?>]" value="<?php echo $qty; ?>" min="1" max="<?php echo $p['stock_qty']; ?>" style="width: 60px; padding: 5px; text-align: center; border: 1px solid #ddd; border-radius: 4px;">
                            </td>
                            
                            <td style="padding: 15px; font-weight: bold; color: var(--primary-color);">
                                $<?php echo number_format($subtotal, 2); ?>
                            </td>
                            
                            <td style="padding: 15px;">
                                <a href="index.php?page=cart&action=delete&id=<?php echo $p['id']; ?>" onclick="return confirm('Xóa sản phẩm này?');" style="color: #e74c3c;">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">
                <a href="index.php?page=products" class="btn-auth" style="background: #95a5a6; width: auto;">
                    ← Tiếp tục mua sắm
                </a>

                <div style="text-align: right; background: #f9f9f9; padding: 20px; border-radius: 8px;">
                    <h3>Tổng tiền: <span style="color: #e74c3c;">$<?php echo number_format($total_money, 2); ?></span></h3>
                    <p style="color: #666; font-size: 0.9rem; margin: 5px 0 20px;">(Chưa bao gồm phí vận chuyển)</p>
                    
                    <button type="submit" class="btn-auth" style="width: auto; background: #3498db; margin-right: 10px;">
                        <i class="fas fa-sync"></i> Cập nhật giỏ
                    </button>
                    
                    <a href="index.php?page=checkout" class="btn-auth" style="display: inline-block; width: auto;">
                        Thanh Toán Ngay <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </form>

    <?php else: ?>
        <div style="text-align: center; padding: 50px;">
            <i class="fas fa-shopping-cart" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
            <h2>Giỏ hàng trống trơn!</h2>
            <p style="margin-bottom: 30px;">Hãy thêm vài món đồ chơi thú vị vào nhé.</p>
            <a href="index.php?page=products" class="btn-auth" style="width: auto; display: inline-block;">
                Đến Cửa Hàng
            </a>
        </div>
    <?php endif; ?>
</div>