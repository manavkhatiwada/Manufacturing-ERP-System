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
    $stmt = $conn->prepare("INSERT INTO `order` (client_id, order_date, order_status) VALUES (?, ?, 'Pending')");
    $order_date = $_POST['order_date'] ?: date('Y-m-d');
    $stmt->bind_param("is", $_POST['client_id'], $order_date);
    if ($stmt->execute()) {
        $message = "✅ Order created! ID: " . $conn->insert_id;
    }
}

// UPDATE STATUS
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $stmt = $conn->prepare("UPDATE `order` SET order_status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $_POST['order_status'], $_POST['order_id']);
    if ($stmt->execute()) {
        $message = "✅ Status updated to " . $_POST['order_status'];
    }
}

// DELETE ORDER
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $stmt = $conn->prepare("DELETE FROM `order` WHERE order_id = ?");
    $stmt->bind_param("i", $_POST['order_id']);
    if ($stmt->execute()) {
        $message = "✅ Order deleted!";
    }
}

// GET DATA
$clients_result = $conn->query("SELECT * FROM client ORDER BY client_name");
$orders_result = $conn->query("
    SELECT o.*, c.client_name 
    FROM `order` o 
    JOIN client c ON o.client_id = c.client_id 
    ORDER BY o.order_date DESC
");

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>📋 Order Management</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
                <a href="index.php" class="btn btn-secondary btn-small">🏠 Dashboard</a>
                <a href="logout.php" class="btn btn-danger btn-small">🚪 Logout</a>
            </div>
            <h1>📋 Order Management</h1>
        </div>

        <div class="content">
            <?php if($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $message ?>
                </div>
            <?php endif; ?>

            <!-- CREATE ORDER FORM -->
            <div class="card">
                <h2><i class="fas fa-plus"></i> Create New Order</h2>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Client</label>
                            <select name="client_id" required>
                                <option value="">Choose Client...</option>
                                <?php $clients_result->data_seek(0); while($client = $clients_result->fetch_assoc()): ?>
                                <option value="<?= $client['client_id'] ?>"><?= htmlspecialchars($client['client_name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Order Date</label>
                            <input type="date" name="order_date" value="<?= date('Y-m-d') ?>">
                        </div>
                        <button type="submit" name="action" value="add" class="btn btn-primary">➕ Create Order</button>
                    </div>
                </form>
            </div>

            <!-- ORDERS TABLE WITH STATUS -->
            <div class="card">
                <h2>Orders (<?= $orders_result->num_rows ?>) 
                    <span class="status-legend">
                        <span class="badge pending">Pending</span>
                        <span class="badge production">In Production</span>
                        <span class="badge completed">Completed</span>
                    </span>
                </h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($order = $orders_result->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?= $order['order_id'] ?></strong></td>
                                <td><?= htmlspecialchars($order['client_name']) ?></td>
                                <td><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
                                <td>
                                    <span class="status-badge <?= strtolower(str_replace(' ', '-', $order['order_status'])) ?>">
                                        <?= $order['order_status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- STATUS DROPDOWN -->
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                        <select name="order_status" onchange="this.form.submit()" 
                                                class="status-select <?= strtolower(str_replace(' ', '-', $order['order_status'])) ?>">
                                            <option value="Pending" <?= $order['order_status']=='Pending'?'selected':'' ?>>Pending</option>
                                            <option value="In Production" <?= $order['order_status']=='In Production'?'selected':'' ?>>In Production</option>
                                            <option value="Completed" <?= $order['order_status']=='Completed'?'selected':'' ?>>Completed</option>
                                        </select>
                                        <input type="hidden" name="action" value="update_status">
                                    </form>
                                    <!-- DELETE -->
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                        <button type="submit" name="action" value="delete" 
                                                class="btn btn-danger btn-small"
                                                onclick="return confirm('Delete Order #<?= $order['order_id'] ?>?')">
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

            <div class="links">
                <a href="order_items.php" class="btn btn-secondary"><i class="fas fa-box"></i> Order Items</a>
                <a href="index.php" class="btn btn-secondary"><i class="fas fa-home"></i> Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
