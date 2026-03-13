<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Product;

class CartController extends Controller {
    
    // Hiển thị trang giỏ hàng
    public function index() {
        // Lấy giỏ hàng từ Session, nếu chưa có thì gán mảng rỗng
        $cartSession = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $totalPrice = 0;

        $productModel = new Product();

        // Duyệt qua từng sản phẩm trong giỏ để lấy thông tin chi tiết từ Database
        foreach ($cartSession as $productId => $qty) {
            $product = $productModel->getById($productId);
            if ($product) {
                $subtotal = $product['price'] * $qty;
                $totalPrice += $subtotal;
                
                // Gộp số lượng và tính tiền vào mảng data để truyền sang View
                $product['cart_qty'] = $qty;
                $product['subtotal'] = $subtotal;
                $cartItems[] = $product;
            }
        }

        $this->render('cart/index', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice
        ]);
    }

    // Xử lý khi user bấm nút "Add to Cart"
    public function add() {
        // Lấy dữ liệu từ Form gửi lên
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 1);

        if ($productId > 0 && $qty > 0) {
            // Khởi tạo giỏ hàng nếu chưa có
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            // Cộng dồn số lượng nếu sản phẩm đã có trong giỏ
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId] += $qty;
            } else {
                $_SESSION['cart'][$productId] = $qty;
            }
        }

        // Sau khi thêm xong, điều hướng thẳng sang trang Giỏ hàng
        header('Location: /ToyStore_Project/public/cart');
        exit;
    }
}