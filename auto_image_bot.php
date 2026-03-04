<?php
// auto_image_bot.php - VERSION 2.0 (Smarter Keywords)
require_once 'config/database.php';
set_time_limit(300); // Tăng thời gian chạy

echo "<h1>🤖 Image Bot V2.0 đang chạy...</h1>";

try {
    $db = Database::getInstance()->getConnection();

    // 1. Lấy sản phẩm chưa có ảnh
    $stmt = $db->query("SELECT id, name FROM products WHERE image_url IS NULL OR image_url = ''");
    $products = $stmt->fetchAll();

    if (count($products) == 0) {
        die("<h3 style='color:red'>Không tìm thấy sản phẩm thiếu ảnh! (Hãy chạy lệnh SQL: UPDATE products SET image_url = NULL để reset trước)</h3>");
    }

    echo "<p>Tìm thấy <strong>" . count($products) . "</strong> sản phẩm cần xử lý...</p><ul>";

    $sql_update = "UPDATE products SET image_url = :url WHERE id = :id";
    $stmt_update = $db->prepare($sql_update);

    foreach ($products as $p) {
        $name = mb_strtolower($p['name'], 'UTF-8'); // Chuyển về chữ thường để so sánh
        $keyword = 'toy'; // Mặc định nếu không tìm thấy

        // --- LOGIC MAPPING TỪ KHÓA (CẢI TIẾN) ---
        
        // 1. Nhóm Robot / Gundam
        if (strpos($name, 'robot') !== false || strpos($name, 'gundam') !== false || strpos($name, 'siêu nhân') !== false) {
            $keyword = 'robot,mecha';
        }
        // 2. Nhóm Xe cộ
        elseif (strpos($name, 'xe') !== false || strpos($name, 'f1') !== false || strpos($name, 'car') !== false) {
            $keyword = 'racecar,toycar';
        }
        // 3. Nhóm Lego / Xếp hình
        elseif (strpos($name, 'lego') !== false || strpos($name, 'lắp ráp') !== false || strpos($name, 'xếp hình') !== false) {
            $keyword = 'lego,bricks';
        }
        // 4. Nhóm Búp bê
        elseif (strpos($name, 'búp bê') !== false || strpos($name, 'barbie') !== false) {
            $keyword = 'doll,barbie';
        }
        // 5. Nhóm Máy bay / Flycam
        elseif (strpos($name, 'máy bay') !== false || strpos($name, 'flycam') !== false || strpos($name, 'drone') !== false) {
            $keyword = 'drone,airplane';
        }
        // 6. Nhóm Gấu bông
        elseif (strpos($name, 'gấu') !== false || strpos($name, 'thú bông') !== false) {
            $keyword = 'teddybear,plush';
        }
        // 7. Nhóm Khủng long
        elseif (strpos($name, 'khủng long') !== false) {
            $keyword = 'dinosaur';
        }
        // 8. Nhóm Nghệ thuật / Đất sét
        elseif (strpos($name, 'đất sét') !== false || strpos($name, 'vẽ') !== false || strpos($name, 'tô màu') !== false) {
            $keyword = 'art,craft,paint';
        }
        // 9. Nhóm Rubik / Puzzle
        elseif (strpos($name, 'rubik') !== false || strpos($name, 'xoay') !== false) {
            $keyword = 'rubik,cube';
        }

        // Tạo URL (Thêm timestamp để tránh cache ảnh cũ)
        $image_url = "https://loremflickr.com/600/600/$keyword?lock=" . $p['id'];

        // Update DB
        $stmt_update->execute([':url' => $image_url, ':id' => $p['id']]);

        echo "<li>Sản phẩm: <strong>{$p['name']}</strong> -> Tag: <span style='color:blue'>$keyword</span></li>";
    }

    echo "</ul><h2 style='color:green'>✅ Đã cập nhật xong ảnh!</h2>";
    echo "<a href='index.php?page=products' target='_blank' style='font-size:20px; font-weight:bold'>👉 Xem Kết Quả Mới</a>";

} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
}
?>