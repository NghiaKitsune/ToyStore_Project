<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Product;

class ProductController extends Controller {
    
    // Hiển thị danh sách tất cả sản phẩm
    public function index() {
        $productModel = new Product();
        $products = $productModel->getAllActive();

        // Gọi View và truyền data sang
        $this->render('products/index', [
            'products' => $products
        ]);
    }

    // Hiển thị chi tiết 1 sản phẩm (nhận ID từ URL, vd: /product?id=1)
    public function detail() {
        $id = $_GET['id'] ?? 0;

        $productModel = new Product();
        $product = $productModel->getById($id);

        if (!$product) {
            // Text lỗi bằng tiếng Anh
            die("Error: Product not found or unavailable.");
        }

        $this->render('products/detail', [
            'product' => $product
        ]);
    }
}