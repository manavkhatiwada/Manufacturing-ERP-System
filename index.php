<?php 
include 'config.php'; 
$stats = ['Client' => 0, 'Product' => 0, 'Supplier' => 0, 'Material' => 0, '`Order`'=>0];
$tables = array_keys(array_slice($stats, 0, 4, true));
foreach ($tables as $table) {
    $result = $conn->query("SELECT COUNT(*) as count FROM $table");
    $stats[$table] = $result ? $result->fetch_assoc()['count'] : 0;
}
$orders_result = $conn->query("SELECT COUNT(*) as count FROM `Order`");
$stats['`Order`'] = $orders_result ? $orders_result->fetch_assoc()['count'] : 0;
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manufacturing ERP Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏭 Manufacturing ERP System</h1>
            <p>Complete Factory Management - Orders to Delivery</p>
        </div>
        
        <div class="nav-grid">
            <a href="clients.php" class="nav-card clients">
                <div class="nav-icon">👥</div>
                <div class="nav-title">Manage Clients</div>
                <div class="stat"><?= $stats['Client'] ?></div>
            </a>
            
            <a href="products.php" class="nav-card products">
                <div class="nav-icon">📦</div>
                <div class="nav-title">Manage Products</div>
                <div class="stat"><?= $stats['Product'] ?></div>
            </a>
            
            <a href="suppliers.php" class="nav-card suppliers">
                <div class="nav-icon">🏭</div>
                <div class="nav-title">Manage Suppliers</div>
                <div class="stat"><?= $stats['Supplier'] ?></div>
            </a>
            
            <a href="materials.php" class="nav-card materials">
                <div class="nav-icon">🔩</div>
                <div class="nav-title">Manage Materials</div>
                <div class="stat"><?= $stats['Material'] ?></div>
            </a>
            
            <a href="orders.php" class="nav-card orders">
                <div class="nav-icon">📋</div>
                <div class="nav-title">Manage Orders</div>
                <div class="stat"><?= $stats['`Order`'] ?></div>
            </a>
            
            <a href="reports.php" class="nav-card reports">
                <div class="nav-icon">📊</div>
                <div class="nav-title">View Reports</div>
            </a>
        </div>
    </div>
</body>
</html>
