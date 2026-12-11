<?php
session_start();
include("config.php");
$session_id = session_id();
$result = mysqli_query($conn, "SELECT cart.id, products.name, products.price, cart.quantity, products.image 
    FROM cart JOIN products ON cart.product_id = products.id WHERE cart.session_id='$session_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="cart_style.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #ffe6f2; /* Light Pink Background */
            margin: 0;
            padding: 0;
            text-align: center;
        }
        h2 {
            color: #ff66b2;
            margin-top: 30px;
        }
        .cart-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            gap: 20px;
        }
        .cart-item {
            display: flex;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 80%;
            max-width: 600px;
            transition: transform 0.3s ease;
        }
        .cart-item:hover {
            transform: scale(1.05);
        }
        .cart-item img {
            width: 150px;
            object-fit: cover;
        }
        .cart-details {
            padding: 20px;
            text-align: left;
        }
        .cart-details h3 {
            margin: 0 0 10px 0;
            color: #ff66b2;
        }
        .cart-details p {
            margin: 5px 0;
            color: #333;
        }
        .checkout-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #89c2d9;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        .checkout-btn:hover {
            background: #036Da4;
        }
    </style>
</head>
<body>
<h2>Your Shopping Cart 🛒</h2>
<div class="cart-container">
    <?php 
    $total = 0;
    while ($row = mysqli_fetch_assoc($result)) { 
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
    ?>
    <div class="cart-item">
        <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
        <div class="cart-details">
            <h3><?php echo $row['name']; ?></h3>
            <p>Price: $<?php echo $row['price']; ?></p>
            <p>Quantity: <?php echo $row['quantity']; ?></p>
            <p>Total: $<?php echo $subtotal; ?></p>
        </div>
    </div>
    <?php } ?>
    <h3>Total Price: $<?php echo $total; ?></h3>
    <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
</div>
</body>
</html>
