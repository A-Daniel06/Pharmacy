<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Smart Pharmacy System</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; }
        .navbar {
            background: #2d7cf2; color: #fff; padding: 16px 0; text-align: center;
        }
        .navbar a {
            color: #fff; text-decoration: none; margin: 0 18px; font-size: 18px;
        }
        .navbar a:hover { text-decoration: underline; }
        .container {
            max-width: 900px; margin: 40px auto; background: #fff; padding: 30px 40px;
            border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 { color: #2d7cf2; text-align: center; margin-bottom: 18px; }
        .welcome { text-align: center; margin-bottom: 32px; font-size: 20px; }
        .modules { display: flex; flex-wrap: wrap; gap: 24px; justify-content: center; }
        .module {
            background: #f9f9f9; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            padding: 24px 32px; min-width: 220px; text-align: center;
        }
        .module a { color: #2d7cf2; text-decoration: none; font-size: 18px; }
        .module a:hover { text-decoration: underline; }
        .logout-btn {
            display: block; margin: 30px auto 0 auto; padding: 10px 24px; background: #d32f2f; color: #fff;
            border: none; border-radius: 4px; font-size: 16px; cursor: pointer;
        }
        .logout-btn:hover { background: #a31515; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php">Dashboard</a>
        <a href="modules/inventory.php">Inventory</a>
        <a href="modules/billing.php">Billing</a>
        <a href="modules/expiry.php">Expiry</a>
        <a href="modules/users.php">Users</a>
        <a href="includes/logout.php">Logout</a>
    </div>
    <div class="container">
        <h1>Dashboard</h1>
        <div class="welcome">
            Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!<br>
            You are logged in as <strong><?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'user'; ?></strong>.
        </div>
        <div class="modules">
            <div class="module">
                <a href="modules/inventory.php">Inventory Management</a>
                <p>View, add, and edit pharmacy inventory.</p>
            </div>
            <div class="module">
                <a href="modules/billing.php">Billing</a>
                <p>Process sales and print receipts.</p>
            </div>
            <div class="module">
                <a href="modules/expiry.php">Expiry Tracking</a>
                <p>Monitor and manage expired medicines.</p>
            </div>
            <div class="module">
                <a href="modules/users.php">User Management</a>
                <p>Manage pharmacy staff and user accounts.</p>
            </div>
        </div>
        <form action="includes/logout.php" method="post">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</body>
</html>
<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Smart Pharmacy</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome to Smart Pharmacy</h2>
        <div class="dashboard-links">
            <a href="modules/billing.php">Billing System</a>
            <a href="modules/expiry.php">Expiry Alert System</a>
            <a href="modules/inventory.php">Inventory & Location Management</a>
            <?php if($role=='admin'): ?>
            <a href="modules/users.php">User Management</a>
            <?php endif; ?>
            <a href="includes/logout.php">Logout</a>
        </div>
    </div>
</body>
</html>