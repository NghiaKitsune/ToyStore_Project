<?php
session_start(); // <-- BẮT BUỘC PHẢI CÓ ĐỂ DÙNG $_SESSION
// Bật hiển thị lỗi để dễ debug trong quá trình code
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Nạp Autoload của Composer (Tự động tìm file)
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Nạp file cấu hình môi trường .env (Nếu bạn đã cài vlucas/phpdotenv)
try {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();
} catch (Exception $e) {
    die("System Error: Could not load .env file.");
}

// 3. Khởi tạo Router
use Core\Router;
$router = new Router();

// 4. Đăng ký các đường dẫn (Routes)
$router->get('/', 'HomeController@index');
$router->get('/products', 'ProductController@index');
// Route chi tiết sản phẩm
$router->get('/product', 'ProductController@detail');
// Routes cho Giỏ hàng
$router->get('/cart', 'CartController@index');
$router->post('/cart/add', 'CartController@add');
// Route hiển thị form đăng nhập (GET)
$router->get('/login', 'AuthController@showLoginForm'); 
// Route xử lý dữ liệu khi bấm nút Đăng nhập (POST)
$router->post('/login', 'AuthController@processLogin');

$router->get('/', 'HomeController@index');
$router->get('/products', 'ProductController@index');
$router->get('/login', 'AuthController@showLoginForm');
// Route Đăng xuất
$router->get('/logout', 'AuthController@logout');
// 5. Phân luồng yêu cầu (Dispatch)
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);