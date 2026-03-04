<?php
// auth/register_process.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Chỉ xử lý khi submit form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Validate cơ bản
    if (empty($fullname) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin!";
        redirect('../index.php?page=register');
    }

    if (strlen($password) < 6) {
        $_SESSION['error'] = "Mật khẩu phải có ít nhất 6 ký tự!";
        redirect('../index.php?page=register');
    }

    $db = Database::getInstance()->getConnection();

    // 2. Kiểm tra Email đã tồn tại chưa
    $stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    
    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "Email này đã được đăng ký!";
        redirect('../index.php?page=register');
    }

    // 3. Hash mật khẩu (BẢO MẬT CAO)
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 4. Lưu vào Database
    try {
        $sql = "INSERT INTO users (fullname, email, password_hash, role) VALUES (:name, :email, :pass, 'user')";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':name' => $fullname,
            ':email' => $email,
            ':pass' => $password_hash
        ]);

        $_SESSION['success'] = "Đăng ký thành công! Hãy đăng nhập.";
        redirect('../index.php?page=login');

    } catch (PDOException $e) {
        $_SESSION['error'] = "Lỗi hệ thống: " . $e->getMessage();
        redirect('../index.php?page=register');
    }
}
?>