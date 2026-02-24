<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit(); }
$today = date('Y-m-d');
$meds = $conn->query("SELECT * FROM medicines");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expiry Alert System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="module-container">
    <h2>Expiry Alert System</h2>
    <table class="table">
        <tr><th>Medicine</th><th>Batch</th><th>Expiry Date</th><th>Status</th><th>Action</th></tr>
        <?php while($row = $meds->fetch_assoc()): 
            $exp = $row['expiry_date'];
            $status = 'Valid'; $class = 'valid'; $highlight = 'None';
            if($exp < $today) { $status = 'Expired'; $class = 'expired'; $highlight = 'Red'; }
            else if((strtotime($exp) - strtotime($today)) <= 2592000) { $status = 'Near Expiry'; $class = 'near-expiry'; $highlight = 'Yellow'; }
        ?>
        <tr class="<?php echo $class; ?>">
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['batch_number']; ?></td>
            <td><?php echo $row['expiry_date']; ?></td>
            <td><?php echo $status; ?></td>
            <td>
                <form action="expiry_action.php" method="POST" style="display:inline;">
                    <input type="hidden" name="medicine_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="batch_number" value="<?php echo $row['batch_number']; ?>">
                    <input type="hidden" name="expiry_date" value="<?php echo $row['expiry_date']; ?>">
                    <input type="hidden" name="status" value="<?php echo $status; ?>">
                    <input type="hidden" name="highlight_colour" value="<?php echo $highlight; ?>">
                    <select name="action_taken">
                        <option value="Ignore">Ignore</option>
                        <option value="Remove">Remove</option>
                        <option value="Replace">Replace</option>
                    </select>
                    <input type="text" name="remarks" placeholder="Remarks">
                    <button type="submit">Save</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="../dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>