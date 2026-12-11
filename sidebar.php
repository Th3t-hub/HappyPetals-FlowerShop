<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modern Sidebar Navigation</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
  }
  body {
    background: #f9f4f8;
    display: flex;
    height: 100vh;
  }
  /* Sidebar */
  #sidebar {
    width: 250px;
    height: 100%;
    position: fixed;
    left: -250px;
    top: 0;
    background: #ffc0cb;
    transition: all 0.4s ease;
    padding: 80px 0 20px 0; /* ပေါ်မှာ space ပိုထည့် */
    box-shadow: 10px 0 20px rgba(0, 0, 0, 0.2);
    z-index: 10;
    border-top-right-radius: 20px;
    border-bottom-right-radius: 20px;
    text-align: center;
  }
  #sidebar.show {
    left: 0;
  }
  #sidebar a {
    display: flex;
    align-items: center;
    gap: 15px; /* icon နဲ့ text ကြားကို ပိုခွာ */
    padding: 15px 30px;
    color: #ffffff;
    text-decoration: none;
    transition: background 0.3s, color 0.3s;
    font-size: 18px;
  }
  #sidebar a i {
    font-size: 20px;
  }
  #sidebar a:hover {
    background: #a5d6a7;
    color: #1e1e2d;
  }
  /* Content */
  #content {
    flex-grow: 1;
    padding: 20px;
    margin-left: 0;
    transition: margin-left 0.4s ease;
    width: 100%;
  }
  #sidebar.show + #content {
    margin-left: 250px;
  }
  iframe {
    width: 100%;
    height: 100%;
    border: none;
  }
  /* Hamburger Menu */
  #menu-btn {
    position: fixed;
    top: 20px;
    left: 20px;
    font-size: 32px; /* Hamburger icon size ကြီးအောင်ပြင် */
    background: none;
    border: none;
    cursor: pointer;
    z-index: 11;
    color: #ff1493; /* Deep Pink */
  }
  #menu-btn:hover {
    color: #ff69b4; /* Light Pink */
  }
  @media (max-width: 768px) {
    #sidebar {
      width: 200px;
      left: -200px;
    }
    #sidebar.show {
      left: 0;
    }
    #content {
      margin-left: 0;
    }
    #sidebar.show + #content {
      margin-left: 200px;
    }
  }
</style>
</head>
<body>

<!-- Hamburger Menu Button -->
<button id="menu-btn"><i class="fas fa-bars"></i></button>

<!-- Sidebar -->
<div id="sidebar">
  <a href="#" onclick="loadPage('adminH.php')"><i class="fas fa-home"></i> Home</a>
  <a href="#" onclick="loadPage('admin.php')"><i class="fas fa-info-circle"></i> Confirm System</a>
  <a href="#" onclick="loadPage('insert.php')"><i class="fas fa-envelope"></i> Insert System</a>
  <a href="#" onclick="loadPage('admin_login.php')"> <i class="fa-solid fa-right-from-bracket"></i>Logout</a>
</div>

<!-- Content -->
<div id="content">
  <iframe id="iframe-content" src="adminH.php"></iframe>
</div>

<!-- JavaScript -->
<script>
  document.getElementById("menu-btn").addEventListener("click", function() {
    document.getElementById("sidebar").classList.toggle("show");
  });

  function loadPage(page) {
    document.getElementById("iframe-content").src = page;
    document.getElementById("sidebar").classList.remove("show"); // Close menu on click
  }
</script>

</body>
</html>