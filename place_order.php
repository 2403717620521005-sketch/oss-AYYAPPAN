<?php
include 'db_connect.php';

$errors = [];
$success = false;

// ---- Get the item being ordered ----
$item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : (isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM menu_items WHERE item_id = ?");
mysqli_stmt_bind_param($stmt, "i", $item_id);
mysqli_stmt_execute($stmt);
$item_result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($item_result);

if (!$item) {
    die("<div class='alert alert-error'>Invalid item selected. <a href='menu.php'>Go back to menu</a></div>");
}

// ---- Handle form submission (CREATE) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_name = trim($_POST['student_name']);
    $roll_no      = trim($_POST['roll_no']);
    $quantity     = trim($_POST['quantity']);

    // ---- Input validation ----
    if ($student_name === '') {
        $errors[] = "Student name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $student_name)) {
        $errors[] = "Student name should contain only letters and spaces.";
    }

    if ($roll_no === '') {
        $errors[] = "Roll number is required.";
    } elseif (!preg_match("/^[a-zA-Z0-9]+$/", $roll_no)) {
        $errors[] = "Roll number should contain only letters and numbers.";
    }

    if ($quantity === '' || !ctype_digit($quantity)) {
        $errors[] = "Quantity must be a whole number.";
    } elseif ((int)$quantity < 1 || (int)$quantity > 10) {
        $errors[] = "Quantity must be between 1 and 10.";
    }

    // ---- If no errors, insert into database ----
    if (empty($errors)) {
        $quantity = (int)$quantity;
        $total_price = $quantity * $item['price'];

        $insert = mysqli_prepare($conn,
            "INSERT INTO orders (student_name, roll_no, item_id, quantity, total_price)
             VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($insert, "ssidd", $student_name, $roll_no, $item_id, $quantity, $total_price);

        if (mysqli_stmt_execute($insert)) {
            $success = true;
        } else {
            $errors[] = "Could not place order: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Place Order</title>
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

        <?php if ($success): ?>
            <div class="alert alert-success">
                Order placed successfully! Track it under "My Orders" using your roll number.
            </div>
            <a class="btn" href="my_orders.php">View My Orders</a>
        <?php else: ?>

            <h2>Order: <?php echo htmlspecialchars($item['item_name']); ?></h2>
            <p class="price">₹<?php echo number_format($item['price'], 2); ?> each</p>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($err); ?></div>
            <?php endforeach; ?>

            <form method="POST" action="place_order.php">
                <input type="hidden" name="item_id" value="<?php echo (int)$item['item_id']; ?>">

                <label>Student Name</label>
                <input type="text" name="student_name" required
                       value="<?php echo isset($_POST['student_name']) ? htmlspecialchars($_POST['student_name']) : ''; ?>">

                <label>Roll Number</label>
                <input type="text" name="roll_no" required
                       value="<?php echo isset($_POST['roll_no']) ? htmlspecialchars($_POST['roll_no']) : ''; ?>">

                <label>Quantity (1-10)</label>
                <input type="number" name="quantity" min="1" max="10" required
                       value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : '1'; ?>">

                <button type="submit" class="btn">Place Order</button>
            </form>

        <?php endif; ?>
    </div>
</div>

</body>
</html>
