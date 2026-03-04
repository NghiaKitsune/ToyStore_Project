<?php
// pages/product_detail.php

// 1. Kiểm tra ID đầu vào (Security: Validate Input)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('index.php?page=products');
}

$id = $_GET['id'];
$db = Database::getInstance()->getConnection();

// 2. Lấy thông tin sản phẩm
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = :id AND p.deleted_at IS NULL";

$stmt = $db->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$product = $stmt->fetch();

// 3. Nếu không tìm thấy sản phẩm
if (!$product) {
    echo "<div class='container' style='text-align:center; padding: 50px;'>
            <h2>Sản phẩm không tồn tại! 😔</h2>
            <a href='index.php?page=products' class='btn-auth' style='display:inline-block; width:auto;'>Quay lại danh sách</a>
          </div>";
    return;
}

// 4. Xử lý hiển thị
$is_sale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
$current_price = $is_sale ? $product['sale_price'] : $product['price'];

// --- QUAN TRỌNG: SỬ DỤNG HÀM HELPER ĐỂ LẤY ẢNH (BOT HOẶC UPLOAD) ---
// Hàm này đã được viết trong includes/functions.php
$img_src = getProductImage($product['image_url']);
?>

<div class="product-detail-container">
    
    <div class="detail-image">
        <img src="<?php echo escape($img_src); ?>" alt="<?php echo escape($product['name']); ?>">
    </div>

    <div class="detail-info">
        <p style="color: #888; text-transform: uppercase; font-size: 0.9rem; margin-bottom: 5px;">
            Danh mục: <strong><?php echo escape($product['category_name']); ?></strong>
        </p>
        
        <h1 class="detail-title"><?php echo escape($product['name']); ?></h1>

        <div class="detail-price">
            <?php if ($is_sale): ?>
                <span style="text-decoration: line-through; color: #999; font-size: 1.1rem; margin-right: 10px;">
                    $<?php echo number_format($product['price'], 2); ?>
                </span>
                <span style="color: #e74c3c; font-weight: bold; font-size: 1.5rem;">
                    $<?php echo number_format($product['sale_price'], 2); ?>
                </span>
                <span class="badge" style="font-size: 0.8rem; vertical-align: middle; margin-left: 10px;">SALE</span>
            <?php else: ?>
                <span style="font-weight: bold; font-size: 1.5rem;">
                    $<?php echo number_format($product['price'], 2); ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="stock-status <?php echo $product['stock_qty'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
            <?php if ($product['stock_qty'] > 0): ?>
                <i class="fas fa-check-circle"></i> Còn hàng (<?php echo $product['stock_qty']; ?> sản phẩm)
            <?php else: ?>
                <i class="fas fa-times-circle"></i> Hết hàng tạm thời
            <?php endif; ?>
        </div>

        <div class="detail-desc">
            <h3>Mô tả sản phẩm:</h3>
            <div style="line-height: 1.6; color: #555;">
                <?php echo nl2br(escape($product['description'])); ?>
            </div>
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <?php if ($product['stock_qty'] > 0): ?>
                
                <div class="cart-action" style="display: flex; gap: 15px; align-items: flex-end;">
                    <div>
                        <label for="qty" style="display: block; margin-bottom: 5px; font-weight: bold;">Số lượng:</label>
                        <input type="number" id="qty" class="quantity-input" value="1" min="1" max="<?php echo $product['stock_qty']; ?>" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px; width: 80px; text-align: center; font-size: 1rem;">
                    </div>
                    
                    <button onclick="addToCartDetail(<?php echo $product['id']; ?>)" class="btn-buy-now" style="height: 44px; padding: 0 30px;">
                        <i class="fas fa-shopping-cart"></i> Thêm Vào Giỏ
                    </button>
                </div>

            <?php else: ?>
                <button class="btn-buy-now btn-disabled" disabled style="background: #ccc; cursor: not-allowed;">
                    Hết hàng
                </button>
            <?php endif; ?>
        </div>
        
    </div>
</div>

<script>
function addToCartDetail(productId) {
    // 1. Lấy số lượng từ ô input
    const qtyInput = document.getElementById('qty');
    const qty = parseInt(qtyInput.value);

    // Validate client-side cơ bản
    if (qty <= 0 || isNaN(qty)) {
        showToast('Số lượng không hợp lệ!', 'error');
        return;
    }

    // 2. Gọi API (Giống logic trong main.js nhưng có thêm qty)
    fetch('api/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id: productId, qty: qty })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Hiện thông báo thành công
            showToast(data.message, 'success');
            
            // Cập nhật Badge trên Header (Logic giống main.js)
            const cartCountEl = document.getElementById('cart-count');
            if (cartCountEl) {
                cartCountEl.innerText = data.total_items;
                cartCountEl.classList.add('show');
            }
        } else {
            // Hiện lỗi (ví dụ: Hết hàng)
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra, vui lòng thử lại!', 'error');
    });
}
</script>