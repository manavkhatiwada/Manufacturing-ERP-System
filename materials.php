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
            $stmt = $conn->prepare("INSERT INTO Material (material_type) VALUES (?)");
            $stmt->bind_param("s", $_POST['material_type']);
            if ($stmt->execute()) {
                $message = "✅ Material added successfully!";
            } else {
                $message = "❌ Error: " . $stmt->error;
            }
        }
        
        if ($_POST['action'] == 'delete') {
            $stmt = $conn->prepare("DELETE FROM Material WHERE material_id = ?");
            $stmt->bind_param("i", $_POST['material_id']);
            if ($stmt->execute()) {
                $message = "✅ Material deleted!";
            }
        }
    }
}

// Fetch all materials
$result = $conn->query("SELECT * FROM Material ORDER BY material_type");
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>🧱 Material Management</title>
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
            <h1>🧱 Material Management</h1>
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
                <h2><i class="fas fa-plus"></i> Add New Material</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Material Type</label>
                        <input type="text" name="material_type" required placeholder="Cotton Fabric, Polyester, etc.">
                        <button type="submit" name="action" value="add" class="btn btn-primary">
                            ➕ Add Material
                        </button>
                    </div>
                </form>
            </div>

            <!-- MATERIALS TABLE -->
            <div class="card">
                <h2>Materials (<?= $result->num_rows ?>)</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Material Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?= $row['material_id'] ?></strong></td>
                                <td><?= htmlspecialchars($row['material_type']) ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="material_id" value="<?= $row['material_id'] ?>">
                                        <button type="submit" name="action" value="delete" 
                                                class="btn btn-danger btn-small"
                                                onclick="return confirm('Delete <?= htmlspecialchars($row['material_type']) ?>?')">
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
                <a href="suppliers.php" class="btn btn-secondary"><i class="fas fa-truck"></i> Suppliers</a>
                <a href="products.php" class="btn btn-secondary"><i class="fas fa-box"></i> Products</a>
            </div>
        </div>
    </div>
</body>
</html>
