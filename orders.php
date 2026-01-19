<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include 'config.php'; 
$message = '';

// ADD NEW ORDER
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'add') {
    $stmt = $conn->prepare("INSERT INTO `Order` (client_id, order_date) VALUES (?, ?)");
    $order_date = $_POST['order_date'] ?: date('Y-m-d');
    $stmt->bind_param("is", $_POST['client_id'], $order_date);
    if ($stmt->execute()) {
        $message = "✅ Order created successfully! ID: " . $conn->insert_id;
    }
}

// DELETE ORDER
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $stmt = $conn->prepare("DELETE FROM `Order` WHERE order_id = ?");
    $stmt->bind_param("i", $_POST['order_id']);
    if ($stmt->execute()) {
        $message = "✅ Order deleted!";
    }
}

// GET DATA
$clients_result = $conn->query("SELECT * FROM Client ORDER BY client_name");
$orders_result = $conn->query("
    SELECT o.*, c.client_name 
    FROM `Order` o 
    JOIN Client c ON o.client_id = c.client_id 
    ORDER BY o.order_date DESC
");

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>📋 Order Management - Manufacturing ERP</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- HEADER WITH HOME BUTTON -->
        <div class="header">
            <a href="index.php" class="back-btn" title="Dashboard">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <h1>📋 Order Management</h1>
            <p>Track customer orders from creation to delivery</p>
        </div>

        <div class="content">
            <!-- SUCCESS MESSAGE -->
            <?php if($message): ?>
                <div class="success">
                    <i class="fas fa-check-circle"></i> <?= $message ?>
                </div>
            <?php endif; ?>

            <!-- CREATE ORDER FORM -->
            <div class="form-section">
                <h2><i class="fas fa-plus-circle"></i> Create New Order</h2>
                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="client_id"><i class="fas fa-user"></i> Client</label>
                            <select name="client_id" id="client_id" required>
                                <option value="">Choose Client...</option>
                                <?php while($client = $clients_result->fetch_assoc()): ?>
                                <option value="<?= $client['client_id'] ?>"><?= htmlspecialchars($client['client_name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="order_date"><i class="fas fa-calendar"></i> Order Date</label>
                            <input type="date" name="order_date" id="order_date" value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <button type="submit" name="action" value="add" class="btn">
                        <i class="fas fa-plus"></i> Create Order
                    </button>
                </form>
            </div>

            <!-- ORDERS TABLE -->
            <div class="table-container">
                <h2><i class="fas fa-list"></i> Recent Orders <span class="badge"><?= $orders_result->num_rows ?> Total</span></h2>
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Order ID</th>
                            <th><i class="fas fa-user"></i> Client</th>
                            <th><i class="fas fa-calendar"></i> Date</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = $orders_result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong class="order-id">#<?= $order['order_id'] ?></strong>
                            </td>
                            <td>
                                <i class="fas fa-user-circle"></i>
                                <?= htmlspecialchars($order['client_name']) ?>
                            </td>
                            <td>
                                <i class="fas fa-calendar-day"></i>
                                <?= date('M d, Y', strtotime($order['order_date'])) ?>
                            </td>
                            <td>
                                <a href="order_items.php?order_id=<?= $order['order_id'] ?>" class="btn btn-small">
                                    <i class="fas fa-box"></i> Add Items
                                </a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete Order #<?= $order['order_id'] ?>?')">
                                    <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                    <button type="submit" name="action" value="delete" class="btn btn-danger btn-small">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- NEXT STEPS -->
            <div style="text-align: center; margin-top: 30px; padding: 20px; background: #f8fafc; border-radius: 10px;">
                <h3>🚀 Next Steps</h3>
                <p>
                    <a href="order_items.php" class="btn btn-small">
                        <i class="fas fa-boxes"></i> Manage Order Items
                    </a>
                    <a href="production.php" class="btn btn-small">
                        <i class="fas fa-industry"></i> Production Tracking
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
