<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }
$meds = $conn->query("SELECT * FROM medicines");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory & Location Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="module-container">
    <h2>Inventory & Location Management</h2>
    <a href="inventory_add.php">Add New Medicine</a>
    <table class="table">
        <tr><th>Name</th><th>Batch</th><th>Qty</th><th>Unit Price</th><th>Expiry</th><th>Shelf</th><th>Box</th><th>Manufacturer</th><th>Date Added</th><th>Action</th></tr>
        <?php while($row = $meds->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['batch_number']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['unit_price']; ?></td>
            <td><?php echo $row['expiry_date']; ?></td>
            <td><?php echo $row['shelf_number']; ?></td>
            <td><?php echo $row['box_number']; ?></td>
            <td><?php echo $row['manufacturer']; ?></td>
            <td><?php echo $row['date_added']; ?></td>
            <td><a href="inventory_edit.php?id=<?php echo $row['id']; ?>">Edit</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="../dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>