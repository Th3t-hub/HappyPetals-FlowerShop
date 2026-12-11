<?php
include 'db.php';  
$flowers = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
 <head> <meta charset="UTF-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
  <title>Flower Shop</title> 
  <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
  <link rel="stylesheet" href="">
  <style> 
 @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap');

:root {
  --primary-color: #4458dc;
  --secondary-color: #854fee;
  --title-color: #d917af;
  --text-color: #777777;
  --border-color: #201f1f17;
  --shadow-color: 0px 10px 30px rgba(118, 85, 225, 0.3);
  --box-shadow: 0px 10px 30px rgba(57, 56, 61, 0.205);
  --roboto: "Roboto", sans-serif;
  --gradient: linear-gradient(90deg, #4458dc 0%, #854fee 100%);
  /* name = value; */
}

* {
  scroll-behavior: smooth;
  font-family:var(--roboto);
  font-weight: 600;
 
}


body {
  margin: 0;
  padding: 0;
  overflow-y: auto; 
}
.container {
  width: 80%;
  margin: 0 auto;
}

header {
  width: 100%;
  height: 68px;
  box-shadow: var(--box-shadow);
  position: fixed;
  /* #cfe7e5 */
  background-color:#f8f1f1; 
  z-index: 99999;
  top: 0;
}

nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 80%;
  height: 100%;
  margin: 5px auto;
}
.text {
  display: flex;
}

  .hh h1 {
    margin: 0;
    font-size: 2em;
    color: #d45d79;
}

.nav_items {
  display: flex;
  margin-right: 10px;
  padding: 0;
  
}
.nav_items li {
  list-style: none;
  margin: 2.5rem;
  color:#d45d79;
  /* color: #FF5B22; */
}


.nav_items li a {
  color: var(--primary--color);
}
.nav_items li:last-of-type {
  margin-right: 0;
  margin-left: 1rem;
}
nav ul{
  list-style-type: none;
  padding: 0;
  margin: 0;
  display: flex;
  gap:20px;
}
nav ul li{
  margin-right: : 15Apx;
}
.nav_link {
  color: #d45d79;
  text-decoration: none;
  font-weight: 700;
  font-size: 1.2rem;
  padding-bottom: 5px;
  border-bottom: 2px solid transparent;
  transition: border-bottom 0.3s, padding-bottom 0.3s;
}
.nav_link:hover {
  color: black;
}




  .hh h1 {
    margin: 0;
    font-size: 2em;
    color: #d45d79;
}

.nav_items {
  display: flex;
  margin-right: 10px;
  padding: 0;
  
}
.nav_items li {
  list-style: none;
  margin: 2.5rem;
  color:#d45d79;
  /* color: #FF5B22; */
}


.nav_items li a {
  color: var(--primary--color);
}
.nav_items li:last-of-type {
  margin-right: 0;
  margin-left: 1rem;
}
nav ul{
  list-style-type: none;
  padding: 0;
  margin: 0;
  display: flex;
  gap:20px;
}
nav ul li{
  margin-right: : 15Apx;
}
.nav_link {
  color: #d45d79;
  text-decoration: none;
  font-weight: 700;
  font-size: 1.2rem;
  padding-bottom: 5px;
  border-bottom: 2px solid transparent;
  transition: border-bottom 0.3s, padding-bottom 0.3s;
}
.nav_link:hover {
  color: black;
}
.container { padding: 20px; }
 .flower-list { display: grid;
  grid-template-columns: repeat(3, 1fr); 
  gap: 20px; list-style-type: none; padding: 0; }
   .flower-item { background: #feedf3;
    padding: 15px; 
    border: 1px solid #ddd;
     text-align: center; 
     border-radius: 10px; 
     box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1); 
     transition: transform 0.3s ease;
   }
   .flower-item:hover {
    transform: scale(1.05);
   }
     .flower-item img { 
      width: 50%; 
      height: 180px; 
      object-fit: cover; 
      border-radius: 8px; 
     }
       .flower-item a { display: inline-block; 
        margin-top: 10px; padding: 8px 12px; 
        background: #ff6666; color: white; 
        text-decoration: none; border-radius: 5px; } 
        .flower-item a:hover { background: #cc0000; } 

        button {
            background-color: #63C5DA;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #e0f7fa;
        }
        a {
            color: #B3D9E1;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }

      </style>
      </head>
<body>
   <!-- Navigation Bar --> 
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
      </nav></header>
<h2>Flower Shop</h2>
 <!-- Flowers List --> <ul class="flower-list">
  <?php while($row = $flowers->fetch_assoc()): ?> 
    <li class="flower-item">
     <img src="images/<?php echo $row['image']; ?>" width="100"> <p><?php echo $row['name'] . ' - $' . $row['price']; ?></p>    <form method="POST" action="cart.php">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <input type="number" name="quantity" value="1" min="1">
              <br><br> <button type="submit" name="add_to_cart">Add to Cart</button>
            </form>
   
 </li> <?php endwhile; ?> 
</ul> 
<a href="view_cart.php">View Cart</a>
</body>
</html>