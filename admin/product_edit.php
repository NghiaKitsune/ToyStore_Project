<?php
// admin/product_edit.php
require_once 'check_admin.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);
$db = Database::getInstance()->getConnection();

// 1. Xử lý CẬP NHẬT (Khi form được submit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $cat_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $sale_price = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : null; // Mới thêm: Giá sale
    $stock = intval($_POST['stock']);
    $desc = trim($_POST['description']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    // Logic Ảnh: Mặc định lấy ảnh cũ từ input hidden
    $image_url = $_POST['current_image'];

    // Nếu có upload ảnh mới
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        
        if (in_array(strtolower($ext), $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES["image"]["tmp_name"], "../assets/images/" . $new_filename)) {
                $image_url = $new_filename; // Cập nhật tên ảnh mới
                // (Optional) Xóa ảnh cũ trên server để tiết kiệm dung lượng
            }
        }
    }

    // Update SQL
    try {
        $sql = "UPDATE products SET 
                category_id = ?, name = ?, price = ?, sale_price = ?, 
                stock_qty = ?, description = ?, image_url = ?, is_featured = ? 
                WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$cat_id, $name, $price, $sale_price, $stock, $desc, $image_url, $is_featured, $id]);
        
        $msg = "Cập nhật thành công!";
    } catch (PDOException $e) {
        $error = "Lỗi: " . $e->getMessage();
    }
}

// 2. Lấy thông tin sản phẩm hiện tại để điền vào form
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) die("Sản phẩm không tồn tại!");

// Lấy danh mục
$cats = $db->query("SELECT * FROM categories")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Sản Phẩm: <?php echo escape($p['name']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: #f4f6f7; padding: 40px;">

    <div class="auth-container" style="max-width: 800px; margin: 0 auto; text-align: left;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="color: #2c3e50;">Chỉnh Sửa Sản Phẩm</h2>
            <a href="dashboard.php" style="text-decoration: none; color: #666;"><i class="fas fa-arrow-left"></i> Quay lại</a>
        </div>
        
        <?php if (isset($msg)): ?>
            <div class="alert alert-success"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <div style="display: flex; gap: 30px;">
                <div style="flex: 2;">
                    <div class="form-group">
                        <label>Tên sản phẩm:</label>
                        <input type="text" name="name" class="form-control" value="<?php echo escape($p['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Danh mục:</label>
                        <select name="category_id" class="form-control">
                            <?php foreach ($cats as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo ($p['category_id'] == $c['id']) ? 'selected' : ''; ?>>
                                    <?php echo escape($c['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Giá Gốc ($):</label>
                            <input type="number" name="price" step="0.01" class="form-control" value="<?php echo $p['price']; ?>" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Giá Sale (Tùy chọn):</label>
                            <input type="number" name="sale_price" step="0.01" class="form-control" value="<?php echo $p['sale_price']; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Mô tả chi tiết:</label>
                        <textarea name="description" class="form-control" rows="6"><?php echo escape($p['description']); ?></textarea>
                    </div>
                </div>

                <div style="flex: 1; border-left: 1px solid #eee; padding-left: 30px;">
                    <div class="form-group">
                        <label>Ảnh hiện tại:</label>
                        <div style="margin: 10px 0;">
                            <?php $img = !empty($p['image_url']) ? "../assets/images/".$p['image_url'] : "https://placehold.co/100"; ?>
                            <img src="<?php echo $img; ?>" style="width: 100%; border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                        <input type="hidden" name="current_image" value="<?php echo $p['image_url']; ?>">
                        
                        <label style="font-size: 0.9rem; color: #666;">Đổi ảnh mới (nếu cần):</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label>Tồn kho:</label>
                        <input type="number" name="stock" class="form-control" value="<?php echo $p['stock_qty']; ?>" required>
                    </div>

                    <div class="form-group" style="background: #f9f9f9; padding: 15px; border-radius: 8px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" name="is_featured" value="1" <?php echo $p['is_featured'] ? 'checked' : ''; ?> style="width: 20px; height: 20px; margin-right: 10px;">
                            <strong>Sản phẩm nổi bật</strong>
                        </label>
                        <small style="color: #666; display: block; margin-top: 5px;">Sẽ hiện lên trang chủ.</small>
                    </div>

                    <button type="submit" class="btn-auth" style="background: #3498db; margin-top: 20px;">
                        <i class="fas fa-save"></i> Lưu Thay Đổi
                    </button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>