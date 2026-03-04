<?php
// pages/forgot_password.php
?>

<div class="auth-wrapper">
    <div class="auth-container">
        <h2 class="auth-title">Quên Mật Khẩu? 🔑</h2>
        <p style="margin-bottom: 20px; color: #666;">Nhập email của bạn, chúng tôi sẽ gửi link để đặt lại mật khẩu.</p>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="auth/send_reset_process.php" method="POST">
            <div class="form-group">
                <label for="email">Email đăng ký</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" required>
            </div>

            <button type="submit" class="btn-auth">Gửi Link Reset</button>
        </form>

        <div class="auth-link">
            <a href="index.php?page=login">← Quay lại Đăng nhập</a>
        </div>
    </div>
</div>