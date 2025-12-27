<?php
session_start();
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luna Couture</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR (UNCHANGED) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <img src="image/luna.png" height="40">
    <a class="navbar-brand" href="#">Luna Couture</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
  <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
  <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
  <li class="nav-item"><a class="nav-link" href="customstitching.php">Custom Stitching</a></li>
  <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
  <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>

  <?php if (isset($_SESSION['customer_id'])): ?>
    <li class="nav-item">
      <span class="nav-link text-warning">
        Hi, <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
      </span>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="logout.php">Logout</a>
    </li>
  <?php else: ?>
    <li class="nav-item">
      <a class="nav-link" href="login.html">Login</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="register.html">Register</a>
    </li>
  <?php endif; ?>
</ul>

    </div>
  </div>
</nav>
<div class="hoo">
<!-- HERO -->
<section class="home-hero animate-fade">
  <div class="container text-center">
    <h1>Luna Couture</h1>
    <p>Elegant Boutique Wear & Personalized Stitching</p>

    <div class="mt-4">
      <a href="shop.php" class="btn btn-dark btn-lg me-2">Shop Collection</a>
      <a href="customstitching.php" class="btn btn-outline-dark btn-lg">
        Custom Stitching
      </a>
    </div>
  </div>
</section>

<!-- ABOUT BRAND -->
<section class=" bg-light py-5 animate-up">
  <div class="container text-center">
    <h2 class="mb-3">About Luna Couture</h2>
    <p class="text-muted">
      Luna Couture is a boutique fashion brand offering elegant ready-made outfits
      and custom-stitched garments crafted with care, precision, and style.
    </p>
  </div>
</section>

<!-- SERVICES -->
<section class="py-5">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-md-6 animate-up">
        <div class="home-box">
          <h4>Ready-Made Collection</h4>
          <p>
            Explore stylish blouses, chudi sets, frocks, and maxi dresses
            designed for every occasion.
          </p>
        </div>
      </div>

      <div class="col-md-6 animate-up">
        <div class="home-box">
          <h4>Custom Stitching</h4>
          <p>
            Choose your fabric, provide measurements, and receive perfectly
            stitched outfits tailored just for you.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CUSTOM STITCHING OPTIONS -->
<section class="py-5">
  <div class="container">
    <h3 class="text-center mb-4 animate-up">Custom Stitching Options</h3>

    <div class="row g-3 text-center">
      <div class="col-md-3 animate-up">
        <div class="option-box">Fabric & measurements via courier</div>
      </div>
      <div class="col-md-3 animate-up">
        <div class="option-box">Measurements courier, fabric from us</div>
      </div>
      <div class="col-md-3 animate-up">
        <div class="option-box">Fabric & measurements online</div>
      </div>
      <div class="col-md-3 animate-up">
        <div class="option-box">Fabric courier, measurements online</div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED -->
<section class=" py-5">
  <div class="container text-center">
    <h3 class="mb-4 animate-up">Featured Designs</h3>

    <div class="row g-4">
      <div class="col-md-4 animate-up">
        <div class="product-preview">Designer Blouse</div>
      </div>
      <div class="col-md-4 animate-up">
        <div class="product-preview">Chudi Set</div>
      </div>
      <div class="col-md-4 animate-up">
        <div class="product-preview">Maxi Dress</div>
      </div>
    </div>

    <a href="shop.php" class="btn btn-dark mt-4 animate-up">
      View All Products
    </a>
  </div>
</section>


</div>
<!-- FOOTER (UNCHANGED) -->
<footer class="bg-dark text-white py-4">
  <div class="container text-center">
    <p class="mb-1">© 2025 Luna Couture</p>
    <p class="mb-0">Fashion | Custom Stitching | Boutique</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
