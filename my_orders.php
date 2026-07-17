<?php
include 'db_connect.php';

$roll_no = isset($_GET['roll_no']) ? trim($_GET['roll_no']) : '';
$orders = [];

if ($roll_no !== '') {
    // ---- READ: get all orders for this roll number, joined with menu_items ----
    $stmt = mysqli_prepare($conn,
        "SELECT o.order_id, o.quantity, o.total_price, o.order_status, o.order_time,
                m.item_name, m.price
         FROM orders o
         JOIN menu_items m ON o.item_id = m.item_id
         WHERE o.roll_no = ?
         ORDER BY o.order_time DESC");
    mysqli_stmt_bind_param($stmt, "s", $roll_no);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        die("<div class='alert alert-error'>Query failed: " . mysqli_error($conn) . "</div>");
    }
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders</title>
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
    <h2 class="section-title">My Orders</h2>

    <form method="GET" action="my_orders.php" class="form-box" style="max-width:400px;">
        <label>Enter your Roll Number</label>
        <input type="text" name="roll_no" required value="<?php echo htmlspecialchars($roll_no); ?>">
        <button type="submit" class="btn">Search</button>
    </form>

    <?php if ($roll_no !== ''): ?>
        <?php if (empty($orders)): ?>
            <p style="margin-top:15px;">No orders found for roll number "<?php echo htmlspecialchars($roll_no); ?>".</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Ordered At</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($o['item_name']); ?></td>
                        <td><?php echo (int)$o['quantity']; ?></td>
                        <td>₹<?php echo number_format($o['total_price'], 2); ?></td>
                        <td>
                            <span class="status status-<?php echo str_replace(' ', '', $o['order_status']); ?>">
                                <?php echo htmlspecialchars($o['order_status']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($o['order_time']); ?></td>
                        <td>
                            <?php if ($o['order_status'] === 'Preparing'): ?>
                                <a class="btn btn-edit btn-small"
                                   href="edit_order.php?order_id=<?php echo (int)$o['order_id']; ?>">Edit</a>
                                <a class="btn btn-delete btn-small"
                                   href="delete_order.php?order_id=<?php echo (int)$o['order_id']; ?>&roll_no=<?php echo urlencode($roll_no); ?>"
                                   onclick="return confirm('Cancel this order?');">Cancel</a>
                            <?php else: ?>
                                <span class="hint">No actions</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <p class="hint">Note: Orders can only be edited or cancelled while status is "Preparing".</p>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>
