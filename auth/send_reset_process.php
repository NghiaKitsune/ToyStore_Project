<?php
// auth/send_reset_process.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/send_mail.php'; // <--- NHÚNG FILE GỬI MAIL

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $db = Database::getInstance()->getConnection();

    // 1. Kiểm tra user
    $stmt = $db->prepare("SELECT id, fullname FROM users WHERE email = ? AND deleted_at IS NULL");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // 2. Tạo Token
        $token = bin2hex(random_bytes(32));
        $token_hash = hash('sha256', $token);
        $expiry = date("Y-m-d H:i:s", time() + 60 * 30); // 30 phút

        // 3. Lưu Token
        $sql = "UPDATE users SET reset_token_hash = ?, reset_token_expires_at = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$token_hash, $expiry, $user['id']]);

        // 4. GỬI EMAIL THẬT (REAL IMPLEMENTATION)
        $reset_link = "http://localhost/ToyStore_Project/index.php?page=reset_password&token=" . $token . "&email=" . urlencode($email);

        // Template Email chuyên nghiệp (HTML)
        $email_subject = "🔒 YOYO Store - Yêu cầu đặt lại mật khẩu";
        $email_body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <h2 style='color: #2c3e50; text-align: center;'>Yêu Cầu Reset Mật Khẩu</h2>
                <p>Chào <strong>{$user['fullname']}</strong>,</p>
                <p>Chúng tôi vừa nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn tại YOYO Store.</p>
                <p>Để tiếp tục, vui lòng bấm vào nút bên dưới (Link có hiệu lực trong 30 phút):</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='$reset_link' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Đặt Lại Mật Khẩu</a>
                </div>
                <p style='color: #666; font-size: 0.9em;'>Nếu bạn không yêu cầu thay đổi này, vui lòng bỏ qua email này. Tài khoản của bạn vẫn an toàn.</p>
                <hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>
                <p style='text-align: center; color: #999; font-size: 0.8em;'>&copy; 2026 YOYO Store Inc.</p>
            </div>
        ";

        if (sendEmail($email, $email_subject, $email_body)) {
            $_SESSION['success'] = "Đã gửi link reset vào email: <strong>$email</strong>. <br>Vui lòng kiểm tra hộp thư (cả mục Spam).";
        } else {
            $_SESSION['error'] = "Lỗi hệ thống gửi mail! Vui lòng liên hệ Admin.";
        }
    } else {
        // Security: Giả vờ thành công để chống dò Email
        $_SESSION['success'] = "Nếu email tồn tại, chúng tôi đã gửi hướng dẫn reset.";
    }

    redirect('../index.php?page=forgot_password');
}
?>