<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include 'config.php'; 

$message = '';
if ($_POST && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $stmt = $conn->prepare("INSERT INTO Order_item (order_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $_POST['order_id'], $_POST['product_id'], $_POST['quantity']);
        if ($stmt->execute()) {
            $message = "✅ Order item added! ID: " . $conn->insert_id;
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
    }
    
    if ($_POST['action'] == 'delete') {
        $stmt = $conn->prepare("DELETE FROM Order_item WHERE order_item_id = ?");
        $stmt->bind_param("i", $_POST['order_item_id']);
        if ($stmt->execute()) {
            $message = "✅ Order item deleted!";
        }
    }
}

// Dropdown data
$orders_result = $conn->query("SELECT order_id, client_id FROM `Order`");
$products_result = $conn->query("SELECT product_id, product_name FROM Product");

// Order items with names
$items_result = $conn->query("
    SELECT oi.*, o.client_id, p.product_name 
    FROM Order_item oi
    JOIN `Order` o ON oi.order_id = o.order_id
    JOIN Product p ON oi.product_id = p.product_id
    ORDER BY oi.order_item_id DESC
");

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>📦 Order Items Management</title>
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
            <h1>📦 Order Items</h1>
        </div>

        <div class="content">
            <!-- MESSAGE -->
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $message ?>
                </div>
            <?php endif; ?>

            <!-- ADD ORDER ITEM FORM -->
            <div class="card">
                <h2><i class="fas fa-plus"></i> Add Order Item</h2>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Order</label>
                            <select name="order_id" required>
                                <option value="">Select Order</option>
                                <?php 
                                $orders_result->data_seek(0);
                                while ($order = $orders_result->fetch_assoc()): ?>
                                <option value="<?= $order['order_id'] ?>">Order #<?= $order['order_id'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Product</label>
                            <select name="product_id" required>
                                <option value="">Select Product</option>
                                <?php 
                                $products_result->data_seek(0);
                                while ($product = $products_result->fetch_assoc()): ?>
                                <option value="<?= $product['product_id'] ?>"><?= htmlspecialchars($product['product_name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Quantity</label>
                            <input type="number" name="quantity" value="1" min="1" required>
                        </div>
                        
                        <button type="submit" name="action" value="add" class="btn btn-primary">
                            ➕ Add Item
                        </button>
                    </div>
                </form>
            </div>

            <!-- ORDER ITEMS TABLE -->
            <div class="card">
                <h2>Order Items (<?= $items_result->num_rows ?>)</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Order</th>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $items_result->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?= $row['order_item_id'] ?></strong></td>
                                <td>Order #<?= $row['order_id'] ?></td>
                                <td><?= htmlspecialchars($row['product_name']) ?></td>
                                <td><strong><?= $row['quantity'] ?></strong></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="order_item_id" value="<?= $row['order_item_id'] ?>">
                                        <button type="submit" name="action" value="delete" 
                                                class="btn btn-danger btn-small"
                                                onclick="return confirm('Remove <?= htmlspecialchars($row['product_name']) ?>?')">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- BACK LINKS -->
            <div class="links">
                <a href="index.php" class="btn btn-secondary"><i class="fas fa-home"></i> Dashboard</a>
                <a href="orders.php" class="btn btn-secondary"><i class="fas fa-file-invoice"></i> Orders</a>
            </div>
        </div>
    </div>
</body>
</html>
