<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Happy Petals</title>
    <link rel="stylesheet" href="./style.css" />
    <i class="fa-solid fa-fan"></i>

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
<style >
    /* General Styles */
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
/* home section */
.slideshow-container {
  /* position: absolute;
  top: 0;
  left: 0;
  overflow: auto; */
  width: 100%;
  height: 100vh;
  /* z-index: 9999;  */
}

.mySlides {
  display: none;
  width: 100%;
}

img {
  width: 100%;
  height: 100vh;
}
.caption {
  position: absolute;
  top: 30%;
  left: 30%;
  right: 30%;
  bottom: 60%;

  transform: translateX(-50%, -50%);
  color: #fff;
  font-size: 18px;
  text-align: center;

  padding: 10px;
  z-index: 999; /* Ensure it's on top of the slides */
}
.caption a {
  display: inline-block;
  margin-right: 10px;
  padding: 10px 20px;
  text-decoration: none;
  background-color: #d45d79;
  color: black;
  border-radius: 1rem;
}
.caption a:hover {
  background-color:pink;
}

.caption h2 {
  max-width: 100%;
font-size: 3rem;
text-align: center;
white-space:nowrap; 
 color: black;
  
  /* transform: scale(1.2);
    transition: transform 0.1s; */
}
.btn{
    padding: 10px;
    background: #fff;
    border: 0;
    outline: none;
    cursor: pointer;
    font-size: 22px;
    font-weight: 500;
    border-radius: 30px;
}
.sn{
  padding: 10px;
  color:#d45d79;
}


.sn2{
  padding: 10px;
  color:white;
}


/* Places */
/* .places-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
  }
  
  .place {
    border: 1px solid #ccc;
    padding: 20px;
    text-align: center;
  }
  
  .place img {
    width: 100%;
    height: auto;
    margin-bottom: 10px;
  }
  
  .place h3 {
    margin: 0;
  }
  
  .place p {
    margin: 10px 0;
  }
   */

/* =========== */
/* Login style */
/* =========== */
.login {
  width: 100%;
  height: 100vh;
  background-color: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  position: absolute;
  top: 0;
  z-index: 999;
  transform: translateY(-100%);
  transition: transform 0.5s;
}

.login.show-model {
  transform: translateY(0%);
}


</style>
  </head>
  <body>
    <header>
     <nav>
        <!-- logo -->
        <div class="hh">
        <h1>Happy Petals <i class="fa-solid fa-fan"></i></h1>
      </div>
        <!-- nav link -->
         <!-- nav link -->
      <ul class="nav_items">
          <li>
            <a href="homepage.php" class="nav_link"><i class="fa-solid fa-house-chimney"></i> Home</a>
          </li>
          
          <li>
            <a href="shopping.php " class="nav_link"><i class="fa-solid fa-basket-shopping"></i> Shop</a>
          </li>
          
          <li>
            <a href="Content.php" class="nav_link"><i class="fa-regular fa-address-book"></i> Contact</a>
          </li>
          <li>
            <a href="about us.php" class="nav_link"><i class="fa-solid fa-layer-group"></i> About</a>
          </li>
      </ul>
      
      </nav>
    </header>
    <!-- Home Page -->
    <section class="slideshow-container">
      <div class="mySlides fade">
        <img src="./images/i2.jpg" alt="Slide 1" />
        <div class="caption">
          <h2>Welcome to Happy Petals <i class="fa-solid fa-fan"></i></h2>
            <div class="sn">
            <p>Flowers make the world a happier place. 🌻 Let’s spread some joy together!</p>
            </div>
          <a href="shopping.php" class=" ">Shop Now</a>
    
        </div>
      </div>
      <div class="mySlides fade">
        <img src="./images/i8.jpg " alt="Slide 2" />
        <div class="caption">
          <h2>Welcome to Happy Petals  <i class="fa-solid fa-fan"></i></h2>
            <div class="sn">
            <p>Bringing nature’s beauty to your doorstep. 🌹 Order your bouquet today!</p>
            </div>
            <div>
            <a href="shopping.php" class=" ">Shop Now</a>
        </div>
        </div>
      </div>
      <div class="mySlides fade">
        <img src="./images/t1.jpg" alt="Slide 3" />
        <div class="caption">
          <h2>Welcome to Happy Petals <i class="fa-solid fa-fan"></i></h2>
          <div class="sn">
            <p>Let’s fill your life with color and fragrance. 🌸 Shop our latest arrangements!</p>
            </div>
           <a href="shopping.php" class=" ">Shop Now</a>
        </div>
      </div>
      <div class="mySlides fade">
        <img src="./images/r1.jpg" alt="Slide 4" />
        <div class="caption">
          <h2>Welcome to Happy Petals <i class="fa-solid fa-fan"></i></h2>
            <div class="sn2">
            <p>Flowers speak louder than words.  Find the perfect bouquet to express your feelings!</p>
        </div>
         <a href="shopping.php" class=" ">Shop Now</a>
        </div>
      </div>
    </section>



    <script>
      var slideIndex = 0;
      showSlides();

      function showSlides() {
        var i;
        var slides = document.getElementsByClassName("mySlides");
        for (i = 0; i < slides.length; i++) {
          slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) {
          slideIndex = 1;
        }
        slides[slideIndex - 1].style.display = "block";
        setTimeout(showSlides, 3000); // Change image every 2 seconds
      }
    </script>
  </body>
</html>
