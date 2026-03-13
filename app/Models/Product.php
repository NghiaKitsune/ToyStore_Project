<?php
namespace App\Models;

use Core\Database;

class Product {
    // Lấy tất cả sản phẩm (Kết hợp bảng categories để lấy tên danh mục)
    public function getAllActive() {
        $db = Database::getInstance()->getConnection();
        
        // Dùng LEFT JOIN giống hệt logic cũ của bạn
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.deleted_at IS NULL AND c.active = 1 
                ORDER BY p.id DESC";
                
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }

    // Lấy thông tin 1 sản phẩm theo ID
    public function getById($id) {
        $db = Database::getInstance()->getConnection();
        
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = :id AND p.deleted_at IS NULL AND c.active = 1";
                
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}