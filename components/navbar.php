<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg py-2 bg-white fixed-top">
  <div class="container align-items-center">

    <!-- Mobile Menu Icon -->
    <button class="btn d-lg-none mobile-menu-btn" onclick="toggleMenu()">
      <i class="fa-solid fa-bars fs-3"></i>
    </button>

    <!-- Logo -->
    <a class="navbar-brand mx-auto mx-lg-0 d-flex align-items-center" href="#">
      <img src="./assets/img/logo/logo.png" width="50" alt="Mazle Logo">
      <span class="ms-2 fw-bold" style="color: var(--primary); font-size: 20px;">MAZLE</span>
    </a>

    <!-- Mobile Contact Icon -->
    <a class="d-lg-none" href="#" style="color: var(--primary);">
      <i class="fa-solid fa-phone fs-3"></i>
    </a>

    <!-- Desktop Menu -->
    <div class="collapse navbar-collapse justify-content-center d-none d-lg-flex">

      <!-- Nav Items -->
      <ul class="navbar-nav align-items-center me-auto ms-5">

        <li class="nav-item">
          <a class="nav-link active" href="#">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#">About</a>
        </li>

        <!-- Services -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">
            Our Services
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Graphic Design</a></li>
            <li><a class="dropdown-item" href="#">Shortfilm Productions</a></li>
            <li><a class="dropdown-item" href="#">Photography</a></li>
            <li><a class="dropdown-item" href="#">Video Editing</a></li>
            <li><a class="dropdown-item" href="#">AD Shoot</a></li>
          </ul>
        </li>

        <!-- Our Clients -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">
            Our Clients
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Cadibal</a></li>
            <li><a class="dropdown-item" href="#">Doodo Design</a></li>
            <li><a class="dropdown-item" href="#">Sandalwood Studio</a></li>
          </ul>
        </li>

        <!-- Blogs -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">
            Blogs
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Latest Posts</a></li>
            <li><a class="dropdown-item" href="#">Tech Insights</a></li>
          </ul>
        </li>

      </ul>

      <!-- Contact Button -->
      <button class="contact-btn">
        <i class="fa-solid fa-phone me-2"></i> Contact Us
      </button>

    </div>

  </div>
</nav>


<!-- ================= MOBILE OVERLAY ================= -->
<div class="mobile-overlay" id="mobileOverlay" onclick="toggleMenu()"></div>

<!-- ================= MOBILE MENU ================= -->
<div class="mobile-menu" id="mobileMenu">

  <div class="mobile-header">
    <div class="mobile-logo">MAZLE</div>
    <button class="mobile-close" onclick="toggleMenu()">
      <i class="fa-solid fa-x"></i>
    </button>
  </div>

  <a class="mobile-nav-item active" href="#">Home</a>
  <a class="mobile-nav-item" href="#">About</a>

  <!-- OUR SERVICES -->
  <div class="mobile-dropdown">
    <div class="mobile-dropdown-header" onclick="toggleMobileDropdown(this)">
      Our Services <i class="fa-solid fa-chevron-down"></i>
    </div>
    <div class="mobile-dropdown-content">
      <a class="mobile-dropdown-item" href="#">Graphic Design</a>
      <a class="mobile-dropdown-item" href="#">Shortfilm Productions</a>
      <a class="mobile-dropdown-item" href="#">Photography</a>
      <a class="mobile-dropdown-item" href="#">Video Editing</a>
      <a class="mobile-dropdown-item" href="#">AD Shoot</a>
    </div>
  </div>

  <!-- OUR CLIENTS -->
  <div class="mobile-dropdown">
    <div class="mobile-dropdown-header" onclick="toggleMobileDropdown(this)">
      Our Clients <i class="fa-solid fa-chevron-down"></i>
    </div>
    <div class="mobile-dropdown-content">
      <a class="mobile-dropdown-item" href="#">Cadibal</a>
      <a class="mobile-dropdown-item" href="#">Doodo Design</a>
      <a class="mobile-dropdown-item" href="#">Sandalwood Studio</a>
    </div>
  </div>

  <!-- BLOGS -->
  <div class="mobile-dropdown">
    <div class="mobile-dropdown-header" onclick="toggleMobileDropdown(this)">
      Blogs <i class="fa-solid fa-chevron-down"></i>
    </div>
    <div class="mobile-dropdown-content">
      <a class="mobile-dropdown-item" href="#">Latest Posts</a>
      <a class="mobile-dropdown-item" href="#">Tech Insights</a>
    </div>
  </div>

  <a class="mobile-nav-item" href="#">
    <i class="fa-solid fa-phone me-2"></i> Contact Us
  </a>

</div>
