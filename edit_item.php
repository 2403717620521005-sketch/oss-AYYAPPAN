<?php
include 'db_connect.php';

$errors = [];
$success = false;

$item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : (isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM menu_items WHERE item_id = ?");
mysqli_stmt_bind_param($stmt, "i", $item_id);
mysqli_stmt_execute($stmt);
$item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$item) {
    die("<div class='alert alert-error'>Item not found. <a href='admin.php'>Go back</a></div>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = trim($_POST['item_name']);
    $category  = trim($_POST['category']);
    $price     = trim($_POST['price']);
    $availability = $_POST['availability'];

    // ---- Input validation ----
    if ($item_name === '') $errors[] = "Item name is required.";
    if ($category === '') $errors[] = "Category is required.";
    if ($price === '' || !is_numeric($price) || (float)$price <= 0) $errors[] = "Price must be a positive number.";
    if (!in_array($availability, ['Available', 'Not Available'])) $errors[] = "Invalid availability value.";

    if (empty($errors)) {
        $update = mysqli_prepare($conn,
            "UPDATE menu_items SET item_name=?, category=?, price=?, availability=? WHERE item_id=?");
        mysqli_stmt_bind_param($update, "ssdsi", $item_name, $category, $price, $availability, $item_id);

        if (mysqli_stmt_execute($update)) {
            $success = true;
            $item = ['item_id'=>$item_id,'item_name'=>$item_name,'category'=>$category,'price'=>$price,'availability'=>$availability];
        } else {
            $errors[] = "Could not update item: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Menu Item</title>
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
        <h2>Edit Menu Item</h2>

        <?php if ($success): ?>
            <div class="alert alert-success">Item updated successfully!</div>
        <?php endif; ?>

        <?php foreach ($errors as $err): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($err); ?></div>
        <?php endforeach; ?>

        <form method="POST" action="edit_item.php?item_id=<?php echo (int)$item_id; ?>">
            <input type="hidden" name="item_id" value="<?php echo (int)$item_id; ?>">

            <label>Item Name</label>
            <input type="text" name="item_name" required value="<?php echo htmlspecialchars($item['item_name']); ?>">

            <label>Category</label>
            <input type="text" name="category" required value="<?php echo htmlspecialchars($item['category']); ?>">

            <label>Price (₹)</label>
            <input type="number" step="0.01" name="price" required value="<?php echo htmlspecialchars($item['price']); ?>">

            <label>Availability</label>
            <select name="availability">
                <option value="Available" <?php echo $item['availability']=='Available'?'selected':''; ?>>Available</option>
                <option value="Not Available" <?php echo $item['availability']=='Not Available'?'selected':''; ?>>Not Available</option>
            </select>

            <button type="submit" class="btn">Update Item</button>
        </form>

        <p style="margin-top:15px;"><a href="admin.php">← Back to Admin Panel</a></p>
    </div>
</div>

</body>
</html>
