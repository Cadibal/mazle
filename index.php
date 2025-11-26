<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" type="image/x-icon" href="./assets/img/logo/logo.png">

  <title>Mazle - Creative Solutions</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="./css/navbar.css">
  <link rel="stylesheet" href="./css/styles.css">
</head>

<body>

<?php include("./components/navbar.php"); ?>

<!-- ================= HERO ================= -->
<section class="hero-section position-relative">

  <video class="hero-bg-video" autoplay muted loop playsinline>
    <source src="assets/img/bg.mp4" type="video/mp4" />
  </video>

  <div class="container position-relative">
    <div class="row align-items-center">
      <div class="col-lg-7 text-white fade-up" style="animation-delay:0.2s">
        <h1 class="hero-title">MAZLE<br/>Brand Today</h1>
        <p class="hero-sub mt-3">Creativity meets Technology.</p>

        <div class="d-flex align-items-center mt-4 fade-up" style="animation-delay:0.5s">
          <div class="play-btn">
            <i class="fa-solid fa-play"></i>
          </div>
          <span class="ms-3 text-light">Watch who, how and where</span>
        </div>
      </div>
    </div>
  </div>

  <div class="custom-curve"></div>
</section>

<!-- ================= ABOUT ================= -->
<section class="about-sec py-5">
  <div class="container">

    <div class="row align-items-center g-5">

      <div class="col-lg-6 text-center">
        <div class="about-img-wrapper">
          <img src="./assets/img/logo/logo.png" class="about-img" alt="About Us">
        </div>
      </div>

      <div class="col-lg-6">
        <h5 class="text-uppercase text-muted">Who We Are</h5>
        <h2 class="fw-bold display-6 mb-3">Creative Minds Fueling Your Brand</h2>

        <p class="text-muted">
          Mazle Studios is a young and passionate creative studio dedicated to bringing ideas to life through the power of visuals. With one year of hands-on experience, our energetic and talented team specializes in short film production, photography, graphic designing, ad shoots, and video editing.
        </p>

        <ul class="about-list mt-4">
          <li><i class="fa-solid fa-check"></i> Fast & high-quality delivery</li>
          <li><i class="fa-solid fa-check"></i> Professional creative team</li>
          <li><i class="fa-solid fa-check"></i> 100% unique creative ideas</li>
          <li><i class="fa-solid fa-check"></i> End-to-end creative & tech solutions</li>
        </ul>

        <button class="btn btn-dark mt-4 px-4 py-2">Know More</button>
      </div>
    </div>

  </div>
</section>

<!-- ================= SERVICES ================= -->
<section class="services-section py-5">
  <div class="container text-center">

    <h2 class="fw-bold mb-4 display-6">What We Provide</h2>
    <p class="text-muted mb-5">Creative digital solutions for brands, companies & creators</p>

    <div class="row g-4 justify-content-center">

      <?php
      $services = [
        ["fa-palette", "Graphic Design", "Branding, posters, banners, social media creatives and more."],
        ["fa-film", "Shortfilm Productions", "Complete cinematic production with script, shoot & editing."],
        ["fa-camera-retro", "Photography", "Events, product shoots, portraits & commercial photography."],
        ["fa-scissors", "Video Editing", "Cinematic color grading, ad editing, reels & social media edits."],
        ["fa-bullhorn", "AD Shoot", "Professional brand ad shoot with industry-level quality."]
      ];

      foreach ($services as $service) {
        echo '
        <div class="col-12 col-md-6 col-lg-4">
          <div class="service-box">
            <div class="icon-wrapper">
              <i class="fa-solid '.$service[0].'"></i>
            </div>
            <h4 class="mt-3">'.$service[1].'</h4>
            <p class="text-muted">'.$service[2].'</p>
          </div>
        </div>';
      }
      ?>

    </div>
  </div>
</section>


<!-- ================= CLIENTS ================= -->
<section class="clients-section py-5">
  <div class="container text-center">

    <h2 class="fw-bold mb-4">Our Clients</h2>
    <p class="text-muted mb-5">Trusted by top brands and growing businesses</p>

    <div class="row justify-content-center g-4">

      <?php
      $clients = [
        "./assets/img/c.png",
        "./assets/img/Doodo Designs Logo PNG.png",
        "./assets/img/sandalwood studio logo png.png"
      ];

      foreach ($clients as $client) {
        echo '
        <div class="col-6 col-md-3">
          <div class="client-box">
            <img src="'.$client.'" class="client-logo" alt="Client Logo">
          </div>
        </div>';
      }
      ?>

    </div>
  </div>
</section>



<!-- ================= CONTACT SECTION ================= -->
<section class="contact-section py-5">
  <div class="container">

    <div class="row g-4 align-items-start">

      <div class="col-lg-6">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18..."
          width="100%" height="450"
          style="border:0;border-radius:15px;"
          loading="lazy"></iframe>
      </div>

      <div class="col-lg-6">
        <h3 class="fw-bold mb-4">Drop us a line</h3>

        <form class="row g-4">
          <div class="col-md-6">
            <label class="form-label">Full name *</label>
            <input type="text" class="form-control p-3" placeholder="Your Good Name">
          </div>
          <div class="col-md-6">
            <label class="form-label">Email *</label>
            <input type="email" class="form-control p-3" placeholder="name@mail.com">
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" class="form-control p-3" placeholder="Your mobile number">
          </div>
          <div class="col-md-6">
            <label class="form-label">Subject</label>
            <input type="text" class="form-control p-3" placeholder="Message subject">
          </div>
          <div class="col-12">
            <label class="form-label">Message *</label>
            <textarea class="form-control p-3" rows="5" placeholder="Write your message here"></textarea>
          </div>
          <div class="col-12">
            <button class="btn btn-dark px-5 py-2 mt-2">Send Message</button>
          </div>
        </form>
      </div>

    </div>

  </div>
</section>


<?php include("./components/footer.php"); ?>

<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/navbar.js"></script>

</body>
</html>
