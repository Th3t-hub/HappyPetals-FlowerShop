<?php
include("config.php");
$result = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mini Shop</title>
    <link rel="stylesheet" href="style.css">
           <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffe6f2;
            color: #333;
            text-align: center;
        }
        .header {
            background-color: #ff99cc;
            padding: 20px 0;
            text-align: center;
            color: white;
            font-size: 24px;
        }
        .nav-links {
            list-style: none;
            padding: 0;
        }
        .nav-links li {
            display: inline;
            margin: 0 15px;
        }
        .nav-links a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
        .products {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .product {
            background: #ffccdd;
            border: 1px solid #ff99cc;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .product img {
            border-radius: 10px;
            margin-bottom: 10px;
        }
        button {
            background-color: #ff66b2;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #ff3385;
        }
        a {
            color: #ff66b2;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }

    

    </style>
</head>
<body>

    <header class="header">  <nav>
        <div class="container">
            <h1>Happy Petals</h1></div>
            <nav>
                <ul class="nav-links">
                                         <li><a href="homepage.php">Home</a></li>
                <li><a href="index.php">Shop</a></li>
               
                <li><a href="contact.php">Contact</a></li>
                   <li><a href="#about">About</a></li>
                <li><a href="admin/notifications.php">Admin</a></li>
                </ul>
            </nav>
        
    </header>


<h1>Welcome to Mini Shop</h1>
<div class="products">
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="product">
            <img src="images/

            <?php echo $row['image']; ?>" width="100">
            <h2><?php echo $row['name']; ?></h2>
            <p>Price: $<?php echo $row['price']; ?></p>
            <form method="POST" action="cart.php">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <input type="number" name="quantity" value="1" min="1">
                <button type="submit" name="add_to_cart">Add to Cart</button>
            </form>
        </div>
    <?php } ?>
</div>
<a href="view_cart.php">View Cart</a>
</body>
</html>
