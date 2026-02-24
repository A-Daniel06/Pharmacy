<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin') { header('Location: ../index.php'); exit(); }
$users = $conn->query("SELECT * FROM users");
if($_SERVER['REQUEST_METHOD']=='POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
    header('Location: users.php'); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="module-container">
    <h2>User Management</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role">
            <option value="pharmacist">Pharmacist</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit">Add User</button>
    </form>
    <table class="table">
        <tr><th>Username</th><th>Role</th></tr>
        <?php while($row = $users->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo ucfirst($row['role']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="../dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>