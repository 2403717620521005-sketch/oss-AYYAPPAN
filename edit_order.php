<?php
include 'db_connect.php';

$errors = [];
$success = false;

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : (isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0);

// ---- Fetch the order along with its item price ----
$stmt = mysqli_prepare($conn,
    "SELECT o.*, m.item_name, m.price
     FROM orders o JOIN menu_items m ON o.item_id = m.item_id
     WHERE o.order_id = ?");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$order) {
    die("<div class='alert alert-error'>Order not found. <a href='my_orders.php'>Go back</a></div>");
}

if ($order['order_status'] !== 'Preparing') {
    die("<div class='alert alert-error'>This order can no longer be edited (status: "
        . htmlspecialchars($order['order_status']) . "). <a href='my_orders.php'>Go back</a></div>");
}

// ---- Handle form submission (UPDATE) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = trim($_POST['quantity']);

    if ($quantity === '' || !ctype_digit($quantity)) {
        $errors[] = "Quantity must be a whole number.";
    } elseif ((int)$quantity < 1 || (int)$quantity > 10) {
        $errors[] = "Quantity must be between 1 and 10.";
    }

    if (empty($errors)) {
        $quantity = (int)$quantity;
        $total_price = $quantity * $order['price'];

        $update = mysqli_prepare($conn,
            "UPDATE orders SET quantity = ?, total_price = ? WHERE order_id = ?");
        mysqli_stmt_bind_param($update, "ddi", $quantity, $total_price, $order_id);

        if (mysqli_stmt_execute($update)) {
            $success = true;
            $order['quantity'] = $quantity;
            $order['total_price'] = $total_price;
        } else {
            $errors[] = "Could not update order: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Order</title>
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
    <div class="form-box">
        <h2>Edit Order</h2>
        <p>Item: <strong><?php echo htmlspecialchars($order['item_name']); ?></strong> (₹<?php echo number_format($order['price'],2); ?> each)</p>

        <?php if ($success): ?>
            <div class="alert alert-success">Order updated successfully!</div>
        <?php endif; ?>

        <?php foreach ($errors as $err): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($err); ?></div>
        <?php endforeach; ?>

        <form method="POST" action="edit_order.php?order_id=<?php echo (int)$order_id; ?>">
            <input type="hidden" name="order_id" value="<?php echo (int)$order_id; ?>">
            <label>Quantity (1-10)</label>
            <input type="number" name="quantity" min="1" max="10" required
                   value="<?php echo (int)$order['quantity']; ?>">
            <button type="submit" class="btn">Update Order</button>
        </form>

        <p style="margin-top:15px;"><a href="my_orders.php?roll_no=<?php echo urlencode($order['roll_no']); ?>">← Back to My Orders</a></p>
    </div>
</div>

</body>
</html>
