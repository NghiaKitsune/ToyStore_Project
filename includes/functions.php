<?php
// includes/functions.php

// 1. Hàm debug (in mảng đẹp để xem lỗi)
function dd($data) {
    echo '<pre style="background: #333; color: #fff; padding: 10px; border-radius: 5px; z-index: 9999; position: relative;">';
    print_r($data);
    echo '</pre>';
    die();
}

// 2. Hàm chống XSS (BẮT BUỘC DÙNG KHI HIỂN THỊ DỮ LIỆU TỪ DB)
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// 3. Hàm chuyển hướng an toàn
function redirect($url) {
    header("Location: $url");
    exit();
}

// 4. Kiểm tra user đã đăng nhập chưa
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// 5. Hàm lấy danh sách danh mục (đang hoạt động)
function getActiveCategories() {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->query("SELECT * FROM categories WHERE active = 1 AND deleted_at IS NULL ORDER BY name ASC");
    return $stmt->fetchAll();
}

function getProductImage($imageUrl) {
    // 1. Nếu không có ảnh -> Trả về Placeholder xám
    if (empty($imageUrl)) {
        return "https://placehold.co/600x600?text=No+Image";
    }

    // 2. Nếu là Link online (bắt đầu bằng http hoặc https) -> Giữ nguyên
    if (filter_var($imageUrl, FILTER_VALIDATE_URL)) {
        return $imageUrl;
    }

    // 3. Nếu là ảnh file -> Thêm đường dẫn thư mục assets
    // Lưu ý: Kiểm tra file có tồn tại không (Optional, bỏ qua để tối ưu hiệu năng)
    return "assets/images/" . $imageUrl; 
}
?>