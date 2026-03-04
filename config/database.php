<?php
// config/database.php
date_default_timezone_set('Asia/Ho_Chi_Minh');
class Database {
    private static $instance = null;
    private $conn;

    // Thông tin cấu hình Database
    private $host = 'localhost';
    private $db_name = 'yoyo_store';
    private $username = 'root';
    private $password = ''; // Mặc định XAMPP là rỗng

    // Constructor là private để ngăn chặn việc khởi tạo trực tiếp (new Database())
    private function __construct() {
        try {
            // Chuỗi kết nối DSN
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            // Tùy chọn PDO tối ưu
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Báo lỗi dạng Exception (Dễ try-catch)
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Luôn trả về mảng kết hợp (Key-Value)
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Tắt giả lập Prepare (Chống SQL Injection triệt để)
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch (PDOException $e) {
            // Trong thực tế production, không nên echo lỗi chi tiết ra màn hình vì lộ bảo mật
            // Nhưng đang dev nên ta echo để dễ debug
            die("Lỗi kết nối Database: " . $e->getMessage());
        }
    }

    // Phương thức tĩnh để lấy instance duy nhất
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Phương thức lấy connection PDO
    public function getConnection() {
        return $this->conn;
    }
}
?>