<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }
$bill_id = $_GET['bill_id'];
$bill = $conn->query("SELECT * FROM bills WHERE id=$bill_id")->fetch_assoc();
$items = $conn->query("SELECT bi.*, m.name FROM bill_items bi JOIN medicines m ON bi.medicine_id=m.id WHERE bi.bill_id=$bill_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bill Receipt</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="module-container">
    <h2>Bill Receipt</h2>
    <p><strong>Bill Number:</strong> <?php echo $bill['bill_number']; ?></p>
    <p><strong>Customer Name:</strong> <?php echo $bill['customer_name']; ?></p>
    <p><strong>Date:</strong> <?php echo $bill['billing_date']; ?></p>
    <p><strong>Payment Mode:</strong> <?php echo $bill['payment_mode']; ?></p>
    <table class="table">
        <tr><th>Medicine</th><th>Quantity</th><th>Unit Price</th><th>Total</th></tr>
        <?php while($row = $items->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['unit_price']; ?></td>
            <td><?php echo number_format($row['unit_price'] * $row['quantity'], 2); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <h3>Total Amount: <?php echo $bill['total_amount']; ?></h3>
    <a href="billing.php">New Bill</a> | <a href="../dashboard.php">Dashboard</a>
</div>
</body>
</html>