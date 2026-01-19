<?php 
include 'config.php'; 

// Get dashboard stats
$orders_count = $conn->query("SELECT COUNT(*) as total FROM `Order`")->fetch_assoc()['total'];
$clients_count = $conn->query("SELECT COUNT(*) as total FROM Client")->fetch_assoc()['total'];
$products_count = $conn->query("SELECT COUNT(*) as total FROM Product")->fetch_assoc()['total'];
$suppliers_count = $conn->query("SELECT COUNT(*) as total FROM Supplier")->fetch_assoc()['total'];
$materials_count = $conn->query("SELECT COUNT(*) as total FROM Material")->fetch_assoc()['total'];
$order_items_count = $conn->query("SELECT COUNT(*) as total FROM Order_item")->fetch_assoc()['total'];

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>📊 Reports Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <a href="index.php" class="back-btn">
                <i class="fas fa-home"></i> Home
            </a>
            <h1>📊 Reports Dashboard</h1>
        </div>

        <div class="content">
            <!-- STATS CARDS -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Orders</h3>
                        <div class="stat-number"><?= $orders_count ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Clients</h3>
                        <div class="stat-number"><?= $clients_count ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Products</h3>
                        <div class="stat-number"><?= $products_count ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Suppliers</h3>
                        <div class="stat-number"><?= $suppliers_count ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-cubes"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Materials</h3>
                        <div class="stat-number"><?= $materials_count ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-list-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Order Items</h3>
                        <div class="stat-number"><?= $order_items_count ?></div>
                    </div>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="links">
                <a href="clients.php" class="btn btn-secondary"><i class="fas fa-users"></i> Manage Clients</a>
                <a href="products.php" class="btn btn-secondary"><i class="fas fa-box"></i> Manage Products</a>
                <a href="orders.php" class="btn btn-secondary"><i class="fas fa-file-invoice"></i> Manage Orders</a>
                <a href="suppliers.php" class="btn btn-secondary"><i class="fas fa-truck"></i> Manage Suppliers</a>
                <a href="materials.php" class="btn btn-secondary"><i class="fas fa-cubes"></i> Manage Materials</a>
            </div>
        </div>
    </div>
</body>
</html>
