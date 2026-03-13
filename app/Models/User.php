<?php
namespace App\Models;

use Core\Database;

class User {
    // Hàm tìm kiếm người dùng bằng email
    public function findByEmail($email) {
        $db = Database::getInstance()->getConnection();
        
        // Chuẩn bị câu query (Tránh SQL Injection)
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email AND deleted_at IS NULL");
        $stmt->execute([':email' => $email]);
        
        return $stmt->fetch(); // Trả về mảng dữ liệu user hoặc false nếu không thấy
    }
}