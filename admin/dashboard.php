<?php
// admin/dashboard.php
require_once 'check_admin.php';
$db = Database::getInstance()->getConnection();

// --- 1. DATA LAYER (PHP LOGIC) ---

// KPIs
$stats = [
    'products' => $db->query("SELECT COUNT(*) FROM products WHERE deleted_at IS NULL")->fetchColumn(),
    'orders'   => $db->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'users'    => $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
    'revenue'  => $db->query("SELECT SUM(total_amount) FROM orders WHERE order_status = 'delivered'")->fetchColumn() ?: 0
];

// Data cho biểu đồ tròn
$status_data = $db->query("SELECT order_status, COUNT(*) as count FROM orders GROUP BY order_status")->fetchAll(PDO::FETCH_KEY_PAIR);

// Data cho biểu đồ cột (Doanh thu 7 ngày)
$sql_revenue = "SELECT DATE(created_at) as date, SUM(total_amount) as total 
                FROM orders 
                WHERE created_at >= DATE(NOW()) - INTERVAL 7 DAY 
                GROUP BY DATE(created_at) 
                ORDER BY date ASC";
$revenue_rows = $db->query($sql_revenue)->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$values = [];
foreach ($revenue_rows as $r) {
    $labels[] = date('d/m', strtotime($r['date']));
    $values[] = $r['total'];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - YOYO Store</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="background: #f4f6f7;">

    <header class="admin-header">
        <div class="container admin-nav">
            <h2><i class="fas fa-chart-line"></i> Dashboard</h2>
            <div>
                <span>Hi, <?php echo escape($_SESSION['user_name']); ?></span>
                <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Web</a>
                <a href="../auth/logout.php" style="color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Thoát</a>
            </div>
        </div>
    </header>

    <main class="container">
        
        <div class="kpi-grid">
            <div class="kpi-card kpi-revenue">
                <div class="kpi-info">
                    <p>Doanh Thu</p>
                    <h3>$<?php echo number_format($stats['revenue']); ?></h3>
                </div>
                <div class="kpi-icon"><i class="fas fa-dollar-sign"></i></div>
            </div>

            <div class="kpi-card kpi-orders">
                <div class="kpi-info">
                    <p>Tổng Đơn</p>
                    <h3><?php echo number_format($stats['orders']); ?></h3>
                </div>
                <div class="kpi-icon"><i class="fas fa-shopping-bag"></i></div>
            </div>

            <div class="kpi-card kpi-products">
                <div class="kpi-info">
                    <p>Sản Phẩm</p>
                    <h3><?php echo number_format($stats['products']); ?></h3>
                </div>
                <div class="kpi-icon"><i class="fas fa-box-open"></i></div>
            </div>

            <div class="kpi-card kpi-customers">
                <div class="kpi-info">
                    <p>Khách Hàng</p>
                    <h3><?php echo number_format($stats['users']); ?></h3>
                </div>
                <div class="kpi-icon"><i class="fas fa-users"></i></div>
            </div>
        </div>

        <div class="charts-container">
            <div class="chart-box">
                <h3 class="chart-title">Doanh Thu 7 Ngày Qua 📈</h3>
                <canvas id="revenueChart"></canvas>
            </div>

            <div class="chart-box">
                <h3 class="chart-title">Tỷ Lệ Đơn Hàng 🍰</h3>
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <h3 class="chart-title">Quản Lý Nhanh</h3>
        <div style="display: flex; gap: 15px;">
            <a href="product_add.php" class="btn-auth" style="width: auto; background: #2c3e50;">
                <i class="fas fa-plus"></i> Thêm Sản Phẩm
            </a>
            <a href="orders.php" class="btn-auth" style="width: auto; background: #27ae60;">
                <i class="fas fa-list"></i> Quản Lý Đơn Hàng
            </a>
        </div>

    </main>

    <script>
        // Inject data from PHP to JS
        const revenueLabels = <?php echo json_encode($labels); ?>;
        const revenueData = <?php echo json_encode($values); ?>;
        const statusData = <?php echo json_encode($status_data); ?>;

        // 1. Revenue Chart
        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Doanh thu ($)',
                    data: revenueData,
                    backgroundColor: 'rgba(52, 152, 219, 0.6)',
                    borderColor: '#2980b9',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true } }
            }
        });

        // 2. Status Chart
        const statusColors = {
            'pending': '#f39c12', 'processing': '#3498db',
            'shipped': '#9b59b6', 'delivered': '#2ecc71', 'cancelled': '#e74c3c'
        };
        
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusData),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: Object.keys(statusData).map(k => statusColors[k] || '#999'),
                    hoverOffset: 4
                }]
            }
        });
    </script>
</body>
</html>