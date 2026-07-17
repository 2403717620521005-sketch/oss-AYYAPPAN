<?php
include 'db_connect.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = trim($_POST['item_name']);
    $category  = trim($_POST['category']);
    $price     = trim($_POST['price']);
    $availability = $_POST['availability'];

    // ---- Input validation ----
    if ($item_name === '') {
        $errors[] = "Item name is required.";
    }
    if ($category === '') {
        $errors[] = "Category is required.";
    }
    if ($price === '' || !is_numeric($price) || (float)$price <= 0) {
        $errors[] = "Price must be a positive number.";
    }
    if (!in_array($availability, ['Available', 'Not Available'])) {
        $errors[] = "Invalid availability value.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO menu_items (item_name, category, price, availability) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssds", $item_name, $category, $price, $availability);

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else {
            $errors[] = "Could not add item: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Menu Item</title>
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
        <h2>Add New Menu Item</h2>

        <?php if ($success): ?>
            <div class="alert alert-success">Item added successfully!</div>
        <?php endif; ?>

        <?php foreach ($errors as $err): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($err); ?></div>
        <?php endforeach; ?>

        <form method="POST" action="add_item.php">
            <label>Item Name</label>
            <input type="text" name="item_name" required
                   value="<?php echo isset($_POST['item_name']) ? htmlspecialchars($_POST['item_name']) : ''; ?>">

            <label>Category</label>
            <input type="text" name="category" required
                   value="<?php echo isset($_POST['category']) ? htmlspecialchars($_POST['category']) : ''; ?>">

            <label>Price (₹)</label>
            <input type="number" step="0.01" name="price" required
                   value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>">

            <label>Availability</label>
            <select name="availability">
                <option value="Available">Available</option>
                <option value="Not Available">Not Available</option>
            </select>

            <button type="submit" class="btn">Add Item</button>
        </form>

        <p style="margin-top:15px;"><a href="admin.php">← Back to Admin Panel</a></p>
    </div>
</div>

</body>
</html>
