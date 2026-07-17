<?php
include 'db_connect.php';

// ---- READ: all menu items ----
$menu_result = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY category, item_name");
if (!$menu_result) {
    die("<div class='alert alert-error'>Query failed: " . mysqli_error($conn) . "</div>");
}

// ---- READ: recent orders (joined with menu_items) ----
$orders_result = mysqli_query($conn,
    "SELECT o.order_id, o.student_name, o.roll_no, o.quantity, o.total_price, o.order_status, m.item_name
     FROM orders o JOIN menu_items m ON o.item_id = m.item_id
     ORDER BY o.order_time DESC LIMIT 20");
if (!$orders_result) {
    die("<div class='alert alert-error'>Query failed: " . mysqli_error($conn) . "</div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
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

    <h2 class="section-title">Manage Menu Items</h2>
    <a class="btn" href="add_item.php">+ Add New Item</a>

    <table>
        <tr>
            <th>Name</th><th>Category</th><th>Price</th><th>Availability</th><th>Actions</th>
        </tr>
        <?php while ($item = mysqli_fetch_assoc($menu_result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                <td><?php echo htmlspecialchars($item['category']); ?></td>
                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                <td><?php echo htmlspecialchars($item['availability']); ?></td>
                <td>
                    <a class="btn btn-edit btn-small" href="edit_item.php?item_id=<?php echo (int)$item['item_id']; ?>">Edit</a>
                    <a class="btn btn-delete btn-small" href="delete_item.php?item_id=<?php echo (int)$item['item_id']; ?>"
                       onclick="return confirm('Delete this item?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h2 class="section-title">Recent Orders</h2>
    <table>
        <tr>
            <th>Student</th><th>Roll No</th><th>Item</th><th>Qty</th><th>Total</th><th>Status</th><th>Update</th>
        </tr>
        <?php while ($o = mysqli_fetch_assoc($orders_result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($o['student_name']); ?></td>
                <td><?php echo htmlspecialchars($o['roll_no']); ?></td>
                <td><?php echo htmlspecialchars($o['item_name']); ?></td>
                <td><?php echo (int)$o['quantity']; ?></td>
                <td>₹<?php echo number_format($o['total_price'], 2); ?></td>
                <td>
                    <span class="status status-<?php echo str_replace(' ', '', $o['order_status']); ?>">
                        <?php echo htmlspecialchars($o['order_status']); ?>
                    </span>
                </td>
                <td>
                    <form method="POST" action="update_status.php" style="display:flex; gap:6px;">
                        <input type="hidden" name="order_id" value="<?php echo (int)$o['order_id']; ?>">
                        <select name="order_status">
                            <option value="Preparing" <?php echo $o['order_status']=='Preparing'?'selected':''; ?>>Preparing</option>
                            <option value="Ready for Pickup" <?php echo $o['order_status']=='Ready for Pickup'?'selected':''; ?>>Ready for Pickup</option>
                            <option value="Completed" <?php echo $o['order_status']=='Completed'?'selected':''; ?>>Completed</option>
                        </select>
                        <button type="submit" class="btn btn-small">Save</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
