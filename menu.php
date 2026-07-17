<?php
include 'db_connect.php';

// ---- READ: fetch all available menu items ----
$sql = "SELECT * FROM menu_items WHERE availability = 'Available' ORDER BY category, item_name";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("<div class='alert alert-error'>Query failed: " . mysqli_error($conn) . "</div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Menu - Cafeteria</title>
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
    <h2 class="section-title">Today's Menu</h2>

    <?php if (mysqli_num_rows($result) === 0): ?>
        <p>No items available right now. Please check back later.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php while ($item = mysqli_fetch_assoc($result)): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                    <p>Category: <?php echo htmlspecialchars($item['category']); ?></p>
                    <p class="price">₹<?php echo number_format($item['price'], 2); ?></p>
                    <a class="btn" href="place_order.php?item_id=<?php echo (int)$item['item_id']; ?>">
                        Order Now
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
