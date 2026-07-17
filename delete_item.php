<?php
include 'db_connect.php';

$item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : 0;

// ---- DELETE: remove the menu item ----
$stmt = mysqli_prepare($conn, "DELETE FROM menu_items WHERE item_id = ?");
mysqli_stmt_bind_param($stmt, "i", $item_id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: admin.php");
    exit;
} else {
    // ---- Error handling: item can't be deleted if orders reference it (FOREIGN KEY) ----
    $error_msg = mysqli_error($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Error</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="navbar">
    <h1>🍴 Queueless Cafeteria</h1>
    <div>
        <a href="index.php">Home</a>
        <a href="menu.php">Order Food</a>
        <a href="my_orders.php">My Orders</a>
        <a href="admin.php">Admin Panel</a>
    </div>
</div>
<div class="container">
    <div class="alert alert-error">
        <strong>Could not delete this item.</strong><br>
        It has existing orders linked to it, so it cannot be removed
        (this protects order history from breaking).<br>
        Tip: set its availability to "Not Available" instead.
        <br><br><small>Database says: <?php echo htmlspecialchars($error_msg); ?></small>
    </div>
    <a class="btn" href="admin.php">← Back to Admin Panel</a>
</div>
</body>
</html>
<?php
}
?>
