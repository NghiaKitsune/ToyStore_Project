<?php
// admin/orders.php
require_once 'check_admin.php'; // Bảo vệ

$db = Database::getInstance()->getConnection();

// Lấy danh sách đơn hàng kèm tên khách hàng
$sql = "SELECT o.*, u.fullname 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC";
$orders = $db->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Đơn Hàng - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-header { background: #2c3e50; color: #fff; padding: 15px 0; }
        .admin-nav { display: flex; justify-content: space-between; align-items: center; }
        .admin-nav a { color: #fff; text-decoration: none; margin-left: 20px; }
        .table-admin { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-top: 20px; }
        .table-admin th, .table-admin td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        .table-admin th { background: #ecf0f1; }
        
        /* Badge trạng thái */
        .status-badge { padding: 5px 10px; border-radius: 12px; font-size: 0.8rem; color: #fff; font-weight: bold; }
        .status-pending { background: #f39c12; }
        .status-processing { background: #3498db; }
        .status-shipped { background: #9b59b6; }
        .status-delivered { background: #2ecc71; }
        .status-cancelled { background: #e74c3c; }
    </style>
</head>
<body style="background: #f4f6f7;">

    <header class="admin-header">
        <div class="container admin-nav">
            <h2><i class="fas fa-boxes"></i> Quản Lý Đơn Hàng</h2>
            <div>
                <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Về Dashboard</a>
            </div>
        </div>
    </header>

    <main class="container">
        <h3 style="margin-top: 30px; color: #2c3e50;">Danh Sách Đơn Hàng (<?php echo count($orders); ?>)</h3>

        <table class="table-admin">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thanh toán</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>#<?php echo $o['id']; ?></td>
                        <td><strong><?php echo escape($o['fullname']); ?></strong></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></td>
                        <td style="color: #c0392b; font-weight: bold;">$<?php echo number_format($o['total_amount'], 2); ?></td>
                        
                        <td>
                            <?php 
                                $s = $o['order_status'];
                                $class = 'status-pending';
                                if($s == 'processing') $class = 'status-processing';
                                if($s == 'shipped') $class = 'status-shipped';
                                if($s == 'delivered') $class = 'status-delivered';
                                if($s == 'cancelled') $class = 'status-cancelled';
                                
                                // Dịch sang tiếng Việt
                                $status_map = [
                                    'pending' => 'Chờ xử lý',
                                    'processing' => 'Đang đóng gói',
                                    'shipped' => 'Đang giao',
                                    'delivered' => 'Đã giao',
                                    'cancelled' => 'Đã hủy'
                                ];
                            ?>
                            <span class="status-badge <?php echo $class; ?>">
                                <?php echo isset($status_map[$s]) ? $status_map[$s] : $s; ?>
                            </span>
                        </td>

                        <td>
                            <?php if($o['payment_status'] == 'paid'): ?>
                                <span style="color: green;"><i class="fas fa-check"></i> Đã thanh toán</span>
                            <?php else: ?>
                                <span style="color: #f39c12;"><i class="fas fa-clock"></i> Chưa thanh toán</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a href="order_detail.php?id=<?php echo $o['id']; ?>" class="btn-sm btn-update" style="text-decoration: none; padding: 6px 12px;">
                                <i class="fas fa-eye"></i> Xem & Xử lý
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

</body>
</html>