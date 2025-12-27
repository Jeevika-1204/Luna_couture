<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luna Couture - About Us</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>


<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <img  src="image/luna.png">
    <a class="navbar-brand" href="#">Luna Couture</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav" >
      <ul class="navbar-nav ms-auto">
  <li class="nav-item"><a class="nav-link " href="index.php">Home</a></li>
  <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
  <li class="nav-item"><a class="nav-link" href="customstitching.php">Custom Stitching</a></li>
  <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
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

<div class="ab">
<!-- PAGE HEADER -->
<section class="py-5 mt-0 text-center ">
  <div class="container">
    <h1 class="fw-bold">About Luna Couture</h1>
    <p class="lead">Elegance, Style, and Tailor-Made Fashion for Every Occasion</p>
  </div>
</section>

<!-- ABOUT CONTENT -->
<section class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4">
        <img src="assets/images/l8.jpg" class="img-fluid rounded" alt="About Us">
      </div>
      <div class="col-md-6">
        <h3>Our Story</h3>
        <p>Luna Couture was founded with a vision to blend elegance with modern fashion. We offer a wide range of ready-made outfits as well as a unique custom stitching service, where customers can create garments tailored perfectly to their measurements and fabric choices.</p>
        <h3>Our Mission</h3>
        <p>To provide stylish, high-quality fashion that is accessible and customizable, allowing our customers to express their individuality and personal style with confidence.</p>
        <h3>Why Choose Us?</h3>
        <ul>
          <li>Premium quality fabrics and craftsmanship</li>
          <li>Flexible custom stitching options</li>
          <li>User-friendly online boutique</li>
          <li>Reliable delivery and customer support</li>
        </ul>
      </div>
    </div>
  </div>
</section>

</div>

<!-- FOOTER -->
<footer class="bg-dark text-white py-4 mt-0">
  <div class="container text-center">
    <p class="mb-1">© 2025 Luna Couture</p>
    <p class="mb-0">Fashion | Custom Stitching | Boutique</p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>