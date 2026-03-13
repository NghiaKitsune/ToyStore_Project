<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    
    // Hiển thị giao diện form đăng nhập
    public function showLoginForm() {
        // Nếu đã đăng nhập rồi thì đá về trang chủ, không cho xem form login nữa
        if (isset($_SESSION['user_id'])) {
            header('Location: /ToyStore_Project/public/');
            exit;
        }
        $this->render('auth/login');
    }

    // Xử lý logic khi user ấn nút Submit
    public function processLogin() {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Gọi Model để tìm User
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        // Kiểm tra mật khẩu (Dùng password_verify cực kỳ an toàn)
        if ($user && password_verify($password, $user['password_hash'])) {
            
            // FIX LỖI BẢO MẬT SESSION FIXATION TẠI ĐÂY:
            // Tạo một ID Session hoàn toàn mới sau khi đăng nhập thành công
            session_regenerate_id(true);

            // Lưu thông tin vào Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_role'] = $user['role'];

            // Smart Redirect (Điều hướng thông minh giống logic cũ của bạn)
            if ($user['role'] === 'admin') {
                // Tạm thời trỏ về trang chủ, sau này làm Admin Dashboard ta trỏ lại sau
                header('Location: /ToyStore_Project/public/'); 
                exit;
            } elseif (!empty($_SESSION['cart'])) {
                header('Location: /ToyStore_Project/public/cart');
                exit;
            } else {
                header('Location: /ToyStore_Project/public/');
                exit;
            }

        } else {
            // Đăng nhập thất bại: Lưu câu thông báo lỗi (Tiếng Anh) và quay lại form
            $_SESSION['error'] = "Invalid email or password!";
            header('Location: /ToyStore_Project/public/login');
            exit;
        }
    }
    // Xử lý Đăng xuất
    public function logout() {
        // Xóa toàn bộ biến session
        $_SESSION = array();

        // Xóa cookie của session (nếu có)
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Hủy session
        session_destroy();

        // Chuyển hướng về trang chủ
        header('Location: /ToyStore_Project/public/');
        exit;
    }
}