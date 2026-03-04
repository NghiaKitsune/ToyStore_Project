<?php
// api/add_to_cart.php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json'); // Báo cho trình duyệt biết đây là JSON

// 1. Chỉ chấp nhận phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
    exit;
}

// 2. Lấy dữ liệu từ JS gửi lên (JSON body)
$input = json_decode(file_get_contents('php://input'), true);
$product_id = isset($input['id']) ? intval($input['id']) : 0;
$quantity = isset($input['qty']) ? intval($input['qty']) : 1;

if ($product_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Sản phẩm không hợp lệ']);
    exit;
}

// 3. Logic thêm giỏ hàng (Giống hệt logic cũ nhưng trả về JSON)
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Kiểm tra tồn kho (Nâng cao: Query DB để check stock_qty trước khi thêm)
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT stock_qty FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product || $product['stock_qty'] < 1) {
    echo json_encode(['status' => 'error', 'message' => 'Sản phẩm đã hết hàng!']);
    exit;
}

// Thêm vào session
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id] += $quantity;
} else {
    $_SESSION['cart'][$product_id] = $quantity;
}

// 4. Tính tổng số lượng item trong giỏ để cập nhật icon
$total_items = array_sum($_SESSION['cart']);

echo json_encode([
    'status' => 'success', 
    'message' => 'Đã thêm vào giỏ hàng! 🛒',
    'total_items' => $total_items
]);
?>