<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include 'config.php'; 

// Handle form submissions
$message = '';
if ($_POST) {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $stmt = $conn->prepare("INSERT INTO Product (product_name) VALUES (?)");
            $stmt->bind_param("s", $_POST['product_name']);
            if ($stmt->execute()) {
                $message = "✅ Product added successfully!";
            } else {
                $message = "❌ Error: " . $stmt->error;
            }
        }
        
        if ($_POST['action'] == 'delete') {
            $stmt = $conn->prepare("DELETE FROM Product WHERE product_id = ?");
            $stmt->bind_param("i", $_POST['product_id']);
            if ($stmt->execute()) {
                $message = "✅ Product deleted!";
            }
        }
    }
}

// Fetch all products
$result = $conn->query("SELECT * FROM Product ORDER BY product_name");
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>📦 Product Management</title>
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
            <h1>📦 Product Management</h1>
        </div>

        <div class="content">
            <!-- MESSAGE -->
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $message ?>
                </div>
            <?php endif; ?>

            <!-- ADD FORM -->
            <div class="card">
                <h2><i class="fas fa-plus"></i> Add New Product</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="product_name" required placeholder="Enter product name">
                        <button type="submit" name="action" value="add" class="btn btn-primary">
                            ➕ Add Product
                        </button>
                    </div>
                </form>
            </div>

            <!-- PRODUCTS TABLE -->
            <div class="card">
                <h2>Products (<?= $result->num_rows ?>)</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?= $row['product_id'] ?></strong></td>
                                <td><?= htmlspecialchars($row['product_name']) ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                        <button type="submit" name="action" value="delete" 
                                                class="btn btn-danger btn-small"
                                                onclick="return confirm('Delete <?= htmlspecialchars($row['product_name']) ?>?')">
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
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="clients.php" class="btn btn-secondary">
                    <i class="fas fa-users"></i> Clients
                </a>
            </div>
        </div>
    </div>
</body>
</html>
