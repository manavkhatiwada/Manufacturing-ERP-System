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
            $stmt = $conn->prepare("INSERT INTO Supplier (company_name) VALUES (?)");
            $stmt->bind_param("s", $_POST['company_name']);
            if ($stmt->execute()) {
                $message = "✅ Supplier added successfully!";
            } else {
                $message = "❌ Error: " . $stmt->error;
            }
        }
        
        if ($_POST['action'] == 'delete') {
            $stmt = $conn->prepare("DELETE FROM Supplier WHERE supplier_id = ?");
            $stmt->bind_param("i", $_POST['supplier_id']);
            if ($stmt->execute()) {
                $message = "✅ Supplier deleted!";
            }
        }
    }
}

// Fetch all suppliers
$result = $conn->query("SELECT * FROM Supplier ORDER BY company_name");
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>🏭 Supplier Management</title>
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
            <h1>🏭 Supplier Management</h1>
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
                <h2><i class="fas fa-plus"></i> Add New Supplier</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" name="company_name" required placeholder="Enter supplier name">
                        <button type="submit" name="action" value="add" class="btn btn-primary">
                            ➕ Add Supplier
                        </button>
                    </div>
                </form>
            </div>

            <!-- SUPPLIERS TABLE -->
            <div class="card">
                <h2>Suppliers (<?= $result->num_rows ?>)</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Company Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?= $row['supplier_id'] ?></strong></td>
                                <td><?= htmlspecialchars($row['company_name']) ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="supplier_id" value="<?= $row['supplier_id'] ?>">
                                        <button type="submit" name="action" value="delete" 
                                                class="btn btn-danger btn-small"
                                                onclick="return confirm('Delete <?= htmlspecialchars($row['company_name']) ?>?')">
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
                <a href="clients.php" class="btn btn-secondary"><i class="fas fa-users"></i> Clients</a>
                <a href="products.php" class="btn btn-secondary"><i class="fas fa-box"></i> Products</a>
                <a href="orders.php" class="btn btn-secondary"><i class="fas fa-file-invoice"></i> Orders</a>
            </div>
        </div>
    </div>
</body>
</html>
