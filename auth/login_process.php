<?php
// auth/login_process.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $db = Database::getInstance()->getConnection();

    // 1. Tìm user
    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email AND deleted_at IS NULL");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    // 2. Kiểm tra mật khẩu
    if ($user && password_verify($password, $user['password_hash'])) {
        // --- LOGIN SUCCESS ---
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        $_SESSION['user_role'] = $user['role']; // Quan trọng: Lưu role vào session

        // 3. ĐIỀU HƯỚNG THÔNG MINH (FIX BUG TẠI ĐÂY)
        if ($user['role'] === 'admin') {
            // Nếu là ADMIN -> Vào thẳng Dashboard quản trị
            redirect('../admin/dashboard.php');
        } 
        elseif (!empty($_SESSION['cart'])) {
            // Nếu là USER và đang có hàng trong giỏ -> Vào thanh toán ngay
            redirect('../index.php?page=cart');
        } 
        else {
            // User bình thường -> Về trang chủ mua sắm tiếp
            redirect('../index.php');
        }

    } else {
        // --- LOGIN FAILED ---
        $_SESSION['error'] = "Email hoặc mật khẩu không chính xác!";
        redirect('../index.php?page=login');
    }
}
?>