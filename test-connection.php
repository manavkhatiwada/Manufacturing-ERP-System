<?php 
include 'config.php'; 
echo "✅ Database connected successfully!<br>";
$result = $conn->query("SELECT COUNT(*) as count FROM Client");
$row = $result->fetch_assoc();
echo "Clients in database: " . $row['count'];
$conn->close();
?>
