<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }
$medicine_id = $_POST['medicine_id'];
$batch_number = $_POST['batch_number'];
$expiry_date = $_POST['expiry_date'];
$status = $_POST['status'];
$highlight_colour = $_POST['highlight_colour'];
$action_taken = $_POST['action_taken'];
$remarks = $_POST['remarks'];
$current_date = date('Y-m-d');
$log_date = date('Y-m-d H:i:s');
$conn->query("INSERT INTO expiry_log (medicine_id, batch_number, expiry_date, current_date, status, highlight_colour, action_taken, remarks, log_date) VALUES ('$medicine_id', '$batch_number', '$expiry_date', '$current_date', '$status', '$highlight_colour', '$action_taken', '$remarks', '$log_date')");
if($action_taken=='Remove') {
    $conn->query("UPDATE medicines SET quantity=0 WHERE id='$medicine_id'");
}
header('Location: expiry.php');
exit();
