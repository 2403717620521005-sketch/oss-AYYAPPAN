<?php
include 'db_connect.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$roll_no  = isset($_GET['roll_no']) ? $_GET['roll_no'] : '';

// ---- DELETE: remove the order (only if still "Preparing") ----
$stmt = mysqli_prepare($conn, "DELETE FROM orders WHERE order_id = ? AND order_status = 'Preparing'");
mysqli_stmt_bind_param($stmt, "i", $order_id);

if (!mysqli_stmt_execute($stmt)) {
    // ---- Error handling ----
    die("<div class='alert alert-error'>Could not cancel order: " . mysqli_error($conn) . "</div>");
}

header("Location: my_orders.php?roll_no=" . urlencode($roll_no));
exit;
?>
