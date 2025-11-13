<?php
// navbar.php - Replica of NAH44 navbar with dropdowns & icons + right-side info panel
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NAH44 - Smart Tag System</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/navbar.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm nah-navbar" role="navigation">
  <div class="container-fluid px-4">

    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="index.php">
      NAH<span class="text-warning">44</span>
    </a>

    <!-- Toggler -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar links -->
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'index.php') echo 'active'; ?>" href="index.php">NAH44</a>
        </li>

        <!-- About dropdown (we will include a submenu on Contact) -->
<li class="nav-item dropdown about-dropdown">
  <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    About
  </a>

  <ul class="dropdown-menu" aria-labelledby="aboutDropdown">
    <!-- Shop (no submenu) -->
    <li>
      <a class="dropdown-item d-flex align-items-center" href="shop.php">
        <span>Shop</span>
      </a>
    </li>

    <!-- Policy (has its own submenu) -->
    <li class="position-relative">
      <a class="dropdown-item d-flex align-items-center has-submenu" href="#"
         aria-haspopup="true" aria-expanded="false" data-submenu-id="policySubmenu">
        <span>Policy</span>
        <span class="dropdown-arrow ms-2"><i class="fa-solid fa-chevron-right"></i></span>
      </a>

      <div id="policySubmenu" class="submenu-panel" role="menu" aria-hidden="true">
        <a class="submenu-item" href="privacy.php">Privacy Policy</a>
        <a class="submenu-item" href="terms.php">Terms</a>
        <a class="submenu-item" href="refund.php">Refund</a>
        <a class="submenu-item" href="reseller.php">Reseller Terms</a>
        <a class="submenu-item" href="influencer.php">Influencer Terms</a>
        <a class="submenu-item" href="shipping.php">Shipping</a>
      </div>
    </li>

    <!-- About (has submenu) -->
    <li class="position-relative">
      <a class="dropdown-item d-flex align-items-center has-submenu" href="#"
         aria-haspopup="true" aria-expanded="false" data-submenu-id="aboutSubmenu">
        <span>About</span>
        <span class="dropdown-arrow ms-2"><i class="fa-solid fa-chevron-right"></i></span>
      </a>

      <div id="aboutSubmenu" class="submenu-panel" role="menu" aria-hidden="true">
        <a class="submenu-item" href="about-us.php">About Us</a>
        <!-- add more about links here if needed -->
      </div>
    </li>

    <!-- Contact (has submenu) -->
    <li class="position-relative">
      <a class="dropdown-item d-flex align-items-center has-submenu" href="#"
         aria-haspopup="true" aria-expanded="false" data-submenu-id="contactSubmenu">
        <span>Contact</span>
        <span class="submenu-caret ms-2"><i class="fa-solid fa-chevron-right"></i></span>
      </a>

      <div id="contactSubmenu" class="submenu-panel" role="menu" aria-hidden="true">
        <a class="submenu-item" href="contact.php">Contact</a>
        <a class="submenu-item" href="contact.php">Complain</a>
        <a class="submenu-item" href="contact.php">Feedback</a>
      </div>
    </li>

    <!-- Utility (has submenu) -->
    <li class="position-relative">
      <a class="dropdown-item d-flex align-items-center has-submenu" href="#"
         aria-haspopup="true" aria-expanded="false" data-submenu-id="utilitySubmenu">
        <span>Utility</span>
        <span class="dropdown-arrow ms-2"><i class="fa-solid fa-chevron-right"></i></span>
      </a>

      <div id="utilitySubmenu" class="submenu-panel" role="menu" aria-hidden="true">
        <a class="submenu-item" href="contact.php">Apply for a Job</a>
        <a class="submenu-item" href="reseller-signup.php">Become reseller</a>
        <a class="submenu-item" href="invest.php">Invest in us</a>
        <a class="submenu-item" href="contact.php">Talk to CEO</a>
        <a class="submenu-item" href="contact.php">Bug Report</a>
      </div>
    </li>
  </ul>
</li>
        <!-- Products dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Products
          </a>
          <ul class="dropdown-menu" aria-labelledby="productsDropdown">
            <li><a class="dropdown-item" href="#">INDIA</a></li>
            <li><a class="dropdown-item" href="carbikepark.php">Car Parking Tag</a></li>
            <li><a class="dropdown-item" href="carbikepark.php">Bike Parking Tag</a></li>
            <li><a class="dropdown-item" href="#">Restaurant</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'updates.php') echo 'active'; ?>" href="updates.php">Updates</a>
        </li>

        <!-- More dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="moreDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            More
          </a>
          <ul class="dropdown-menu" aria-labelledby="moreDropdown">
            <li><a class="dropdown-item" href="#">Check All demo</a></li>
            <li><a class="dropdown-item" href="etag.php">Get Free eTag</a></li>
            <li><a class="dropdown-item" href="searchanyvehicle.php">Search Any vehicle</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'login.php') echo 'active'; ?>" href="login.php">Login</a>
        </li>
      </ul>
    </div>

    <!-- Right Icons -->
    <div class="d-flex align-items-center gap-3 ms-lg-3">
      <!-- Info button opens right panel -->
      <button id="openInfo" class="btn btn-link p-0 icon-link" aria-label="Open information panel" title="Info">
        <i class="fa-solid fa-circle-info"></i>
      </button>

      <!-- India flag (replace images/in.png as needed) -->
      <img src="images/in.png" alt="India Flag" class="flag-icon" />
    </div>
  </div>
</nav>

<!-- Info slide-over overlay + panel -->
<div id="infoOverlay" aria-hidden="true" style="display:none; position:fixed; inset:0; background:rgba(10,12,14,0.6); z-index:1050;"></div>

<aside id="infoPanel" aria-hidden="true" tabindex="-1" style="
      position:fixed; right:-420px; top:0; height:100vh; width:400px;
      background:#0f1720; color:#d1d5db; z-index:1060; transition:right .28s ease; overflow:auto;
      padding:28px; border-left:1px solid rgba(255,255,255,0.04);">
  <button id="closeInfo" class="btn-close btn-close-white" aria-label="Close" style="position:absolute; right:14px; top:14px;"></button>
  <div id="infoContent" style="padding-top:36px;"></div>
</aside>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Your script (includes submenu behaviour) -->
<script src="js/script.js"></script>

</body>
</html>
