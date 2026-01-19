<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'config.php'; 

// BASIC STATS (existing)
$stats = [
    'Client' => $conn->query("SELECT COUNT(*) as total FROM Client")->fetch_assoc()['total'],
    'Product' => $conn->query("SELECT COUNT(*) as total FROM Product")->fetch_assoc()['total'],
    'Supplier' => $conn->query("SELECT COUNT(*) as total FROM Supplier")->fetch_assoc()['total'],
    'Material' => $conn->query("SELECT COUNT(*) as total FROM Material")->fetch_assoc()['total'],
    'Order' => $conn->query("SELECT COUNT(*) as total FROM `Order`")->fetch_assoc()['total'],
    'Order_item' => $conn->query("SELECT COUNT(*) as total FROM Order_item")->fetch_assoc()['total']
];

// 🔥 ADVANCED REPORT #1: Orders per Client (TOP 5)
$orders_per_client = $conn->query("
    SELECT c.client_name, COUNT(o.order_id) as order_count
    FROM Client c 
    LEFT JOIN `Order` o ON c.client_id = o.client_id 
    GROUP BY c.client_id, c.client_name 
    ORDER BY order_count DESC 
    LIMIT 5
");

// 🔥 ADVANCED REPORT #2: Top Ordered Products (TOP 5)
$top_products = $conn->query("
    SELECT p.product_name, SUM(oi.quantity) as total_qty, COUNT(oi.order_item_id) as order_count
    FROM Product p 
    JOIN Order_item oi ON p.product_id = oi.product_id
    GROUP BY p.product_id, p.product_name 
    ORDER BY total_qty DESC 
    LIMIT 5
");

// 🔥 ADVANCED REPORT #3: Monthly Orders (Last 6 Months)
$monthly_orders = $conn->query("
    SELECT 
        DATE_FORMAT(order_date, '%Y-%m') as month,
        COUNT(*) as order_count
    FROM `Order` 
    WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(order_date, '%Y-%m')
    ORDER BY month DESC
");

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>📊 Advanced Reports - Manufacturing ERP</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
                <a href="index.php" class="btn btn-secondary btn-small">🏠 Dashboard</a>
                <a href="logout.php" class="btn btn-danger btn-small">🚪 Logout</a>
            </div>
            <h1>📊 Advanced Reports Dashboard</h1>
        </div>

        <!-- BASIC STATS -->
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-users"></i></div><div class="stat-info"><h3>Clients</h3><div class="stat-number"><?= $stats['Client'] ?></div></div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-box"></i></div><div class="stat-info"><h3>Products</h3><div class="stat-number"><?= $stats['Product'] ?></div></div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-file-invoice"></i></div><div class="stat-info"><h3>Orders</h3><div class="stat-number"><?= $stats['Order'] ?></div></div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-list-alt"></i></div><div class="stat-info"><h3>Order Items</h3><div class="stat-number"><?= $stats['Order_item'] ?></div></div></div>
        </div>

        <!-- 🔥 ADVANCED REPORTS SECTION -->
        <div class="reports-section">
            <!-- REPORT 1: Orders per Client -->
            <div class="report-card">
                <h3><i class="fas fa-chart-pie"></i> Top 5 Clients by Orders</h3>
                <div class="report-table">
                    <table>
                        <tr><th>Client</th><th>Orders</th></tr>
                        <?php while($row = $orders_per_client->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['client_name']) ?></td>
                            <td><strong><?= $row['order_count'] ?></strong></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>

            <!-- REPORT 2: Top Products -->
            <div class="report-card">
                <h3><i class="fas fa-trophy"></i> Top 5 Products (Total Quantity)</h3>
                <div class="report-table">
                    <table>
                        <tr><th>Product</th><th>Total Qty</th><th>Orders</th></tr>
                        <?php $top_products->data_seek(0); while($row = $top_products->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td><strong><?= $row['total_qty'] ?></strong></td>
                            <td><?= $row['order_count'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>

            <!-- REPORT 3: Monthly Trends -->
            <div class="report-card">
                <h3><i class="fas fa-chart-line"></i> Orders Last 6 Months</h3>
                <div class="report-table">
                    <table>
                        <tr><th>Month</th><th>Orders</th><th>Trend</th></tr>
                        <?php while($row = $monthly_orders->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('M Y', strtotime($row['month'].'-01')) ?></td>
                            <td><strong><?= $row['order_count'] ?></strong></td>
                            <td class="trend-<?= $row['order_count'] > 1 ? 'up' : 'down' ?>">
                                <?= $row['order_count'] > 1 ? '📈' : '📉' ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
