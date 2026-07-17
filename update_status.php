<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)$_POST['order_id'];
    $status   = $_POST['order_status'];

    $valid_statuses = ['Preparing', 'Ready for Pickup', 'Completed'];

    
    if (!in_array($status, $valid_statuses)) {
        die("<div class='alert alert-error'>Invalid status value.</div>");
    }

    $stmt = mysqli_prepare($conn, "UPDATE orders SET order_status = ? WHERE order_id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $order_id);

    if (!mysqli_stmt_execute($stmt)) {
        die("<div class='alert alert-error'>Could not update status: " . mysqli_error($conn) . "</div>");
    }
}

header("Location: admin.php");
exit;
?>
