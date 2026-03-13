<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="max-width: 400px; margin: 0 auto;">
    <h2>Login to Your Account</h2>

    <?php if (isset($_SESSION['error'])): ?>
        <p style="color: red; font-weight: bold;">
            <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']); // Xóa lỗi sau khi đã hiển thị
            ?>
        </p>
    <?php endif; ?>

    <form action="/ToyStore_Project/public/login" method="POST">
        <div style="margin-bottom: 15px;">
            <label for="email">Email Address:</label><br>
            <input type="email" id="email" name="email" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required style="width: 100%; padding: 8px;">
        </div>
        
        <button type="submit" style="padding: 10px 20px; background-color: #333; color: white; border: none; cursor: pointer;">
            Login
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>