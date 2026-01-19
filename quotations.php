<?php 
include 'config.php'; 
$message = '';

if ($_POST && isset($_POST['action']) && $_POST['action'] == 'add') {
    $stmt = $conn->prepare("INSERT INTO Quotation (order_id, order_item_id, quantity, quoted_price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiid", $_POST['order_id'], $_POST['order_item_id'], $_POST['quantity'], $_POST['quoted_price']);
    if ($stmt->execute()) {
        $message = "✅ Quotation created! Total: $" . ($_POST['quantity'] * $_POST['quoted_price']);
    }
}

// Get data for dropdowns
$orders_result = $conn->query("SELECT o.order_id, c.client_name FROM `Order` o JOIN Client c ON o.client_id = c.client_id");
$items_result = $conn->query("
    SELECT oi.order_item_id, o.order_id, p.product_name 
    FROM Order_item oi 
    JOIN `Order` o ON oi.order_id = o.order_id 
    JOIN Product p ON oi.product_id = p.product_id
");

$quotes_result = $conn->query("
    SELECT q.*, o.order_id, c.client_name, p.product_name 
    FROM Quotation q
    JOIN `Order` o ON q.order_id = o.order_id
    JOIN Client c ON o.client_id = c.client_id
    JOIN Order_item oi ON q.order_item_id = oi.order_item_id
    JOIN Product p ON oi.product_id = p.product_id
    ORDER BY q.created_date DESC
");

$conn->close();
?>

<!DOCTYPE html>
<html>
<head><title>Quotation Management</title>
<style>body{font-family:Arial;max-width:1100px;margin:50px auto;}table{border-collapse:collapse;width:100%;}th,td{border:1px solid #ddd;padding:10px;}th{background:#2196F3;color:white;}.form-group{margin:15px 0;}select,input{padding:8px;}button{padding:8px 15px;background:#4CAF50;color:white;border:none;border-radius:4px;}</style>
</head>
<body>
<h1>💰 Quotation Management</h1>
<a href="index.php" style="background:#667eea;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;">← Dashboard</a>

<?php if($message): ?><p style="color:green;"><?= $message ?></p><?php endif; ?>

<form method="POST">
<div class="form-group">
    <label>Order:</label>
    <select name="order_id" required>
        <option value="">Select Order</option>
        <?php while($order = $orders_result->fetch_assoc()): ?>
        <option value="<?= $order['order_id'] ?>"><?= $order['client_name'] ?> - Order #<?= $order['order_id'] ?></option>
        <?php endwhile; ?>
    </select>
    
    <label>Order Item:</label>
    <select name="order_item_id" required>
        <option value="">Select Item</option>
        <?php while($item = $items_result->fetch_assoc()): ?>
        <option value="<?= $item['order_item_id'] ?>"><?= $item['product_name'] ?> (Order #<?= $item['order_id'] ?>)</option>
        <?php endwhile; ?>
    </select>
    
    <label>Quantity:</label><input type="number" name="quantity" value="1" min="1" required>
    <label>Price per unit ($):</label><input type="number" name="quoted_price" step="0.01" min="0" required>
    <button name="action" value="add">➕ Create Quotation</button>
</div>
</form>

<h2>Recent Quotations</h2>
<table>
<tr><th>ID</th><th>Order</th><th>Client</th><th>Product</th><th>Qty</th><th>Unit Price</th><th>Total</th><th>Date</th></tr>
<?php while($quote = $quotes_result->fetch_assoc()): ?>
<tr>
    <td>#<?= $quote['quote_id'] ?></td>
    <td>Order #<?= $quote['order_id'] ?></td>
    <td><?= htmlspecialchars($quote['client_name']) ?></td>
    <td><?= htmlspecialchars($quote['product_name']) ?></td>
    <td><?= $quote['quantity'] ?></td>
    <td>$<?= number_format($quote['quoted_price'],2) ?></td>
    <td>$<?= number_format($quote['total_quote'],2) ?></td>
    <td><?= $quote['created_date'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
