<?php
// pages/home.php

$db = Database::getInstance()->getConnection();

// Lấy sản phẩm nổi bật
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.deleted_at IS NULL AND p.image_url IS NOT NULL
        ORDER BY p.id DESC 
        LIMIT 8";
$stmt = $db->prepare($sql);
$stmt->execute();
$featured_products = $stmt->fetchAll();
?>

<div style="text-align: center; margin: 50px 0 60px;">
    <h1 style="font-size: 3rem; color: var(--primary-color); margin-bottom: 10px; font-weight: 900;">
        Chào mừng đến YOYO Wonderland! 🎡
    </h1>
    <p style="font-size: 1.3rem; color: #555; font-weight: 600;">
        Thiên đường đồ chơi sáng tạo & an toàn cho bé yêu
    </p>
    
    <a href="index.php?page=products" class="btn-hero">
        Khám Phá Ngay 🚀
    </a>
</div>

<div class="container">
    <div class="category-section">
        <h2 class="page-title">Danh Mục Đồ Chơi</h2>
        
        <div class="category-grid-decor">
            <a href="index.php?page=products&category_id=1" class="cat-item">
                <span class="cat-icon">🧱</span>
                <span class="cat-name">Lắp Ráp</span>
            </a>
            <a href="index.php?page=products&category_id=2" class="cat-item">
                <span class="cat-icon">🏎️</span>
                <span class="cat-name">Xe Đua</span>
            </a>
            <a href="index.php?page=products&category_id=3" class="cat-item">
                <span class="cat-icon">🧸</span>
                <span class="cat-name">Gấu Bông</span>
            </a>
            <a href="index.php?page=products&category_id=4" class="cat-item">
                <span class="cat-icon">🤖</span>
                <span class="cat-name">Robot</span>
            </a>
        </div>
    </div>

    <h2 class="page-title">Sản Phẩm Mới Về 🌟</h2>
    
    <div class="product-grid">
        <?php foreach ($featured_products as $p): ?>
            <?php 
                $is_sale = !empty($p['sale_price']) && $p['sale_price'] < $p['price'];
                $img_src = function_exists('getProductImage') ? getProductImage($p['image_url']) : "assets/images/" . $p['image_url'];
            ?>
            <article class="product-card">
                <div class="card-image">
                    <?php if ($is_sale): ?><span class="badge">SALE</span><?php endif; ?>
                    <a href="index.php?page=product_detail&id=<?php echo $p['id']; ?>">
                        <img src="<?php echo escape($img_src); ?>" alt="<?php echo escape($p['name']); ?>" loading="lazy">
                    </a>
                </div>
                <div class="card-body">
                    <div class="card-category"><?php echo escape($p['category_name']); ?></div>
                    <a href="index.php?page=product_detail&id=<?php echo $p['id']; ?>" class="card-title">
                        <?php echo escape($p['name']); ?>
                    </a>
                    <div class="card-price">
                        <?php if ($is_sale): ?>
                            <span class="price-original">$<?php echo number_format($p['price'], 2); ?></span>
                            <span class="price-current">$<?php echo number_format($p['sale_price'], 2); ?></span>
                        <?php else: ?>
                            <span class="price-current">$<?php echo number_format($p['price'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    <button onclick="addToCart(<?php echo $p['id']; ?>)" class="btn-add-cart" style="border:none; cursor:pointer;">
                        <i class="fas fa-plus-circle"></i> Thêm Vào Giỏ
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

</div>

<div style="height: 50px;"></div>