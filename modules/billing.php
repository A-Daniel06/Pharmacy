<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }
// Fetch medicines
$meds = $conn->query("SELECT * FROM medicines WHERE quantity > 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Billing System</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="../assets/billing.js"></script>
</head>
<body>
<div class="module-container">
    <h2>Billing System</h2>
    <form id="billingForm" action="billing_action.php" method="POST">
        <input type="text" name="customer_name" placeholder="Customer Name" required>
        <input type="date" name="billing_date" value="<?php echo date('Y-m-d'); ?>" readonly>
        <select name="medicine_id" id="medicineSelect" required>
            <option value="">Select Medicine</option>
            <?php while($row = $meds->fetch_assoc()): ?>
            <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['unit_price']; ?>">
                <?php echo $row['name']; ?> (Stock: <?php echo $row['quantity']; ?>)
            </option>
            <?php endwhile; ?>
        </select>
        <input type="number" name="quantity" id="quantityInput" min="1" value="1" required>
        <input type="text" name="unit_price" id="unitPrice" readonly>
        <input type="text" name="total_amount" id="totalAmount" readonly>
        <select name="payment_mode" required>
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
            <option value="UPI">UPI</option>
        </select>
        <button type="submit">Generate Bill</button>
    </form>
    <a href="../dashboard.php">Back to Dashboard</a>
</div>
<script>
document.getElementById('medicineSelect').addEventListener('change', function() {
    var price = this.options[this.selectedIndex].getAttribute('data-price');
    document.getElementById('unitPrice').value = price || '';
    updateTotal();
});
document.getElementById('quantityInput').addEventListener('input', updateTotal);
function updateTotal() {
    var price = parseFloat(document.getElementById('unitPrice').value) || 0;
    var qty = parseInt(document.getElementById('quantityInput').value) || 0;
    document.getElementById('totalAmount').value = (price * qty).toFixed(2);
}
</script>
</body>
</html>