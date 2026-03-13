<?php
namespace App\Controllers;

use Core\Controller;
use Core\Database;

// Kế thừa từ Core\Controller để có thể dùng hàm $this->render()
class HomeController extends Controller {
    
    public function index() {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->query("SELECT * FROM categories WHERE active = 1");
            $categories = $stmt->fetchAll();

            // Gọi View 'home' và truyền biến $categories sang đó
            $this->render('home', [
                'categories' => $categories
            ]);

        } catch (\Exception $e) {
            die("Database Error: " . $e->getMessage());
        }
    }
}