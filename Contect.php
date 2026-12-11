<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contant</title>
    <link rel="stylesheet" href="./style1.css" />
   
    <i class="fa-solid fa-fan"></i>

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
<style type="text/css">
.contact-container {
    position: fixed;
    right: 150px; /* ဘယ်ဘက်နည်းနည်းရွှေ့ */
    top: 50%;
    transform: translateY(-50%);
    width: 380px; /* Form ကိုပိုကြီးစေ */
    background: transparent; /* လုံးဝအကြည် (Transparent) */
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(0px); /* Blur Effect ကိုပျောက်မယ် */
    border: 2px solid rgba(255, 255, 255, 0.3); /* Border နည်းနည်းချမှတ် */
}

/* Contact Info */
.contact-info h2 {
    color: #222;
    text-align: center;
    font-weight: bold;
    font-size:30px; /* Title ကိုပိုကြီးအောင် */
}

.contact-info h2 i {
    font-size: 32px; /* Contact icon ကိုပိုကြီး */
    color: #d45d79;
}
.contact-info p {
    color: #333;
    font-size: 16px; /* ပိုကြည်ညိုအောင် */
    margin-bottom: 12px;
    display: flex;
    align-items: center;
}

.contact-info p i {
    margin-right: 8px; /* Icon နဲ့စာထဲက အကွာကိုညီအောင် */
}

/* Phone Number */
.contact-info p.phone {
    font-weight: bold;
    color: #d94f70;
    font-size: 16px;
}

/* Email Link */
.contact-info a {
    color: #d94f70;
    font-weight: bold;
    text-decoration: none;
    font-size: 16px;
}

/* Chat Box */
.chat-box h3 {
    color: #444;
    font-weight: bold;
    font-size: 18px;
    margin-bottom: 8px;
}
.chat-box textarea {
    width: 100%;
    height: 100px;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.5); /* Border အနည်းငယ် ဖော့ */
    font-size: 16px;
    background: rgba(255, 255, 255, 0.6); /* Transparent White */
    backdrop-filter: blur(5px); /* Blur Effect */
    color: black; /* Text ကို အနက်ထား */
}
 /*.chat-box textarea {
    width: 100%;
    height: 100px; /* ပိုကြီးအောင် 
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 16px;
    background: rgba(255, 255, 255, 0.9);
} too much white pyin tr hrr
*/

.chat-box button {
    width: 100%;
    background:#d45d79 ;
    color: white;
    border: none;
    padding: 16px;
    cursor: pointer;
    border-radius: 10px;
    font-size: 18px; /* Bigger Button */
    font-weight: bold;
    margin-top: 12px; /* Button နဲ့ Chat Box ကိုညီအောင် */
}

.chat-box button:hover {
    background: #e05668;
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
    <img src="./images/i4.jpg "  />
      
          
            <div class="contact-container">
    <!-- Contact Info -->
    <!-- Contact Info -->
<div class="contact-info">
    <h2>Contact <i class="fa-solid fa-fan"></i></h2>
    <p>📍 <strong>Address : </strong> MyaKyuneThar, Pathein</p>
    <p>📞 <strong>Phone : </strong> <span class="phone">+95 9 673 701 487</span></p>
    <p>📧 <strong>Email : </strong> <a href="mailto:your-email@example.com">happypetals995@gmail.com</a></p>
</div>
 
</div>
      <script type="text/javascript">
        document.getElementById('chatForm').addEventListener('submit', async function(event) {
    event.preventDefault();
    let messageBox = document.getElementById('message');
    
    if (messageBox.value.trim() === "") {
        alert("Please enter a message.");
        return;
    }

    let response = await fetch('send_mail.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'message=' + encodeURIComponent(messageBox.value)
    });

    let result = await response.text();
    alert(result);
    
    // Message ပြန်လည်ရှင်းလင်းခြင်း
    messageBox.value = "";
});
      </script>
  </body>
  </html>
