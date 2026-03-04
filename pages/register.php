<div class="auth-wrapper">
    <div class="auth-container">
        <h2 class="auth-title">Đăng Ký 🚀</h2>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="auth/register_process.php" method="POST">
            <div class="form-group">
                <label for="fullname">Họ và Tên</label>
                <input type="text" id="fullname" name="fullname" class="form-control" placeholder="Ví dụ: Nguyen Van A" required>
            </div>

            <div class="form-group">
                <label for="email">Địa chỉ Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" required>
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Ít nhất 6 ký tự" required minlength="6">
            </div>

            <button type="submit" class="btn-auth">Tạo Tài Khoản</button>
        </form>

        <div class="auth-link">
            Đã có tài khoản? <a href="index.php?page=login">Đăng nhập ngay</a>
        </div>
    </div>
</div>