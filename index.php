<?php
// index.php - Router chính
// 1. Khởi tạo Session
session_start();

// 2. Import Cấu hình & Hàm
require_once 'config/database.php';
require_once 'includes/functions.php';

// 3. Lấy trang cần tải từ URL (mặc định là 'home')
// Ví dụ: index.php?page=products -> $page = 'products'
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// 4. Danh sách các trang hợp lệ (Whitelist - Bảo mật, tránh include file bậy bạ)
$allowed_pages = [
    'home', 
    'products', 
    'product_detail', 
    'cart', 
    'login', 
    'register',
    'profile',
    'checkout',   // <--- Mới thêm
    'thank_you',  // <--- Mới thêm
    'forgot_password', // <--- MỚI
    'reset_password'   // <--- MỚI
];

// 5. Kiểm tra trang có tồn tại không
if (!in_array($page, $allowed_pages)) {
    // Nếu không tìm thấy, có thể tạo trang 404.php sau này
    echo "<h1>404 - Trang không tồn tại!</h1>";
    exit;
}

// 6. Logic điều hướng (Render View)
// Header luôn hiển thị
require_once 'includes/header.php';

// Nội dung thay đổi tùy theo biến $page
$file_path = "pages/{$page}.php";

if (file_exists($file_path)) {
    require_once $file_path;
} else {
    echo "<p>Đang xây dựng trang: <strong>" . escape($page) . "</strong></p>";
}

// Footer luôn hiển thị
require_once 'includes/footer.php';
?>