<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Queueless College Cafeteria</title>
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
    <div class="form-box" style="max-width:700px; text-align:center;">
        <h2>Welcome!</h2>
        <p style="margin-top:10px;">
            This system lets students pre-order food from the college cafeteria online,
            so they don't have to stand in a queue. Pick your food, pay at pickup, and
            just walk in when it's ready.
        </p>
        <br>
        <p><strong>How it works:</strong></p>
        <p class="hint">1. Go to "Order Food" and choose an item</p>
        <p class="hint">2. Fill in your name, roll number and quantity</p>
        <p class="hint">3. Track your order status under "My Orders"</p>
        <br>
        <a href="menu.php" class="btn">Browse Menu &amp; Order</a>
    </div>
</div>

</body>
</html>
