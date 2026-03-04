<?php
require_once 'check_admin.php';

$db = Database::getInstance()->getConnection();

// Lấy danh mục để hiển thị trong select box
$cats = $db->query("SELECT * FROM categories WHERE active = 1")->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $cat_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $desc = trim($_POST['description']);
    
    // Tạo Slug tự động (đơn giản)
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    // Xử lý Upload Ảnh
    $image_url = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/";
        // Đặt tên file ngẫu nhiên để tránh trùng
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;

        // Cho phép các đuôi ảnh
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array(strtolower($file_extension), $allowed)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = $new_filename;
            } else {
                $error = "Không thể lưu file ảnh. Kiểm tra quyền thư mục assets/images!";
            }
        } else {
            $error = "Chỉ chấp nhận file ảnh (JPG, PNG, WEBP)!";
        }
    }

    if (empty($error)) {
        try {
            $sql = "INSERT INTO products (category_id, name, slug, price, stock_qty, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$cat_id, $name, $slug, $price, $stock, $desc, $image_url]);
            $success = "Thêm sản phẩm thành công!";
        } catch (PDOException $e) {
            $error = "Lỗi Database: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sản Phẩm - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background: #f4f6f7; padding: 40px;">
    
    <div class="auth-container" style="max-width: 600px; margin: 0 auto; text-align: left;">
        <h2 style="margin-bottom: 20px; color: #2c3e50;">Thêm Sản Phẩm Mới</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <p><a href="dashboard.php">← Quay lại danh sách</a></p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tên sản phẩm:</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Danh mục:</label>
                <select name="category_id" class="form-control">
                    <?php foreach ($cats as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Giá ($):</label>
                    <input type="number" name="price" step="0.01" class="form-control" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Tồn kho:</label>
                    <input type="number" name="stock" class="form-control" value="100" required>
                </div>
            </div>

            <div class="form-group">
                <label>Hình ảnh:</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>

            <div class="form-group">
                <label>Mô tả chi tiết:</label>
                <textarea name="description" class="form-control" rows="5"></textarea>
            </div>

            <button type="submit" class="btn-auth" style="background: #27ae60;">Lưu Sản Phẩm</button>
            <a href="dashboard.php" style="display: block; text-align: center; margin-top: 15px; color: #666;">Hủy bỏ</a>
        </form>
    </div>

</body>
</html>