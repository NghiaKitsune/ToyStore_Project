<?php
// pages/reset_password.php

$token = isset($_GET['token']) ? $_GET['token'] : '';
$email = isset($_GET['email']) ? $_GET['email'] : '';
$token_hash = hash('sha256', $token);

$db = Database::getInstance()->getConnection();

// --- FIX LỖI TIMEZONE ---
// Lấy thời gian hiện tại từ PHP để so sánh (Chuẩn hóa múi giờ)
$current_time = date('Y-m-d H:i:s');

// Query sửa đổi: Thay NOW() bằng tham số ?
$sql = "SELECT * FROM users 
        WHERE email = ? 
        AND reset_token_hash = ? 
        AND reset_token_expires_at > ?"; // So sánh với thời gian PHP truyền vào

$stmt = $db->prepare($sql);
$stmt->execute([$email, $token_hash, $current_time]); // Truyền thêm $current_time
$user = $stmt->fetch();

if (!$user) {
    // ... (Giữ nguyên phần hiển thị lỗi cũ) ...
    echo "<div class='container' style='padding: 50px; text-align: center;'>
            <h2 style='color: red;'>Link không hợp lệ hoặc đã hết hạn! 🚫</h2>
            <p style='color: #666;'>Có thể do múi giờ server bị lệch hoặc link đã được sử dụng.</p>
            <a href='index.php?page=forgot_password' class='btn-auth' style='display:inline-block; width:auto; margin-top:20px; background:var(--primary-color); color:#fff; text-decoration:none; padding:10px 20px; border-radius:5px;'>Yêu cầu link mới</a>
          </div>";
    return;
}
?>


<div class="auth-wrapper">
    <div class="auth-container">
        <h2 class="auth-title">Đặt Mật Khẩu Mới 🔒</h2>
        
        <form action="auth/reset_password_process.php" method="POST">
            <input type="hidden" name="token" value="<?php echo escape($token); ?>">
            <input type="hidden" name="email" value="<?php echo escape($email); ?>">

            <div class="form-group">
                <label for="password">Mật khẩu mới</label>
                <input type="password" name="password" class="form-control" required minlength="6" placeholder="Ít nhất 6 ký tự">
            </div>

            <div class="form-group">
                <label for="password_confirm">Nhập lại mật khẩu</label>
                <input type="password" name="password_confirm" class="form-control" required>
            </div>

            <button type="submit" class="btn-auth">Đổi Mật Khẩu</button>
        </form>
    </div>
</div>