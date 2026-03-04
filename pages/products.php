<?php
// pages/products.php - VERSION 3.0 (Pagination Final)

$db = Database::getInstance()->getConnection();

// --- 1. NHẬN THAM SỐ ĐẦU VÀO ---
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// Tham số phân trang
$page_num = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1; // Mặc định trang 1
$limit = 12; // Số sản phẩm mỗi trang
$offset = ($page_num - 1) * $limit;

// --- 2. XÂY DỰNG QUERY ĐỘNG ---

// Phần điều kiện WHERE (Dùng chung cho cả Query đếm và Query lấy dữ liệu)
$where_clause = "WHERE p.deleted_at IS NULL AND c.active = 1";
$params = [];

if (!empty($keyword)) {
    $where_clause .= " AND p.name LIKE ?";
    $params[] = "%$keyword%";
}

if ($category_id > 0) {
    $where_clause .= " AND p.category_id = ?";
    $params[] = $category_id;
}

// --- 3. QUERY 1: ĐẾM TỔNG SỐ SẢN PHẨM (Để tính số trang) ---
$sql_count = "SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.category_id = c.id $where_clause";
$stmt_count = $db->prepare($sql_count);
$stmt_count->execute($params);
$total_rows = $stmt_count->fetchColumn();
$total_pages = ceil($total_rows / $limit); // Làm tròn lên (ví dụ 13 sp / 12 = 1.08 -> 2 trang)

// --- 4. QUERY 2: LẤY DỮ LIỆU HIỂN THỊ (Có Limit & Offset) ---
$sql_data = "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             $where_clause";

// Sorting
switch ($sort) {
    case 'price_asc': $sql_data .= " ORDER BY p.price ASC"; break;
    case 'price_desc': $sql_data .= " ORDER BY p.price DESC"; break;
    default: $sql_data .= " ORDER BY p.id DESC"; break;
}

// Pagination Logic (Quan trọng)
$sql_data .= " LIMIT $limit OFFSET $offset";

$stmt = $db->prepare($sql_data);
$stmt->execute($params);
$products = $stmt->fetchAll();

// --- HÀM HỖ TRỢ TẠO URL ---
// Giữ lại keyword, category, sort khi bấm sang trang khác
function get_pagination_url($page) {
    $params = $_GET; // Lấy toàn bộ tham số hiện tại trên URL
    $params['page_num'] = $page; // Cập nhật số trang mới
    return "index.php?" . http_build_query($params);
}
?>

<div class="page-title">
    <h1><?php echo $category_id > 0 ? 'Danh mục' : 'Cửa Hàng'; ?></h1>
</div>

<div class="container">
    <div class="filter-toolbar">
        <form action="index.php" method="GET" class="search-form">
            <input type="hidden" name="page" value="products">
            <?php if($category_id > 0): ?> <input type="hidden" name="category_id" value="<?php echo $category_id; ?>"> <?php endif; ?>
            <input type="text" name="keyword" class="form-control search-input" placeholder="Tìm đồ chơi..." value="<?php echo escape($keyword); ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i></button>
        </form>

        <form action="index.php" method="GET" class="filter-options">
            <input type="hidden" name="page" value="products">
            <input type="hidden" name="keyword" value="<?php echo escape($keyword); ?>">
            
            <select name="category_id" class="filter-select" onchange="this.form.submit()">
                <option value="0">-- Tất cả danh mục --</option>
                <?php 
                    if(function_exists('getActiveCategories')):
                        $cats = getActiveCategories();
                        foreach($cats as $c): 
                ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo ($category_id == $c['id']) ? 'selected' : ''; ?>>
                        <?php echo escape($c['name']); ?>
                    </option>
                <?php endforeach; endif; ?>
            </select>

            <select name="sort" class="filter-select" onchange="this.form.submit()">
                <option value="newest" <?php echo ($sort == 'newest') ? 'selected' : ''; ?>>Mới nhất</option>
                <option value="price_asc" <?php echo ($sort == 'price_asc') ? 'selected' : ''; ?>>Giá tăng dần</option>
                <option value="price_desc" <?php echo ($sort == 'price_desc') ? 'selected' : ''; ?>>Giá giảm dần</option>
            </select>
        </form>
    </div>

    <p style="margin-bottom: 20px; color: #666;">
        Hiển thị <strong><?php echo count($products); ?></strong> / <strong><?php echo $total_rows; ?></strong> sản phẩm
        (Trang <?php echo $page_num; ?>/<?php echo $total_pages ?: 1; ?>)
    </p>

    <div class="product-grid">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $p): ?>
                <?php 
                    $is_sale = !empty($p['sale_price']) && $p['sale_price'] < $p['price'];
                    $img_src = getProductImage($p['image_url']);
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
                        <a href="index.php?page=product_detail&id=<?php echo $p['id']; ?>" class="card-title"><?php echo escape($p['name']); ?></a>
                        <div class="card-price">
                            <?php if ($is_sale): ?>
                                <span class="price-original">$<?php echo number_format($p['price'], 2); ?></span>
                                <span class="price-current">$<?php echo number_format($p['sale_price'], 2); ?></span>
                            <?php else: ?>
                                <span class="price-current">$<?php echo number_format($p['price'], 2); ?></span>
                            <?php endif; ?>
                        </div>
                        <button onclick="addToCart(<?php echo $p['id']; ?>)" class="btn-add-cart" style="border:none; cursor:pointer; font-size:1rem; font-family: inherit;">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                <h3>Không tìm thấy sản phẩm nào!</h3>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page_num > 1): ?>
                <a href="<?php echo get_pagination_url($page_num - 1); ?>" class="page-link">&laquo; Trước</a>
            <?php else: ?>
                <span class="page-link disabled">&laquo; Trước</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="<?php echo get_pagination_url($i); ?>" class="page-link <?php echo ($i == $page_num) ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page_num < $total_pages): ?>
                <a href="<?php echo get_pagination_url($page_num + 1); ?>" class="page-link">Sau &raquo;</a>
            <?php else: ?>
                <span class="page-link disabled">Sau &raquo;</span>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>