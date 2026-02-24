<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }
if($_SERVER['REQUEST_METHOD']=='POST') {
    $name = $_POST['name'];
    $batch = $_POST['batch_number'];
    $qty = $_POST['quantity'];
    $price = $_POST['unit_price'];
    $expiry = $_POST['expiry_date'];
    $shelf = $_POST['shelf_number'];
    $box = $_POST['box_number'];
    $manufacturer = $_POST['manufacturer'];
    $date_added = date('Y-m-d');
    $conn->query("INSERT INTO medicines (name, batch_number, quantity, unit_price, expiry_date, shelf_number, box_number, manufacturer, date_added) VALUES ('$name', '$batch', '$qty', '$price', '$expiry', '$shelf', '$box', '$manufacturer', '$date_added')");
    header('Location: inventory.php'); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Medicine</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="module-container">
    <h2>Add New Medicine</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Medicine Name" required>
        <input type="text" name="batch_number" placeholder="Batch Number" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <input type="number" step="0.01" name="unit_price" placeholder="Unit Price" required>
        <input type="date" name="expiry_date" required>
        <input type="text" name="shelf_number" placeholder="Shelf Number" required>
        <input type="text" name="box_number" placeholder="Box Number" required>
        <input type="text" name="manufacturer" placeholder="Manufacturer" required>
        <button type="submit">Save</button>
    </form>
    <a href="inventory.php">Back to Inventory</a>
</div>
</body>
</html>