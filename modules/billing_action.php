<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }

$customer_name = $_POST['customer_name'];
$medicine_id = $_POST['medicine_id'];
$quantity = $_POST['quantity'];
$unit_price = $_POST['unit_price'];
$total_amount = $_POST['total_amount'];
$payment_mode = $_POST['payment_mode'];
$pharmacist_id = $_SESSION['user_id'];
$billing_date = date('Y-m-d H:i:s');
$bill_number = 'BILL' . time();

// Insert bill
$conn->query("INSERT INTO bills (bill_number, customer_name, billing_date, total_amount, payment_mode, pharmacist_id) VALUES ('$bill_number', '$customer_name', '$billing_date', '$total_amount', '$payment_mode', '$pharmacist_id')");
$bill_id = $conn->insert_id;
// Insert bill item
$conn->query("INSERT INTO bill_items (bill_id, medicine_id, quantity, unit_price) VALUES ('$bill_id', '$medicine_id', '$quantity', '$unit_price')");
// Update medicine stock
$conn->query("UPDATE medicines SET quantity = quantity - $quantity WHERE id = $medicine_id");
header('Location: billing_receipt.php?bill_id=' . $bill_id);
exit();
