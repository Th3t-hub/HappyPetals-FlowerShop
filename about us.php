<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="style1.css">

      <i class="fa-solid fa-fan"></i>

     <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
<style type="text/css">

  

    * {
    margin: 100;
    padding: 70;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}
 
body {
    background-color: #f8f8f8;
    color: #333;
    text-align: center;
}

.heading {
    background-color: #ff6b81;
    padding: 20px;
    color: white;
    text-transform: uppercase;
}

.about, .flex {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    padding: 40px;
}
body{
    background-color: #f8d6e1;
}
.container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  gap: 20px;
}
.image {
  transition: transform 0.3s ease-in-out;
}

.image:hover {
  transform: scale(1.1); /* Zoom In Effect */
}

.image img {
    width: 80%;
    height: auto;
    max-width: 400px;
    border-radius: 90px;
}
.container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  gap: 20px;
}

.image {
  max-width: 100%;
  height: auto;
}

.text {
  padding: 30px;
}

/* Small Screens (Phones) */
@media (max-width: 768px) {
  .container {
    grid-template-columns: 1fr; 
    text-align: center;
  }
}

.image img {
    width: 80%;
    height: auto;
    max-width: 400px;
    border-radius: 90px;
}

.content {
    max-width: 500px;
    height: auto;
    padding: 20px;
    text-align: center;
}

.content h3 {
    color: #d45d79;
    margin-bottom: 10px;
}

.btn {
    display: inline-block;
    background-color:#d45d79;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    margin-top: 10px;
    border-radius: 5px;
}

.btn:hover {
    background-color:#d45d79;
}
</head>
</style>
<body>
     <header>
     <nav>
        <!-- logo -->
        <div class="hh">
        <h1>Happy Petals <i class="fa-solid fa-fan"></i></h1>
      </div>
     <!-- nav link -->
      <ul class="nav_items">
          <li>
            <a href="homepage.php" class="nav_link"><i class="fa-solid fa-house-chimney"></i> Home</a>
          </li>
          
          <li>
            <a href="shopping.php " class="nav_link"><i class="fa-solid fa-basket-shopping"></i> Shop</a>
          </li>
          
          <li>
            <a href="Contect.php" class="nav_link"><i class="fa-regular fa-address-book"></i> Contact</a>
          </li>
          <li>
            <a href="about us.php" class="nav_link"><i class="fa-solid fa-layer-group"></i> About</a>
          </li>
      </ul>
      </nav>
    </header>



<!-- About Section -->
<div class="about">
    <div class="image">
        <img src="./images/rr.jpg" alt="About Us">
    </div>
    <div class="content">
        <h3>Why Choose Us?</h3>
        <p>At Happy Petals, we bring beauty to life with our handcrafted bouquets, made fresh daily with the finest blooms. We source only the freshest, highest-quality flowers to ensure long-lasting beauty.</p>
         <a href="shopping.php" class="btn">Shop Now</a>

    </div>
</div>

<!-- What We Provide Section -->
 <div class="flex">
    <div class="content">
        <h3>What We Provide?</h3>
        <p>Our online flower bouquet shop provides a wide range of beautifully crafted bouquets for various occasions, including birthdays, anniversaries, weddings, and special events.We offer customizable bouquets, same-day delivery, and a variety of add-ons. With a focus on quality, customer satisfaction, and prompt delivery, we ensure that every bouquet is fresh and carefully arranged to brighten someone's day.</p>
        <a href="homepage.php" class="btn">Home</a></div>
    <div class="image">
        <img src="./images/rt.jpg" alt="What We Provide">
    </div>
</div>

<!-- Who We Are Section -->
<div class="flex">
    <div class="image">
        <img src="./images/kk.jpg" alt="Who We Are">
    </div>
    <div class="content">
        <h3>Who We Are?</h3>
        <p>We are passionate florists dedicated to creating stunning floral designs that bring joy, love, and warmth to our customers' lives.</p>
     <a href="Contect.php" class="btn">Contact us</a>
    </div>
</div>

</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    // Example: Send email (you may replace it with database storage)
    $to = "your-email@example.com";
    $subject = "New Contact Message from $name";
    $body = "Name: $name\nEmail: $email\nMessage:\n$message";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "<script>alert('Message Sent Successfully!'); window.location.href='contact.php';</script>";
    } else {
        echo "<script>alert('Message Failed to Send!');</script>";
    }
}
?>
