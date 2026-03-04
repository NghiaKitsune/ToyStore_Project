<div class="auth-wrapper">
    <div class="auth-container">
        <h2 class="auth-title">Đăng Nhập 🔐</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="auth/login_process.php" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="Nhập email của bạn">
            </div>

            <div class="form-group" style="margin-bottom: 5px;"> 
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Nhập mật khẩu">
            </div>

            <div class="forgot-pass-container">
                <a href="index.php?page=forgot_password">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="btn-auth">Đăng Nhập</button>
        </form>

        <div class="auth-link">
            Chưa có tài khoản? <a href="index.php?page=register">Đăng ký mới</a>
        </div>
    </div>
</div>