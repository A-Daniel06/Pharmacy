<?php
session_start();
require 'db_connect.php';

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

$sql = "SELECT * FROM users WHERE username=? AND role=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $username, $role);
$stmt->execute();
$result = $stmt->get_result();
if($row = $result->fetch_assoc()) {
    if(password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        header('Location: ../dashboard.php');
        exit();
    }
}
header('Location: ../index.php?error=1');
?>