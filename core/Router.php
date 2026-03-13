<?php
namespace Core;

class Router {
    // Mảng chứa danh sách các đường dẫn (routes)
    protected $routes = [
        'GET' => [],
        'POST' => []
    ];

    // Đăng ký một đường dẫn dạng GET (Ví dụ: truy cập trang web)
    public function get($uri, $controller_action) {
        $this->routes['GET'][$uri] = $controller_action;
    }

    // Đăng ký một đường dẫn dạng POST (Ví dụ: submit form)
    public function post($uri, $controller_action) {
        $this->routes['POST'][$uri] = $controller_action;
    }

    // Hàm điều hướng chính
    public function dispatch($uri, $method) {
        // Chuẩn hóa đường dẫn (Bỏ qua phần ?param=... nếu có)
        $parsedUrl = parse_url($uri);
        $path = $parsedUrl['path'];
        
        // Cắt bỏ phần thư mục gốc của project (nếu bạn chạy qua thư mục dạng localhost/ToyStore_Project/public)
        // Lưu ý: Đoạn này linh hoạt tùy môi trường XAMPP của bạn
        $basePath = '/ToyStore_Project/public'; 
        if (strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }
        if ($path == '') $path = '/';

        // Kiểm tra xem đường dẫn có được đăng ký chưa
        if (array_key_exists($path, $this->routes[$method])) {
            $action = $this->routes[$method][$path];
            
            // Tách chuỗi 'HomeController@index' -> Controller: 'HomeController', Method: 'index'
            list($controllerName, $methodName) = explode('@', $action);
            
            // Thêm namespace để gọi đúng file trong thư mục app/Controllers/
            $controllerClass = "App\\Controllers\\" . $controllerName;
            
            if (class_exists($controllerClass)) {
                $controller = new $controllerClass();
                if (method_exists($controller, $methodName)) {
                    // Chạy phương thức trong Controller
                    return $controller->$methodName();
                } else {
                    // Text hiển thị lỗi ra màn hình (Tiếng Anh)
                    die("System Error: Method <b>$methodName</b> not found in Controller <b>$controllerClass</b>.");
                }
            } else {
                // Text hiển thị lỗi ra màn hình (Tiếng Anh)
                die("System Error: Controller file <b>$controllerClass.php</b> not found.");
            }
        } else {
            // Tạm thời hiển thị text lỗi 404, sau này ta có thể load file View 404.php (Tiếng Anh)
            echo "<h1>404 - Page Not Found ($path)</h1>";
        }
    }
}