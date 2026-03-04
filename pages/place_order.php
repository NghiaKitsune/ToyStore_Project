<?php
// pages/place_order.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Bảo vệ
if ($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_SESSION['user_id'])) {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];
$address = trim($_POST['address']);
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart) || empty($address)) {
    redirect('../index.php?page=checkout'); // Thiếu thông tin thì quay lại
}

$db = Database::getInstance()->getConnection();

try {
    // --- BẮT ĐẦU TRANSACTION (QUAN TRỌNG) ---
    $db->beginTransaction();

    // 1. Tính lại tổng tiền chính xác từ DB (Backend Validation)
    // Không tin tưởng dữ liệu $_POST['total_amount'] từ client gửi lên
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $db->prepare("SELECT id, price, sale_price, stock_qty FROM products WHERE id IN ($placeholders) FOR UPDATE"); 
    // FOR UPDATE: Khóa dòng dữ liệu này lại, không cho ai mua tranh trong lúc đang xử lý
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total_amount = 0;
    $order_items = [];

    foreach ($products as $p) {
        $qty_buy = $cart[$p['id']];
        
        // Kiểm tra tồn kho lần cuối
        if ($p['stock_qty'] < $qty_buy) {
            throw new Exception("Sản phẩm ID " . $p['id'] . " không đủ hàng!");
        }

        $price = (!empty($p['sale_price']) && $p['sale_price'] < $p['price']) ? $p['sale_price'] : $p['price'];
        $total_amount += $price * $qty_buy;
        
        $order_items[] = [
            'product_id' => $p['id'],
            'quantity' => $qty_buy,
            'unit_price' => $price
        ];
    }

    // 2. Tạo đơn hàng (Insert vào bảng orders)
    $stmt = $db->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, payment_status, order_status) VALUES (?, ?, ?, 'pending', 'pending')");
    $stmt->execute([$user_id, $total_amount, $address]);
    $order_id = $db->lastInsertId(); // Lấy ID của đơn hàng vừa tạo

    // 3. Tạo chi tiết đơn hàng (Insert vào bảng order_details) & Trừ tồn kho
    $sql_detail = "INSERT INTO order_details (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)";
    $sql_update_stock = "UPDATE products SET stock_qty = stock_qty - ? WHERE id = ?";
    
    $stmt_detail = $db->prepare($sql_detail);
    $stmt_stock = $db->prepare($sql_update_stock);

    foreach ($order_items as $item) {
        // Lưu chi tiết
        $stmt_detail->execute([$order_id, $item['product_id'], $item['quantity'], $item['unit_price']]);
        
        // Trừ kho
        $stmt_stock->execute([$item['quantity'], $item['product_id']]);
    }

    // --- MỌI THỨ OK -> COMMIT ---
    $db->commit();

    // 4. Xóa giỏ hàng & Chuyển trang
    unset($_SESSION['cart']);
    redirect('../index.php?page=thank_you&order_id=' . $order_id);

} catch (Exception $e) {
    // --- CÓ LỖI -> ROLLBACK (Hoàn tác mọi thứ) ---
    $db->rollBack();
    die("Lỗi xử lý đơn hàng: " . $e->getMessage());
}
?>