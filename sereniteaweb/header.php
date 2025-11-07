<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SereniTea</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: #111;
      background-color: #fff4fb;
      scroll-behavior: smooth;
    }

    header {
      background-color: #f7f2e9;
      color: #111;
      width: 100%;
    }

    .header-top {
      background-color: #f7f2e9;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 8%;
      font-size: 0.85em;
    }

    .header-top a {
      color: #111;
      text-decoration: none;
      margin: 0 8px;
      transition: color 0.3s;
    }

    .header-top a:hover {
      color: #a98c6d;
    }

    .social-icons a {
      font-size: 1.1em;
    }

    .header-line {
      border: 0;
      border-top: 1px solid rgba(0, 0, 0, 0.2);
      margin: 0;
    }

    .header-main {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 8%;
    }

    .header-logo img {
      width: 140px;
      height: auto;
    }

    .main-nav, .header-links {
      display: flex;
      gap: 25px;
    }

    .main-nav a, .header-links a {
      color: #111;
      text-decoration: none;
      font-size: 0.85em;
      font-weight: 600;
      border-bottom: 2px solid transparent;
      transition: color 0.3s, border-bottom 0.3s;
    }

    .main-nav a:hover, .header-links a:hover {
      color: #a98c6d;
      border-bottom: 2px solid #a98c6d;
    }

    @media (max-width: 768px) {
      .header-top, .header-main {
        flex-direction: column;
        text-align: center;
        gap: 10px;
      }

      .main-nav, .header-links {
        flex-wrap: wrap;
        justify-content: center;
      }

      .header-logo img {
        width: 120px;
      }
    }
  </style>
</head>
<body>
<header>
  <!-- ===== TOP BAR ===== -->
  <div class="header-top">
    <div class="social-icons">
      <a href="#"><i class="bi bi-instagram"></i></a>
      <a href="#"><i class="bi bi-facebook"></i></a>
      <a href="#"><i class="bi bi-twitter-x"></i></a>
      <a href="#"><i class="bi bi-tiktok"></i></a>
    </div>

    <div class="header-links">
      <a href="storelocator.php"><i class="bi bi-geo-alt"></i> Store Locator</a>
      <a href="myaccount.php"><i class="bi bi-person"></i> My Account</a>
      <a href="mycart.php"><i class="bi bi-cart"></i> My Cart</a>
    </div>
  </div>

  <hr class="header-line">

  <!-- ===== MAIN BAR ===== -->
  <div class="header-main">
    <div class="header-logo">
      <img src="logo/SereniTea_Logo.png" alt="SereniTea Logo">
    </div>

    <nav class="main-nav">
      <a href="index.php">Home</a>
      <a href="aboutus.php">About Us</a>
      <a href="ordermenu.php">Menu</a>
      <a href="contactus.php">Contact Us</a>
    </nav>
  </div>
</header>