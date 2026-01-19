<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'config.php'; 

// Get LIVE stats for dashboard
$stats = [
    'Client' => 0, 
    'Product' => 0, 
    'Supplier' => 0, 
    'Material' => 0, 
    'Order' => 0,
    'Order_item' => 0
];

$tables = ['Client', 'Product', 'Supplier', 'Material', 'Order', 'Order_item'];
foreach ($tables as $table) {
    $result = $conn->query("SELECT COUNT(*) as count FROM `$table`");
    $stats[$table] = $result ? $result->fetch_assoc()['count'] : 0;
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>🏭 Manufacturing ERP Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- HEADER WITH USER INFO + LOGOUT -->
        <div class="header">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
                <a href="logout.php" class="btn btn-danger btn-small">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
            <h1>🏭 Manufacturing ERP System</h1>
            <p>Complete Factory Management - Orders to Delivery</p>
        </div>
        
        <!-- LIVE STATS GRID -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h3>Clients</h3>
                    <div class="stat-number"><?= $stats['Client'] ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-box"></i></div>
                <div class="stat-info">
                    <h3>Products</h3>
                    <div class="stat-number"><?= $stats['Product'] ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-file-invoice"></i></div>
                <div class="stat-info">
                    <h3>Orders</h3>
                    <div class="stat-number"><?= $stats['Order'] ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-list-alt"></i></div>
                <div class="stat-info">
                    <h3>Order Items</h3>
                    <div class="stat-number"><?= $stats['Order_item'] ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-truck"></i></div>
                <div class="stat-info">
                    <h3>Suppliers</h3>
                    <div class="stat-number"><?= $stats['Supplier'] ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-cubes"></i></div>
                <div class="stat-info">
                    <h3>Materials</h3>
                    <div class="stat-number"><?= $stats['Material'] ?></div>
                </div>
            </div>
        </div>

        <!-- NAVIGATION CARDS -->
        <div class="nav-grid">
            <a href="clients.php" class="nav-card clients">
                <div class="nav-icon">👥</div>
                <div class="nav-title">Manage Clients</div>
                <div class="nav-stat"><?= $stats['Client'] ?></div>
            </a>

            <a href="products.php" class="nav-card products">
                <div class="nav-icon">📦</div>
                <div class="nav-title">Manage Products</div>
                <div class="nav-stat"><?= $stats['Product'] ?></div>
            </a>

            <a href="orders.php" class="nav-card orders">
                <div class="nav-icon">📋</div>
                <div class="nav-title">Manage Orders</div>
                <div class="nav-stat"><?= $stats['Order'] ?></div>
            </a>

            <a href="order_items.php" class="nav-card order-items">
                <div class="nav-icon">📦</div>
                <div class="nav-title">Order Items</div>
                <div class="nav-stat"><?= $stats['Order_item'] ?></div>
            </a>

            <a href="suppliers.php" class="nav-card suppliers">
                <div class="nav-icon">🏭</div>
                <div class="nav-title">Manage Suppliers</div>
                <div class="nav-stat"><?= $stats['Supplier'] ?></div>
            </a>

            <a href="materials.php" class="nav-card materials">
                <div class="nav-icon">🧱</div>
                <div class="nav-title">Manage Materials</div>
                <div class="nav-stat"><?= $stats['Material'] ?></div>
            </a>

            <a href="reports.php" class="nav-card reports">
                <div class="nav-icon">📊</div>
                <div class="nav-title">Detailed Reports</div>
            </a>
        </div>
    </div>
</body>
</html>
