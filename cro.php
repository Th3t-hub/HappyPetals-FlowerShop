.<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loops & Stitches - Crochet Art</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="style2.css" />
</head>


<body>
    <!-- Header Section -->


    <header class="header">
        <div class="container">
            <h1>Loops & Stitches</h1>
            <nav>
                <ul class="nav-links">
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#shop">Shop</a></li>
                    
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>


    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>Welcome to Loops & Stitches</h2>
            <p>Discover the art of crochet: handmade creations, tutorials, and more!</p>
            <a href="#shop" class="btn">Shop Now</a>
        </div>
    </section>

    <!-- Home Page -->
    <section class="slideshow-container">
      <div class="mySlides fade">
      	<div class="image1">
        <img src="images/i1.jpg" alt="Slide 1" />
    </div>
        <div class="caption">
          
        </div>
      </div>
      <div class="mySlides fade">
        <img src="images/i2.jpg"  alt="Slide 2" />
        <div class="caption">
          
        </div>
      </div>
      <div class="mySlides fade">
        <img src="images/i4.jpg" alt="Slide 3" />
        <div class="caption">
          
        </div>
      </div>
      <div class="mySlides fade">
        <img src="images/i3.jpg" alt="Slide 4" />
        <div class="caption">
          
        </div>
      </div>
    </section>
    

    <!-- Gallery Section -->  
  <footer class="header">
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
  

    <script src="script.js"></script>
</body>
</html>
