<?php
namespace Core;

class Controller {
    // Hàm dùng để gọi file View và truyền dữ liệu sang View đó
    protected function render($view, $data = []) {
        // Biến mảng $data thành các biến độc lập (VD: $data['categories'] sẽ thành biến $categories)
        extract($data);

        // Đường dẫn tới file View
        $viewFile = __DIR__ . '/../app/Views/' . $view . '.php';

        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            // Text hiển thị lỗi (Tiếng Anh)
            die("System Error: View file <b>$view.php</b> not found.");
        }
    }
}