<?php
// pages/thank_you.php
if (!isset($_GET['order_id'])) {
    redirect('index.php');
}
?>

<div class="container" style="text-align: center; padding: 60px 20px;">
    <div style="color: var(--secondary-color); font-size: 5rem; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i>
    </div>
    
    <h1 style="color: var(--primary-color);">Đặt Hàng Thành Công! 🎉</h1>
    <p style="font-size: 1.2rem; margin: 20px 0;">
        Cảm ơn bạn đã mua sắm tại YOYO Store.<br>
        Mã đơn hàng của bạn là: <strong>#<?php echo intval($_GET['order_id']); ?></strong>
    </p>
    
    <div style="margin-top: 30px;">
        <a href="index.php?page=products" class="btn-checkout" style="background: var(--text-color);">Tiếp tục mua sắm</a>
        <a href="index.php?page=profile" class="btn-checkout">Xem lịch sử đơn hàng</a>
    </div>
</div>