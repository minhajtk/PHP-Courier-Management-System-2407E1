<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Logis Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Logis
  * Template URL: https://bootstrapmade.com/logis-bootstrap-logistics-website-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

<style>
    /* Fix header background and position */
    #header {
      background-color: #ffffff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      z-index: 9999;
      height: 80px;
      width: 100%;
      position: fixed;
      top: 0;
      left: 0;
    }

    /* Space below fixed header */
    body {
      padding-top: 80px;
      margin: 0;
      font-family: Arial, sans-serif;
    }

    /* Container setup */
    .container-fluid {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    /* Logo styles */
    .logo h1 {
      margin: 0;
      font-size: 24px;
      color: #0d6efd;
    }

    /* Navigation menu */
    .navmenu ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 20px;
    }

    .navmenu ul li {
      position: relative;
    }

    .navmenu ul li a {
      text-decoration: none;
      padding: 10px 15px;
      display: block;
      color: #333;
    }

    .navmenu ul li a.active {
      color: #0d6efd;
      font-weight: bold;
    }

    /* Dropdown styles */
    .navmenu .dropdown ul {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      z-index: 1000;
    }

    .navmenu .dropdown:hover > ul {
      display: block;
    }

    .navmenu .dropdown ul li {
      width: 200px;
    }

    /* Get a Quote button */
    .btn-getstarted {
      background-color: #0d6efd;
      color: #fff;
      padding: 10px 20px;
      border-radius: 4px;
      text-decoration: none;
      margin-left: 20px;
    }

    /* Mobile nav toggle icon (not functional here) */
    .mobile-nav-toggle {
      display: none;
    }

    /* Responsive layout */
    @media (max-width: 991px) {
      .navmenu ul {
        flex-direction: column;
      }

      .mobile-nav-toggle {
        display: block;
        font-size: 24px;
        cursor: pointer;
      }
    }
  </style>
</head>
<body>

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

     <!-- Company logo with optional site name -->
     <a href="index.html" class="logo d-flex align-items-center me-auto">
        <img src="assets/img/cms-logo.jpg" alt="Company Logo">
        <h1 class="sitename mb-0">Logis</h1>
      </a>
  <h1 class="sitename">Logis</h1>
</a>


      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="active">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="pricing.php">Pricing</a></li>
          <li><a href="login.php"><span>Login</span></a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

</body>
</html>