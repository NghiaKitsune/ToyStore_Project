<?php
// auth/reset_password_process.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['token'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Validate
    if ($password !== $password_confirm) {
        die("Mật khẩu xác nhận không khớp! <a href='javascript:history.back()'>Quay lại</a>");
    }

    if (strlen($password) < 6) {
        die("Mật khẩu quá ngắn! <a href='javascript:history.back()'>Quay lại</a>");
    }

    $token_hash = hash('sha256', $token);
    $db = Database::getInstance()->getConnection();

    // Check token lần cuối (Double check)
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND reset_token_hash = ? AND reset_token_expires_at > NOW()");
    $stmt->execute([$email, $token_hash]);
    $user = $stmt->fetch();

    if ($user) {
        // 1. Hash mật khẩu mới
        $new_pass_hash = password_hash($password, PASSWORD_DEFAULT);

        // 2. Cập nhật Pass & Xóa Token (Để không dùng lại được link cũ)
        $sql = "UPDATE users SET password_hash = ?, reset_token_hash = NULL, reset_token_expires_at = NULL WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$new_pass_hash, $user['id']]);

        $_SESSION['success'] = "Đổi mật khẩu thành công! Hãy đăng nhập ngay.";
        redirect('../index.php?page=login');
    } else {
        die("Lỗi xác thực! Vui lòng thử lại.");
    }
}
?>