<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }
$id = $_GET['id'];
$med = $conn->query("SELECT * FROM medicines WHERE id=$id")->fetch_assoc();
if($_SERVER['REQUEST_METHOD']=='POST') {
    $name = $_POST['name'];
    $batch = $_POST['batch_number'];
    $qty = $_POST['quantity'];
    $price = $_POST['unit_price'];
    $expiry = $_POST['expiry_date'];
    $shelf = $_POST['shelf_number'];
    $box = $_POST['box_number'];
    $manufacturer = $_POST['manufacturer'];
    $conn->query("UPDATE medicines SET name='$name', batch_number='$batch', quantity='$qty', unit_price='$price', expiry_date='$expiry', shelf_number='$shelf', box_number='$box', manufacturer='$manufacturer' WHERE id=$id");
    header('Location: inventory.php'); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Medicine</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="module-container">
    <h2>Edit Medicine</h2>
    <form method="POST">
        <input type="text" name="name" value="<?php echo $med['name']; ?>" required>
        <input type="text" name="batch_number" value="<?php echo $med['batch_number']; ?>" required>
        <input type="number" name="quantity" value="<?php echo $med['quantity']; ?>" required>
        <input type="number" step="0.01" name="unit_price" value="<?php echo $med['unit_price']; ?>" required>
        <input type="date" name="expiry_date" value="<?php echo $med['expiry_date']; ?>" required>
        <input type="text" name="shelf_number" value="<?php echo $med['shelf_number']; ?>" required>
        <input type="text" name="box_number" value="<?php echo $med['box_number']; ?>" required>
        <input type="text" name="manufacturer" value="<?php echo $med['manufacturer']; ?>" required>
        <button type="submit">Update</button>
    </form>
    <a href="inventory.php">Back to Inventory</a>
</div>
</body>
</html>