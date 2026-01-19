<?php 
include 'config.php'; 
$message = '';

if ($_POST && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $stmt = $conn->prepare("INSERT INTO Production (order_id, status, notes) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $_POST['order_id'], $_POST['status'], $_POST['notes']);
        if ($stmt->execute()) $message = "✅ Production started!";
    }
    
    if ($_POST['action'] == 'complete') {
        $stmt = $conn->prepare("UPDATE Production SET status='Completed', completion_date=CURRENT_DATE WHERE production_id=?");
        $stmt->bind_param("i", $_POST['production_id']);
        if ($stmt->execute()) $message = "✅ Production completed!";
    }
    
    if ($_POST['action'] == 'delete') {
        $stmt = $conn->prepare("DELETE FROM Production WHERE production_id=?");
        $stmt->bind_param("i", $_POST['production_id']);
        if ($stmt->execute()) $message = "✅ Production record deleted!";
    }
}

$orders_result = $conn->query("SELECT o.order_id, c.client_name FROM `Order` o JOIN Client c ON o.client_id = c.client_id");
$production_result = $conn->query("
    SELECT p.*, o.order_id, c.client_name 
    FROM Production p JOIN `Order` o ON p.order_id = o.order_id 
    JOIN Client c ON o.client_id = c.client_id 
    ORDER BY p.start_date DESC
");
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>⚙️ Production Tracking</title>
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
            <h1>⚙️ Production Tracking</h1>
            <p>Monitor factory production from start to completion</p>
        </div>

        <div class="content">
            <?php if($message): ?>
                <div class="success">
                    <i class="fas fa-check-circle"></i> <?= $message ?>
                </div>
            <?php endif; ?>

            <!-- START PRODUCTION FORM -->
            <div class="form-section">
                <h2><i class="fas fa-play-circle"></i> Start New Production</h2>
                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label><i class="fas fa-list"></i> Order</label>
                            <select name="order_id" required>
                                <option value="">Select Order...</option>
                                <?php while($order = $orders_result->fetch_assoc()): ?>
                                <option value="<?= $order['order_id'] ?>"><?= $order['client_name'] ?> - Order #<?= $order['order_id'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-flag"></i> Status</label>
                            <select name="status">
                                <option value="In Progress">In Progress</option>
                                <option value="On Hold">On Hold</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label><i class="fas fa-sticky-note"></i> Notes</label>
                            <textarea name="notes" placeholder="Production details..."></textarea>
                        </div>
                    </div>
                    <button type="submit" name="action" value="add" class="btn">
                        <i class="fas fa-play"></i> Start Production
                    </button>
                </form>
            </div>

            <!-- PRODUCTION TABLE -->
            <div class="table-container">
                <h2><i class="fas fa-industry"></i> Production Status</h2>
                <?php if($production_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order</th>
                            <th>Client</th>
                            <th>Status</th>
                            <th>Start Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $production_result->fetch_assoc()): ?>
                        <tr class="<?= strtolower($row['status']) == 'completed' ? 'completed-row' : '' ?>">
                            <td>#<?= $row['production_id'] ?></td>
                            <td>Order #<?= $row['order_id'] ?></td>
                            <td><?= htmlspecialchars($row['client_name']) ?></td>
                            <td>
                                <span class="status-badge status-<?= strtolower($row['status']) ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td><?= date('M d', strtotime($row['start_date'])) ?></td>
                            <td>
                                <?php if($row['status'] != 'Completed'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="production_id" value="<?= $row['production_id'] ?>">
                                    <button name="action" value="complete" class="btn btn-small">
                                        <i class="fas fa-check"></i> Complete
                                    </button>
                                </form>
                                <?php endif; ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="production_id" value="<?= $row['production_id'] ?>">
                                    <button name="action" value="delete" class="btn btn-danger btn-small" 
                                            onclick="return confirm('Delete?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p style="text-align: center; padding: 40px; color: #6b7280;">
                    <i class="fas fa-industry" style="font-size: 4rem; opacity: 0.5;"></i><br>
                    No production jobs yet. Start one above!
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <style>
        .full-width { grid-column: 1 / -1; }
        .completed-row { background: #d1fae5 !important; }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-in-progress { background: #fef3c7; color: #d97706; }
        .status-completed { background: #d1fae5; color: #059669; }
        .status-on-hold { background: #fee2e2; color: #dc2626; }
    </style>
</body>
</html>
