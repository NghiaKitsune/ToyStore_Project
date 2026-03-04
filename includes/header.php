<?php 
/**
 * YOYO Store - Modern Header Component
 * Refactored: Clean Code + Semantic HTML + Modern UX
 */

// Fix lỗi Session start trùng lặp
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function để tính số lượng giỏ hàng
function getCartCount() {
    return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
}

// Lấy thông tin user hiện tại
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['user_role'] ?? null;
$is_admin = ($user_role === 'admin');
$cart_count = getCartCount();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="YOYO Store - Thế giới đồ chơi chất lượng cao cho bé yêu">
    <meta name="theme-color" content="#667eea">
    
    <title>YOYO Store - Thế Giới Đồ Chơi</title>
    
    <!-- Preconnect to external domains for better performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    <!-- Modern Font: Inter (cleaner than Nunito) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom Styles with cache busting -->
    <link rel="stylesheet" href="assets/css/style_v2.css?v=<?php echo time(); ?>">
</head>

<body>
    <!-- ============================================
         HEADER - Modern Glassmorphism Navbar
         ============================================ -->
    <header class="header" role="banner">
        <nav class="navbar" role="navigation" aria-label="Main navigation">
            <div class="navbar__container">
                
                <!-- Logo -->
                <div class="navbar__logo">
                    <a href="index.php" class="logo-link" aria-label="YOYO Store Homepage">
                        <span class="logo-text">YOYO</span>
                        <span class="logo-text logo-text--accent">STORE</span>
                        <span class="logo-emoji" aria-hidden="true">🧸</span>
                    </a>
                </div>

                <!-- Hamburger Menu Toggle (Mobile) -->
                <button 
                    class="navbar__toggle" 
                    type="button"
                    aria-label="Toggle navigation menu"
                    aria-expanded="false"
                    aria-controls="navbarMenu"
                >
                    <span class="navbar__toggle-icon"></span>
                    <span class="navbar__toggle-icon"></span>
                    <span class="navbar__toggle-icon"></span>
                </button>

                <!-- Navigation Links -->
                <ul class="navbar__menu" id="navbarMenu" role="menubar">
                    
                    <!-- Home -->
                    <li class="navbar__item" role="none">
                        <a href="index.php?page=home" class="navbar__link" role="menuitem">
                            <i class="fas fa-home navbar__icon" aria-hidden="true"></i>
                            <span>Trang Chủ</span>
                        </a>
                    </li>

                    <!-- Products Dropdown -->
                    <li class="navbar__item navbar__item--dropdown" role="none">
                        <a 
                            href="index.php?page=products" 
                            class="navbar__link navbar__link--dropdown" 
                            role="menuitem"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <i class="fas fa-box navbar__icon" aria-hidden="true"></i>
                            <span>Sản Phẩm</span>
                            <i class="fas fa-chevron-down navbar__dropdown-arrow" aria-hidden="true"></i>
                        </a>
                        
                        <!-- Dropdown Menu -->
                        <ul class="navbar__dropdown" role="menu" aria-label="Product categories">
                            <li role="none">
                                <a href="index.php?page=products" class="navbar__dropdown-link" role="menuitem">
                                    <i class="fas fa-grip-horizontal" aria-hidden="true"></i>
                                    Tất cả sản phẩm
                                </a>
                            </li>
                            
                            <?php 
                            // Load danh mục động
                            if (function_exists('getActiveCategories')) {
                                $categories = getActiveCategories();
                                foreach ($categories as $category): 
                            ?>
                                <li role="none">
                                    <a 
                                        href="index.php?page=products&category_id=<?php echo (int)$category['id']; ?>" 
                                        class="navbar__dropdown-link"
                                        role="menuitem"
                                    >
                                        <i class="fas fa-tag" aria-hidden="true"></i>
                                        <?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </li>
                            <?php 
                                endforeach;
                            }
                            ?>
                        </ul>
                    </li>

                    <!-- Cart -->
                    <li class="navbar__item" role="none">
                        <a href="index.php?page=cart" class="navbar__link navbar__link--cart" role="menuitem">
                            <span class="navbar__cart-wrapper">
                                <i class="fas fa-shopping-cart navbar__icon" aria-hidden="true"></i>
                                <span>Giỏ Hàng</span>
                                <?php if ($cart_count > 0): ?>
                                    <span 
                                        class="navbar__cart-badge" 
                                        id="cartCount"
                                        aria-label="<?php echo $cart_count; ?> items in cart"
                                    >
                                        <?php echo $cart_count; ?>
                                    </span>
                                <?php endif; ?>
                            </span>
                        </a>
                    </li>

                    <!-- Divider (visual only) -->
                    <li class="navbar__divider" role="separator" aria-hidden="true"></li>

                    <?php if ($user_id): ?>
                        <!-- Admin Dashboard (if admin) -->
                        <?php if ($is_admin): ?>
                            <li class="navbar__item" role="none">
                                <a href="admin/dashboard.php" class="navbar__link navbar__link--admin" role="menuitem">
                                    <i class="fas fa-shield-alt navbar__icon" aria-hidden="true"></i>
                                    <span>Quản Trị</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- User Account -->
                        <li class="navbar__item" role="none">
                            <a href="index.php?page=profile" class="navbar__link" role="menuitem">
                                <i class="fas fa-user navbar__icon" aria-hidden="true"></i>
                                <span>Tài Khoản</span>
                            </a>
                        </li>

                        <!-- Logout -->
                        <li class="navbar__item" role="none">
                            <a href="auth/logout.php" class="navbar__link navbar__link--logout" role="menuitem">
                                <i class="fas fa-sign-out-alt navbar__icon" aria-hidden="true"></i>
                                <span>Đăng Xuất</span>
                            </a>
                        </li>

                    <?php else: ?>
                        <!-- Login Button -->
                        <li class="navbar__item" role="none">
                            <a href="index.php?page=login" class="navbar__link navbar__link--primary" role="menuitem">
                                <i class="fas fa-sign-in-alt navbar__icon" aria-hidden="true"></i>
                                <span>Đăng Nhập</span>
                            </a>
                        </li>
                    <?php endif; ?>

                </ul><!-- /.navbar__menu -->

            </div><!-- /.navbar__container -->
        </nav><!-- /.navbar -->
    </header><!-- /.header -->

    <!-- Toast Notification Container -->
    <div id="toastBox" class="toast-container" role="status" aria-live="polite" aria-atomic="true"></div>

    <!-- Main Content Area -->
    <main class="main-content" role="main">
        <!-- Content được load từ các page khác -->
