<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Happy Petals</title>
    <link rel="stylesheet" href="./style.css" />
  

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
<style >
    /* General Styles */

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
  


</style>
  </head>
  <body>
   
    <!-- Home Page -->
    <section class="slideshow-container">
      <div class="mySlides fade">
        <img src="./images/i2.jpg" alt="Slide 1" />
        <div class="caption">
          <h2>Welcome to Happy Petals <i class="fa-solid fa-fan"></i></h2>
            
        </div>
      </div>
      <div class="mySlides fade">
        <img src="./images/i8.jpg " alt="Slide 2" />
        <div class="caption">
          <h2>Welcome to Happy Petals  <i class="fa-solid fa-fan"></i></h2>
            
        </div>
      </div>
      <div class="mySlides fade">
        <img src="./images/t1.jpg" alt="Slide 3" />
        <div class="caption">
          <h2>Welcome to Happy Petals <i class="fa-solid fa-fan"></i></h2>
          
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