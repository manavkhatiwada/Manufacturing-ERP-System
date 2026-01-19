<?php 
include 'config.php'; 

// Handle form submissions
$message = '';
if ($_POST && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $stmt = $conn->prepare("INSERT INTO Material_Request (order_id, material_id, supplier_id, quantity, required_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisd", $_POST['order_id'], $_POST['material_id'], $_POST['supplier_id'], $_POST['quantity'], $_POST['required_date']);
        if ($stmt->execute()) {
            $message = "✅ Material request created successfully!";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
    }
    
    if ($_POST['action'] == 'delete') {
        $stmt = $conn->prepare("DELETE FROM Material_Request WHERE request_id = ?");
        $stmt->bind_param("i", $_POST['request_id']);
        if ($stmt->execute()) {
            $message = "✅ Material request deleted!";
        }
    }
}

// Dropdown data
$orders_result = $conn->query("SELECT o.order_id, c.client_name FROM `Order` o JOIN Client c ON o.client_id = c.client_id");
$materials_result = $conn->query("SELECT * FROM Material ORDER BY material_type");
$suppliers_result = $conn->query("SELECT * FROM Supplier ORDER BY company_name");

// Material requests with JOINs
$requests_result = $conn->query("
    SELECT mr.*, o.order_id, c.client_name, m.material_type, s.company_name 
    FROM Material_Request mr
    JOIN `Order` o ON mr.order_id = o.order_id
    JOIN Client c ON o.client_id = c.client_id
    JOIN Material m ON mr.material_id = m.material_id
    JOIN Supplier s ON mr.supplier_id = s.supplier_id
    ORDER BY mr.required_date ASC
");

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Material Requests</title>
    <style>
        body { font-family: Arial; max-width: 1100px; margin: 50px auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #9C27B0; color: white; }
        .form-group { margin: 15px 0; display: flex; flex-wrap: wrap; gap: 10px; align-items: end; }
        select, input, button { padding: 8px; margin: 2px; }
        button { background: #9C27B0; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #7B1FA2; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .urgent { background-color: #ffebee; }
        @media (max-width: 768px) { .form-group { flex-direction: column; align-items: stretch; } }
    </style>
</head>
<body>
    <h1>🔩 Material Requests (Production Planning)</h1>
    <a href="index.php" style="background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px;">← Dashboard</a>
    
    <?php if ($message): ?>
        <p class="<?= strpos($message, '✅') === 0 ? 'success' : 'error' ?>"><?= $message ?></p>
    <?php endif; ?>
    
    <!-- CREATE MATERIAL REQUEST FORM -->
    <form method="POST">
        <div class="form-group">
            <div>
                <label>Order:</label>
                <select name="order_id" required>
                    <option value="">Select Order</option>
                    <?php while ($order = $orders_result->fetch_assoc()): ?>
                    <option value="<?= $order['order_id'] ?>"><?= $order['client_name'] ?> - Order #<?= $order['order_id'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div>
                <label>Material:</label>
                <select name="material_id" required>
                    <option value="">Select Material</option>
                    <?php while ($material = $materials_result->fetch_assoc()): ?>
                    <option value="<?= $material['material_id'] ?>"><?= htmlspecialchars($material['material_type']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div>
                <label>Supplier:</label>
                <select name="supplier_id" required>
                    <option value="">Select Supplier</option>
                    <?php while ($supplier = $suppliers_result->fetch_assoc()): ?>
                    <option value="<?= $supplier['supplier_id'] ?>"><?= htmlspecialchars($supplier['company_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div>
                <label>Quantity:</label>
                <input type="number" name="quantity" value="1" min="1" required>
            </div>
            
            <div>
                <label>Required Date:</label>
                <input type="date" name="required_date" required>
            </div>
            
            <button type="submit" name="action" value="add">➕ Create Material Request</button>
        </div>
    </form>
    
    <!-- MATERIAL REQUESTS TABLE -->
    <h2>Production Material Requests</h2>
    <?php if ($requests_result->num_rows > 0): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Order</th>
            <th>Client</th>
            <th>Material</th>
            <th>Supplier</th>
            <th>Qty</th>
            <th>Required Date</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $requests_result->fetch_assoc()): ?>
        <tr <?= date('Y-m-d') > $row['required_date'] ? 'class="urgent"' : '' ?>>
            <td>#<?= $row['request_id'] ?></td>
            <td>Order #<?= $row['order_id'] ?></td>
            <td><?= htmlspecialchars($row['client_name']) ?></td>
            <td><?= htmlspecialchars($row['material_type']) ?></td>
            <td><?= htmlspecialchars($row['company_name']) ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['required_date'] ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="request_id" value="<?= $row['request_id'] ?>">
                    <button type="submit" name="action" value="delete" 
                            onclick="return confirm('Delete material request #<?= $row['request_id'] ?>?')">
                        🗑️ Delete
                    </button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
    <p>No material requests yet. <a href="#form">Create one above!</a></p>
    <?php endif; ?>
</body>
</html>
